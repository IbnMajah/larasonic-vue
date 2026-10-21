# Testing OneSignal Email Integration

## Quick Test Methods

### Method 1: Test Route (Easiest) ⭐

After logging in, visit these URLs in your browser:

1. **Simple Email Test:**

    ```
    http://localhost:8000/test/onesignal?email=your@email.com
    ```

    Or if you're logged in, it will use your email automatically:

    ```
    http://localhost:8000/test/onesignal
    ```

2. **Template Email Test:**
    ```
    http://localhost:8000/test/onesignal/template?email=your@email.com
    ```
    Or if logged in:
    ```
    http://localhost:8000/test/onesignal/template
    ```

**What to expect:**

- JSON response with `success: true` if email was sent
- Check your email inbox (and spam folder)
- Check OneSignal dashboard for delivery status

---

### Method 2: Laravel Tinker (Command Line)

Open tinker and run:

```bash
php artisan tinker
```

Then paste:

```php
// Simple test
$oneSignal = app(\App\Services\OneSignalEmailService::class);
$result = $oneSignal->sendEmail(
    'your@email.com',
    'Test Email',
    '<h1>Hello!</h1><p>This is a test.</p>',
    'Test preheader'
);
dd($result);

// Test with template
$result = $oneSignal->sendEmailWithTemplate(
    'your@email.com',
    'Test Template',
    'emails.verify-email',
    [
        'user' => (object)['name' => 'Test User', 'email' => 'your@email.com'],
        'verificationUrl' => url('/test'),
        'appName' => config('app.name'),
    ]
);
dd($result);
```

---

### Method 3: Test Email Verification (Real Scenario)

1. **Create a new user account:**
    - Go to `/register` or `/users/create`
    - Register with a real email address
    - The verification email should be sent automatically via OneSignal

2. **Request new verification email:**
    - Log in with an unverified account
    - Visit `/email/verify`
    - Click "Resend Verification Email"
    - Check your email inbox

---

### Method 4: Test via Artisan Command (Optional)

Create a custom command:

```bash
php artisan make:command TestOneSignalEmail
```

Then use it to send test emails.

---

## What to Check

### ✅ Success Indicators:

1. **API Response:**
    - `success: true` in JSON response
    - `onesignal_response` contains notification ID

2. **Email Delivery:**
    - Email arrives in inbox (check spam folder too)
    - Email contains correct content
    - Links work correctly

3. **OneSignal Dashboard:**
    - Go to OneSignal Dashboard → Messages
    - See the notification with status "Delivered"
    - Check delivery analytics

### ❌ Common Issues:

1. **"OneSignal credentials not configured"**
    - Check `.env` has `ONESIGNAL_APP_ID` and `ONESIGNAL_REST_API_KEY`
    - Run `php artisan config:clear`

2. **"401 Unauthorized"**
    - REST API Key is incorrect
    - Check OneSignal Dashboard → Settings → Keys & IDs

3. **"400 Bad Request"**
    - Email address not verified in OneSignal
    - Sender email not configured
    - Check OneSignal Dashboard → Settings → Email

4. **Email not received:**
    - Check spam folder
    - Verify sender email is configured in OneSignal
    - Check OneSignal dashboard for delivery status
    - Ensure DNS records are configured

---

## Debugging

### Check Logs:

```bash
tail -f storage/logs/laravel.log
```

Look for OneSignal-related errors.

### Test Credentials:

```php
// In tinker
dd([
    'app_id' => config('services.onesignal.app_id'),
    'has_api_key' => !empty(config('services.onesignal.rest_api_key')),
]);
```

---

## Next Steps

Once testing is successful:

1. ✅ Remove test routes before production (or they're already protected)
2. ✅ Configure proper sender email in OneSignal
3. ✅ Set up DNS records for email authentication
4. ✅ Test with real user registration flow

---

## Quick Test Checklist

- [ ] `.env` has `ONESIGNAL_APP_ID` and `ONESIGNAL_REST_API_KEY`
- [ ] Run `php artisan config:clear`
- [ ] Visit `/test/onesignal` (while logged in)
- [ ] Check email inbox
- [ ] Check OneSignal dashboard
- [ ] Test email verification flow
