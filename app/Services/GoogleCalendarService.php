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
    public function client(): Client
    {
        $oauthCredentials = config('services.google_calendar.oauth_credentials');
        $oauthToken = config('services.google_calendar.oauth_token');

        if ($oauthCredentials && is_file($oauthCredentials) && $oauthToken) {
            $client = new Client();
            $client->setAuthConfig($oauthCredentials);
            $client->setRedirectUri(config('services.google_calendar.oauth_redirect_uri'));
            $client->setAccessType('offline');
            $client->setPrompt('consent');
            $client->addScope(Calendar::CALENDAR);

            if (is_file($oauthToken)) {
                $token = json_decode(file_get_contents($oauthToken), true) ?: [];
                $client->setAccessToken($token);

                if ($client->isAccessTokenExpired() && $client->getRefreshToken()) {
                    $newToken = $client->fetchAccessTokenWithRefreshToken($client->getRefreshToken());
                    if (! isset($newToken['error'])) {
                        $mergedToken = array_merge($token, $newToken);
                        file_put_contents($oauthToken, json_encode($mergedToken, JSON_PRETTY_PRINT), LOCK_EX);
                        $client->setAccessToken($mergedToken);
                    }
                }

                if ($client->getAccessToken() && ! $client->isAccessTokenExpired()) {
                    return $client;
                }
            }
        }

        $credentials = config('services.google_calendar.credentials');
        $client = new Client();
        if ($credentials && is_file($credentials)) {
            $client->setAuthConfig($credentials);
            $client->addScope(Calendar::CALENDAR);
        }

        return $client;
    }

    public function authorizationUrl(): string
    {
        $client = new Client();
        $client->setAuthConfig(config('services.google_calendar.oauth_credentials'));
        $client->setRedirectUri(config('services.google_calendar.oauth_redirect_uri'));
        $client->setAccessType('offline');
        $client->setPrompt('consent');
        $client->addScope(Calendar::CALENDAR);

        return $client->createAuthUrl();
    }

    public function saveAuthorizationCode(string $code): void
    {
        $client = new Client();
        $client->setAuthConfig(config('services.google_calendar.oauth_credentials'));
        $client->setRedirectUri(config('services.google_calendar.oauth_redirect_uri'));
        $client->setAccessType('offline');
        $client->addScope(Calendar::CALENDAR);
        $token = $client->fetchAccessTokenWithAuthCode($code);

        if (isset($token['error'])) {
            throw new \RuntimeException($token['error_description'] ?? $token['error']);
        }

        $path = config('services.google_calendar.oauth_token');
        if (! is_dir(dirname($path))) {
            mkdir(dirname($path), 0700, true);
        }
        file_put_contents($path, json_encode($token, JSON_PRETTY_PRINT), LOCK_EX);
    }

    public function createMeeting(string $name, string $email, string $description, CarbonInterface $start, string $timezone): array
    {
        $calendarId = config('services.google_calendar.calendar_id');

        if (! $calendarId) {
            return [];
        }

        $client = $this->client();
        if (! $client->getAccessToken() || $client->isAccessTokenExpired()) {
            return [];
        }
        $calendar = new Calendar($client);
        $end = $start->copy()->addMinutes((int) config('services.google_calendar.duration', 30));
        $event = new Event([
            'summary' => 'Discovery call with '.$name,
            'description' => $description,
            'start' => new EventDateTime(['dateTime' => $start->format('c'), 'timeZone' => $timezone]),
            'end' => new EventDateTime(['dateTime' => $end->format('c'), 'timeZone' => $timezone]),
            'conferenceData' => new ConferenceData([
                'createRequest' => new CreateConferenceRequest([
                    'requestId' => uniqid('vibe-', true),
                    'conferenceSolutionKey' => new ConferenceSolutionKey(['type' => 'hangoutsMeet']),
                ]),
            ]),
        ]);

        // Service accounts cannot invite attendees on consumer Gmail calendars.
        // Laravel sends the Meet link to both parties after the event is created.
        $created = $calendar->events->insert($calendarId, $event, ['conferenceDataVersion' => 1, 'sendUpdates' => 'none']);

        return [
            'event_id' => $created->getId(),
            'meet_link' => $created->getHangoutLink(),
        ];
    }
}
