<?php

namespace App\Actions;

use App\Models\Appointment;
use Google\Client as GoogleClient;
use Google\Service\Calendar;
use Google\Service\Calendar\Event;
use Google\Service\Calendar\EventDateTime;

class SyncGoogleCalendar
{
    public function create(Appointment $appointment): void
    {
        $calendarId = $appointment->client->google_calendar_id;
        if (!$calendarId) return;

        $service = $this->getService($appointment->client->wa_access_token);

        $event = new Event([
            'summary' => $appointment->title . ' — ' .
                ($appointment->contact->name ?? $appointment->contact->phone),
            'description' => $appointment->notes,
            'start' => new EventDateTime([
                'dateTime' => $appointment->scheduled_at->toRfc3339String(),
                'timeZone' => config('app.timezone'),
            ]),
            'end' => new EventDateTime([
                'dateTime' => $appointment->ends_at->toRfc3339String(),
                'timeZone' => config('app.timezone'),
            ]),
        ]);

        $created = $service->events->insert($calendarId, $event);
        $appointment->update(['google_event_id' => $created->getId()]);
    }

    public function delete(Appointment $appointment): void
    {
        if (!$appointment->google_event_id) return;
        $calendarId = $appointment->client->google_calendar_id;
        if (!$calendarId) return;

        $service = $this->getService($appointment->client->wa_access_token);

        try {
            $service->events->delete($calendarId, $appointment->google_event_id);
            $appointment->update(['google_event_id' => null]);
        } catch (\Exception) {
            // Ignorar si el evento ya no existe en Google
        }
    }

    private function getService(string $accessToken): Calendar
    {
        $client = new GoogleClient();
        $client->setAccessToken($accessToken);
        return new Calendar($client);
    }
}
