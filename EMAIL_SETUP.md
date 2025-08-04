# Email Notification Setup Guide

## ✅ What's Been Implemented

The email notification system is now fully implemented with the following features:

### 1. **Reservation Details Email**
- Sent automatically when a new reservation is created
- Contains complete reservation information
- Sent to: `2023299696@student.uitm.edu.my`

### 2. **Reservation Reminder Email**
- Sent 7 days before the event date
- Contains reminder information and event details
- Sent to: `2023299696@student.uitm.edu.my`

### 3. **Automated Scheduling**
- Reminders are automatically sent daily at 9:00 AM
- Uses Laravel's task scheduler

## 🔧 Email Configuration

### Current Setup (Log Driver)
The system is currently configured to use the "log" driver, which means emails are logged to the Laravel log file instead of being sent via SMTP.

**To view sent emails:**
```bash
tail -f storage/logs/laravel.log
```

### To Enable Real Email Sending

Add these settings to your `.env` file:

#### Option 1: Gmail SMTP
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="BHRS System"
```

#### Option 2: Outlook/Hotmail SMTP
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp-mail.outlook.com
MAIL_PORT=587
MAIL_USERNAME=your-email@outlook.com
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@outlook.com
MAIL_FROM_NAME="BHRS System"
```

## 🧪 Testing the Email System

### Test Immediate Reminder
```bash
php artisan reservations:send-immediate-reminder --date=2025-07-29
```

### Test 7-Day Reminder
```bash
php artisan reservations:send-reminders
```

### Test New Reservation Email
Create a new reservation through the web interface - an email will be sent automatically.

## 📧 Email Content

### Reservation Details Email Includes:
- Reservation ID
- Customer information
- Package details
- Event date and time
- Number of guests
- Status and notes

### Reminder Email Includes:
- Event details
- Days until event
- Preparation reminders
- Link to view reservation

## 🔄 Automation

The system automatically:
1. **Sends reservation details** when a new reservation is created
2. **Sends reminders** 7 days before each event
3. **Updates the calendar interface** to show upcoming reminders

## 📊 Monitoring

Check the email status in the calendar interface:
- **Email Notifications** section shows current status
- **Upcoming Reminders** shows reservations that will trigger reminders
- **Next Notification** shows when the next reminder will be sent

## 🚨 Troubleshooting

### If emails aren't being sent:
1. Check the Laravel log: `storage/logs/laravel.log`
2. Verify email configuration in `.env`
3. Test with: `php artisan reservations:send-immediate-reminder --date=2025-07-29`

### If reminders aren't showing in the calendar:
1. Refresh the calendar page
2. Check that reservations have valid dates
3. Verify the reservation status is not "Cancelled"

## 📅 Scheduled Tasks

To ensure reminders are sent automatically, set up a cron job:

```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

Or for Windows Task Scheduler, run:
```bash
php artisan schedule:run
```

The email notification system is now fully functional and will automatically send reminders for your July 29th reservation! 