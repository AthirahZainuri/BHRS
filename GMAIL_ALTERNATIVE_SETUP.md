# Alternative Gmail SMTP Setup (Fix Connection Error 10060)

## 🚨 Problem
You're getting "connect error 10060" when trying to connect to Gmail SMTP. This is a common Windows networking issue.

## 🔧 Solution 1: Use Alternative Gmail SMTP Settings

Update your `.env` file with these alternative settings:

```env
# Alternative Gmail SMTP Configuration
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=465
MAIL_USERNAME=2023299696@student.uitm.edu.my
MAIL_PASSWORD=your-16-character-app-password
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS=2023299696@student.uitm.edu.my
MAIL_FROM_NAME="BHRS System"
```

**Key Changes:**
- Port: `465` instead of `587`
- Encryption: `ssl` instead of `tls`

## 🔧 Solution 2: Use Gmail's App-Specific Password with Different Settings

If Solution 1 doesn't work, try these settings:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=2023299696@student.uitm.edu.my
MAIL_PASSWORD=your-16-character-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=2023299696@student.uitm.edu.my
MAIL_FROM_NAME="BHRS System"
MAIL_EHLO_DOMAIN=gmail.com
```

## 🔧 Solution 3: Disable Windows Firewall Temporarily

1. **Open Windows Defender Firewall**
2. **Click "Turn Windows Defender Firewall on or off"**
3. **Select "Turn off Windows Defender Firewall" for both private and public networks**
4. **Test email sending**
5. **Re-enable firewall after testing**

## 🔧 Solution 4: Use a Different Email Service

If Gmail continues to have issues, try Outlook/Hotmail:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp-mail.outlook.com
MAIL_PORT=587
MAIL_USERNAME=your-outlook-email@outlook.com
MAIL_PASSWORD=your-outlook-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-outlook-email@outlook.com
MAIL_FROM_NAME="BHRS System"
```

## 🔧 Solution 5: Use Mailgun (Free Alternative)

1. **Sign up at Mailgun.com** (free tier available)
2. **Get your API key and domain**
3. **Update .env file:**

```env
MAIL_MAILER=mailgun
MAILGUN_DOMAIN=your-domain.mailgun.org
MAILGUN_SECRET=your-api-key
MAIL_FROM_ADDRESS=noreply@your-domain.mailgun.org
MAIL_FROM_NAME="BHRS System"
```

## 🧪 Testing Steps

After each solution:

1. **Clear configuration cache:**
   ```bash
   php artisan config:clear
   php artisan config:cache
   ```

2. **Test email sending:**
   ```bash
   php artisan email:test
   ```

3. **Test reservation reminders:**
   ```bash
   php artisan reservations:send-immediate-reminder --date=2025-07-29
   ```

## 🚨 Troubleshooting Steps

### Check Network Connectivity:
```bash
ping smtp.gmail.com
telnet smtp.gmail.com 587
telnet smtp.gmail.com 465
```

### Check Antivirus Software:
- Temporarily disable antivirus
- Add your Laravel project to antivirus exclusions
- Check if antivirus is blocking outgoing SMTP connections

### Check Windows Services:
- Ensure "Windows Firewall" service is running
- Check "Windows Defender" service status

## 📋 Quick Fix Checklist

- [ ] Try Solution 1 (Port 465 + SSL)
- [ ] Try Solution 2 (Port 587 + TLS + EHLO)
- [ ] Temporarily disable Windows Firewall
- [ ] Check antivirus settings
- [ ] Test with alternative email service
- [ ] Verify app password is correct
- [ ] Check 2-Step Verification is enabled

## 🎯 Recommended Order

1. **Try Solution 1 first** (Port 465 + SSL) - Most common fix
2. **If that fails, try Solution 2** (Port 587 + EHLO)
3. **If still failing, try Solution 3** (Disable firewall temporarily)
4. **As last resort, try Solution 4** (Outlook) or Solution 5 (Mailgun)

Try Solution 1 first - it fixes the connection error in most cases! 