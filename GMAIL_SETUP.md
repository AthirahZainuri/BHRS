# Gmail SMTP Setup for Email Notifications

## 🚨 Current Issue
The email notification system is working but emails are being logged instead of sent to your Gmail account. This guide will fix this.

## 🔧 Step 1: Enable Gmail App Passwords

1. **Go to your Google Account settings**: https://myaccount.google.com/
2. **Enable 2-Step Verification** (if not already enabled)
3. **Go to Security** → **App passwords**
4. **Generate an app password**:
   - Select "Mail" as the app
   - Select "Other" as the device
   - Name it "BHRS System"
   - Copy the 16-character password (e.g., `abcd efgh ijkl mnop`)

## 🔧 Step 2: Update Your .env File

Add these lines to your `.env` file (replace with your actual Gmail credentials):

```env
# Email Configuration for Gmail SMTP
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=2023299696@student.uitm.edu.my
MAIL_PASSWORD=your-16-character-app-password-here
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=2023299696@student.uitm.edu.my
MAIL_FROM_NAME="BHRS System"
```

**Important**: 
- Use your Gmail address: `2023299696@student.uitm.edu.my`
- Use the 16-character app password (not your regular Gmail password)
- Remove spaces from the app password

## 🔧 Step 3: Clear Configuration Cache

After updating the `.env` file, run:
```bash
php artisan config:clear
php artisan config:cache
```

## 🧪 Step 4: Test Email Sending

Test the email system with these commands:

### Test 1: Send Immediate Reminder
```bash
php artisan reservations:send-immediate-reminder --date=2025-07-29
```

### Test 2: Send 7-Day Reminder
```bash
php artisan reservations:send-reminders
```

### Test 3: Create a New Reservation
Create a new reservation through the web interface to test automatic email sending.

## 📧 Expected Results

After configuration, you should:
1. **Receive emails in your Gmail inbox** (check spam folder too)
2. **See emails from**: `2023299696@student.uitm.edu.my`
3. **Subject lines like**:
   - "Reservation Reminder - [Package Name]"
   - "New Reservation Confirmation - [Package Name]"

## 🚨 Troubleshooting

### If emails still don't arrive:

1. **Check Gmail Settings**:
   - Make sure 2-Step Verification is enabled
   - Verify the app password is correct
   - Check spam/junk folder

2. **Check Laravel Logs**:
   ```bash
   tail -f storage/logs/laravel.log
   ```

3. **Test SMTP Connection**:
   ```bash
   php artisan tinker
   ```
   Then run:
   ```php
   Mail::raw('Test email', function($message) {
       $message->to('2023299696@student.uitm.edu.my')
               ->subject('Test Email');
   });
   ```

### Common Issues:

1. **"Authentication failed"**: Wrong app password
2. **"Connection refused"**: Check firewall/antivirus settings
3. **"Invalid credentials"**: Make sure 2-Step Verification is enabled

## 📋 Quick Setup Checklist

- [ ] 2-Step Verification enabled on Gmail
- [ ] App password generated (16 characters)
- [ ] `.env` file updated with correct SMTP settings
- [ ] Configuration cache cleared
- [ ] Test email sent successfully
- [ ] Emails received in Gmail inbox

## 🎯 Next Steps

Once emails are working:
1. The system will automatically send reminders for all future reservations
2. New reservations will trigger confirmation emails
3. Reminders will be sent 7 days before each event
4. All emails will be sent to: `2023299696@student.uitm.edu.my`

Follow this guide and your email notifications will work perfectly! 