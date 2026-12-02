<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Services\GoogleCalendarService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class HomeController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function googleAuthorize(GoogleCalendarService $calendar)
    {
        return redirect()->away($calendar->authorizationUrl());
    }

    public function googleCallback(Request $request, GoogleCalendarService $calendar)
    {
        if ($request->filled('error')) {
            return response('Google authorization was cancelled: '.$request->string('error'), 400);
        }

        abort_unless($request->filled('code'), 400, 'Missing Google authorization code.');
        $calendar->saveAuthorizationCode($request->string('code')->toString());

        return response('Google Calendar connected successfully. You can close this page.');
    }

    public function generate(Request $request)
    {
        $request->validate([
            'business_type' => ['required', 'string', 'max:255'],
        ]);

        return 'Generated successfully';
    }

    public function scheduleCall(Request $request, GoogleCalendarService $calendar): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'timezone' => ['required', 'timezone'],
            'scheduled_at' => ['required', 'date'],
        ]);

        $start = now($data['timezone'])->parse($data['scheduled_at']);
        if ($start->isPast()) {
            return response()->json(['message' => 'Please choose a future date and time.'], 422);
        }
        if ($start->isWeekend()) {
            return response()->json(['message' => 'Calls are available Monday through Friday only.'], 422);
        }

        try {
            $meeting = $calendar->createMeeting($data['name'], $data['email'], $data['description'], $start, $data['timezone']);
        } catch (\Throwable $exception) {
            Log::error('Google Meet creation failed', ['message' => $exception->getMessage()]);
            $meeting = [];
        }
        $booking = Booking::create([
            ...$data,
            'scheduled_at' => $start->utc(),
            'meet_link' => $meeting['meet_link'] ?? null,
            'calendar_event_id' => $meeting['event_id'] ?? null,
        ]);

        $owner = config('mail.from.address');
        $subject = 'New discovery call booking from '.$booking->name;
        $details = "Name: {$booking->name}\nEmail: {$booking->email}\nTime: {$start->format('l, F j, Y g:i A')} ({$booking->timezone})\nGoogle Meet: ".($booking->meet_link ?: 'Configure Google Calendar credentials to generate a Meet link.')."\n\nProject:\n{$booking->description}";
        if ($owner) Mail::raw($details, fn ($message) => $message->to($owner)->replyTo($booking->email)->subject($subject));
        Mail::raw("Thanks for scheduling a discovery call.\n\n{$details}", fn ($message) => $message->to($booking->email)->subject('Your discovery call is scheduled'));

        return response()->json([
            'message' => 'Your call has been scheduled. Check your email for confirmation.',
            'meet_link' => $booking->meet_link,
        ]);
    }
}
