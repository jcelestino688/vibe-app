<?php

namespace App\Services;

use Carbon\CarbonInterface;
use Google\Client;
use Google\Service\Calendar;
use Google\Service\Calendar\ConferenceData;
use Google\Service\Calendar\ConferenceSolutionKey;
use Google\Service\Calendar\CreateConferenceRequest;
use Google\Service\Calendar\Event;
use Google\Service\Calendar\EventDateTime;

class GoogleCalendarService
{
    public function createMeeting(string $name, string $email, string $description, CarbonInterface $start, string $timezone): array
    {
        $credentials = config('services.google_calendar.credentials');
        $calendarId = config('services.google_calendar.calendar_id');

        if (! $credentials || ! $calendarId || ! is_file($credentials)) {
            return [];
        }

        $client = new Client();
        $client->setAuthConfig($credentials);
        $client->addScope(Calendar::CALENDAR);
        $calendar = new Calendar($client);
        $end = $start->copy()->addMinutes((int) config('services.google_calendar.duration', 30));
        $event = new Event([
            'summary' => 'Discovery call with '.$name,
            'description' => $description,
            'start' => new EventDateTime(['dateTime' => $start->format('c'), 'timeZone' => $timezone]),
            'end' => new EventDateTime(['dateTime' => $end->format('c'), 'timeZone' => $timezone]),
            'attendees' => [['email' => $email]],
            'conferenceData' => new ConferenceData([
                'createRequest' => new CreateConferenceRequest([
                    'requestId' => uniqid('vibe-', true),
                    'conferenceSolutionKey' => new ConferenceSolutionKey(['type' => 'hangoutsMeet']),
                ]),
            ]),
        ]);

        $created = $calendar->events->insert($calendarId, $event, ['conferenceDataVersion' => 1, 'sendUpdates' => 'all']);

        return [
            'event_id' => $created->getId(),
            'meet_link' => $created->getHangoutLink(),
        ];
    }
}
