<?php

namespace App\Services;

use App\Models\User;
use App\Models\Reservation;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GoogleCalendarService
{
    private $clientId;
    private $clientSecret;
    private $redirectUri;

    public function __construct()
    {
        $this->clientId = env('GOOGLE_CLIENT_ID');
        $this->clientSecret = env('GOOGLE_CLIENT_SECRET');
        $this->redirectUri = env('GOOGLE_REDIRECT_URI', url('/google-calendar/callback'));
    }

    /**
     * Get Google OAuth URL for calendar access
     */
    public function getAuthUrl()
    {
        $scopes = [
            'https://www.googleapis.com/auth/calendar',
            'https://www.googleapis.com/auth/calendar.events'
        ];

        $params = [
            'client_id' => $this->clientId,
            'redirect_uri' => $this->redirectUri,
            'scope' => implode(' ', $scopes),
            'response_type' => 'code',
            'access_type' => 'offline',
            'prompt' => 'consent'
        ];

        return 'https://accounts.google.com/o/oauth2/auth?' . http_build_query($params);
    }

    /**
     * Exchange authorization code for access token
     */
    public function exchangeCodeForToken($code)
    {
        $response = Http::withoutVerifying()->post('https://oauth2.googleapis.com/token', [
            'client_id' => $this->clientId,
            'client_secret' => $this->clientSecret,
            'code' => $code,
            'grant_type' => 'authorization_code',
            'redirect_uri' => $this->redirectUri
        ]);

        if ($response->successful()) {
            return $response->json();
        }

        Log::error('Google Calendar token exchange failed', [
            'response' => $response->body()
        ]);

        return null;
    }

    /**
     * Refresh access token
     */
    public function refreshToken($refreshToken)
    {
        $response = Http::withoutVerifying()->post('https://oauth2.googleapis.com/token', [
            'client_id' => $this->clientId,
            'client_secret' => $this->clientSecret,
            'refresh_token' => $refreshToken,
            'grant_type' => 'refresh_token'
        ]);

        if ($response->successful()) {
            return $response->json();
        }

        return null;
    }

    /**
     * Create event in Google Calendar
     */
    public function createEvent(User $user, Reservation $reservation)
    {
        if (!$user->google_access_token || !$user->google_calendar_sync) {
            return false;
        }

        // Check if token needs refresh
        if ($user->google_token_expires_at && $user->google_token_expires_at->isPast()) {
            $this->refreshUserToken($user);
        }

        $event = [
            'summary' => $reservation->package->package_name . ' - ' . $reservation->customer->customer_name,
            'description' => $this->formatEventDescription($reservation),
            'start' => [
                'dateTime' => $reservation->event_date . 'T' . $reservation->event_start_time,
                'timeZone' => 'Asia/Kuala_Lumpur'
            ],
            'end' => [
                'dateTime' => $reservation->event_date . 'T' . $reservation->event_end_time,
                'timeZone' => 'Asia/Kuala_Lumpur'
            ],
            'reminders' => [
                'useDefault' => false,
                'overrides' => [
                    ['method' => 'email', 'minutes' => 24 * 60], // 1 day before
                    ['method' => 'popup', 'minutes' => 60] // 1 hour before
                ]
            ]
        ];

        $calendarId = $user->google_calendar_id ?: 'primary';
        
        $response = Http::withoutVerifying()->withHeaders([
            'Authorization' => 'Bearer ' . $user->google_access_token,
            'Content-Type' => 'application/json'
        ])->post("https://www.googleapis.com/calendar/v3/calendars/{$calendarId}/events", $event);

        if ($response->successful()) {
            $eventData = $response->json();
            
            // Store Google Calendar event ID in reservation
            $reservation->update(['google_event_id' => $eventData['id']]);
            
            return $eventData['id'];
        }

        Log::error('Failed to create Google Calendar event', [
            'reservation_id' => $reservation->id,
            'response' => $response->body()
        ]);

        return false;
    }

    /**
     * Update event in Google Calendar
     */
    public function updateEvent(User $user, Reservation $reservation)
    {
        if (!$user->google_access_token || !$user->google_calendar_sync || !$reservation->google_event_id) {
            return false;
        }

        // Check if token needs refresh
        if ($user->google_token_expires_at && $user->google_token_expires_at->isPast()) {
            $this->refreshUserToken($user);
        }

        $event = [
            'summary' => $reservation->package->package_name . ' - ' . $reservation->customer->customer_name,
            'description' => $this->formatEventDescription($reservation),
            'start' => [
                'dateTime' => $reservation->event_date . 'T' . $reservation->event_start_time,
                'timeZone' => 'Asia/Kuala_Lumpur'
            ],
            'end' => [
                'dateTime' => $reservation->event_date . 'T' . $reservation->event_end_time,
                'timeZone' => 'Asia/Kuala_Lumpur'
            ]
        ];

        $calendarId = $user->google_calendar_id ?: 'primary';
        
        $response = Http::withoutVerifying()->withHeaders([
            'Authorization' => 'Bearer ' . $user->google_access_token,
            'Content-Type' => 'application/json'
        ])->put("https://www.googleapis.com/calendar/v3/calendars/{$calendarId}/events/{$reservation->google_event_id}", $event);

        return $response->successful();
    }

    /**
     * Delete event from Google Calendar
     */
    public function deleteEvent(User $user, Reservation $reservation)
    {
        if (!$user->google_access_token || !$user->google_calendar_sync || !$reservation->google_event_id) {
            return false;
        }

        // Check if token needs refresh
        if ($user->google_token_expires_at && $user->google_token_expires_at->isPast()) {
            $this->refreshUserToken($user);
        }

        $calendarId = $user->google_calendar_id ?: 'primary';
        
        $response = Http::withoutVerifying()->withHeaders([
            'Authorization' => 'Bearer ' . $user->google_access_token
        ])->delete("https://www.googleapis.com/calendar/v3/calendars/{$calendarId}/events/{$reservation->google_event_id}");

        if ($response->successful()) {
            $reservation->update(['google_event_id' => null]);
            return true;
        }

        return false;
    }

    /**
     * Sync all user's reservations to Google Calendar
     */
    public function syncAllReservations(User $user)
    {
        if (!$user->google_access_token || !$user->google_calendar_sync) {
            return false;
        }

        $reservations = Reservation::with(['customer', 'package'])->get();
        
        foreach ($reservations as $reservation) {
            if (!$reservation->google_event_id) {
                $this->createEvent($user, $reservation);
            }
        }

        return true;
    }

    /**
     * Refresh user's access token
     */
    private function refreshUserToken(User $user)
    {
        if (!$user->google_refresh_token) {
            return false;
        }

        $tokenData = $this->refreshToken($user->google_refresh_token);
        
        if ($tokenData) {
            $user->update([
                'google_access_token' => $tokenData['access_token'],
                'google_token_expires_at' => now()->addSeconds($tokenData['expires_in'])
            ]);
            return true;
        }

        return false;
    }

    /**
     * Format event description
     */
    private function formatEventDescription(Reservation $reservation)
    {
        $description = "Reservation Details:\n\n";
        $description .= "Customer: " . $reservation->customer->customer_name . "\n";
        $description .= "Phone: " . $reservation->customer->phone_number . "\n";
        $description .= "Package: " . $reservation->package->package_name . "\n";
        $description .= "Package Type: " . $reservation->package->package_type . "\n";
        $description .= "Slot: " . $reservation->slot . "\n";
        $description .= "Number of Guests: " . $reservation->number_of_guests . "\n";
        $description .= "Status: " . $reservation->status . "\n";
        
        if ($reservation->notes) {
            $description .= "Notes: " . $reservation->notes . "\n";
        }

        return $description;
    }
} 