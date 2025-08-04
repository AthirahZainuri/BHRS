# Google Calendar Integration Setup Guide

This guide will help you set up Google Calendar integration for the BHRS system.

## Prerequisites

1. A Google account
2. Access to Google Cloud Console
3. Laravel application running

## Step 1: Create Google Cloud Project

1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create a new project or select an existing one
3. Enable the Google Calendar API:
   - Go to "APIs & Services" > "Library"
   - Search for "Google Calendar API"
   - Click on it and press "Enable"

## Step 2: Create OAuth 2.0 Credentials

1. Go to "APIs & Services" > "Credentials"
2. Click "Create Credentials" > "OAuth 2.0 Client IDs"
3. Choose "Web application" as the application type
4. Add authorized redirect URIs:
   - `http://localhost/google-calendar/callback` (for local development)
   - `https://yourdomain.com/google-calendar/callback` (for production)
5. Note down the Client ID and Client Secret

## Step 3: Configure Environment Variables

Add the following variables to your `.env` file:

```env
GOOGLE_CLIENT_ID=your_google_client_id_here
GOOGLE_CLIENT_SECRET=your_google_client_secret_here
GOOGLE_REDIRECT_URI=http://localhost/google-calendar/callback
```

## Step 4: Run Migrations

```bash
php artisan migrate
```

## Step 5: Test the Integration

1. Log in to your BHRS system
2. Go to the Calendar page
3. Click "Connect Google Calendar"
4. Authorize the application
5. Your reservations should now sync to Google Calendar

## Features

- **Automatic Sync**: New reservations are automatically added to Google Calendar
- **Update Sync**: When reservations are updated, they are updated in Google Calendar
- **Delete Sync**: When reservations are deleted, they are removed from Google Calendar
- **Manual Sync**: Users can manually sync all reservations using the "Sync Now" button
- **Disconnect**: Users can disconnect their Google Calendar at any time

## Troubleshooting

### Common Issues

1. **"Invalid redirect URI" error**
   - Make sure the redirect URI in Google Cloud Console matches your `.env` file
   - Check that there are no trailing slashes

2. **"Access denied" error**
   - Make sure the Google Calendar API is enabled
   - Check that your OAuth credentials are correct

3. **Events not syncing**
   - Check that the user has connected their Google Calendar
   - Verify that the user's email matches their Google account
   - Check the Laravel logs for any API errors

### Logs

Check the Laravel logs at `storage/logs/laravel.log` for detailed error messages.

## Security Notes

- Google access tokens are encrypted and stored securely
- Refresh tokens are used to automatically renew access
- Users can disconnect their Google Calendar at any time
- Only the authenticated user's calendar is accessed

## API Scopes

The application requests the following Google Calendar scopes:
- `https://www.googleapis.com/auth/calendar` - Full access to calendars
- `https://www.googleapis.com/auth/calendar.events` - Access to calendar events

These scopes allow the application to:
- Create, update, and delete calendar events
- Read calendar information
- Manage calendar settings 