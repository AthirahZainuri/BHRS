<?php

namespace App\Http\Controllers;

use App\Services\GoogleCalendarService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GoogleCalendarController extends Controller
{
    protected $googleCalendarService;

    public function __construct(GoogleCalendarService $googleCalendarService)
    {
        $this->googleCalendarService = $googleCalendarService;
    }

    /**
     * Redirect to Google OAuth
     */
    public function connect()
    {
        $authUrl = $this->googleCalendarService->getAuthUrl();
        return redirect($authUrl);
    }

    /**
     * Handle Google OAuth callback
     */
    public function callback(Request $request)
    {
        $code = $request->get('code');
        
        if (!$code) {
            return redirect('/calendar')->with('error', 'Failed to connect Google Calendar. Please try again.');
        }

        $tokenData = $this->googleCalendarService->exchangeCodeForToken($code);
        
        if (!$tokenData) {
            return redirect('/calendar')->with('error', 'Failed to authenticate with Google Calendar.');
        }

        $user = Auth::user();
        
        $user->update([
            'google_access_token' => $tokenData['access_token'],
            'google_refresh_token' => $tokenData['refresh_token'] ?? null,
            'google_calendar_sync' => true,
            'google_token_expires_at' => now()->addSeconds($tokenData['expires_in'])
        ]);

        // Sync existing reservations
        $this->googleCalendarService->syncAllReservations($user);

        return redirect('/calendar')->with('success', 'Google Calendar connected successfully! Your reservations have been synced.');
    }

    /**
     * Disconnect Google Calendar
     */
    public function disconnect()
    {
        $user = Auth::user();
        
        $user->update([
            'google_access_token' => null,
            'google_refresh_token' => null,
            'google_calendar_sync' => false,
            'google_token_expires_at' => null
        ]);

        return redirect('/calendar')->with('success', 'Google Calendar disconnected successfully.');
    }

    /**
     * Sync all reservations to Google Calendar
     */
    public function sync()
    {
        $user = Auth::user();
        
        if (!$user->hasGoogleCalendarConnected()) {
            return redirect('/calendar')->with('error', 'Please connect your Google Calendar first.');
        }

        $this->googleCalendarService->syncAllReservations($user);

        return redirect('/calendar')->with('success', 'All reservations synced to Google Calendar successfully!');
    }
} 