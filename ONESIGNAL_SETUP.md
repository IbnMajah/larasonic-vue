# OneSignal Email Setup Guide

This guide explains how to set up OneSignal for sending emails in your Laravel application, using Blade templates.

## Prerequisites

1. OneSignal account (sign up at https://onesignal.com)
2. OneSignal App ID
3. OneSignal REST API Key

## Configuration

### 1. Add Environment Variables

Add these to your `.env` file:

```env
ONESIGNAL_APP_ID=your-app-id-here
ONESIGNAL_REST_API_KEY=your-rest-api-key-here
ONESIGNAL_SENDER_EMAIL=majaboujallow@gmail.com
ONESIGNAL_SENDER_NAME="HillTop Radio"
```

**Where to find these:**

- **App ID**: OneSignal Dashboard → Settings → Keys & IDs → App ID
- **REST API Key**: OneSignal Dashboard → Settings → Keys & IDs → REST API Key
- **Sender Email**: Your verified sender email (must be verified in OneSignal dashboard)
- **Sender Name**: Display name for emails (optional, defaults to "HillTop Radio")

### 2. Configure Email in OneSignal Dashboard

**Important:** The sender email must be verified in OneSignal before you can send emails.

1. Go to **Settings → Email → Senders**
2. Click **Add Sender**
3. Enter your sender email: `majaboujallow@gmail.com`
4. Enter sender name: `HillTop Radio` (or your preferred name)
5. Set reply-to address (can be the same as sender email)
6. **Verify your sender identity:**
    - OneSignal will provide DNS records to add to your domain
    - For Gmail addresses, you may need to verify via email confirmation
    - Follow the verification steps provided by OneSignal
7. Wait for verification to complete (can take a few minutes to 24 hours)

**Note:** For Gmail addresses, OneSignal may require additional verification steps. Make sure to complete all verification requirements.

For detailed instructions, see: https://documentation.onesignal.com/docs/email-setup

## How It Works

### Email Service (`OneSignalEmailService`)

The service provides three main methods:

1. **`sendEmail()`** - Send email with raw HTML
2. **`renderBladeTemplate()`** - Render a Blade template to HTML
3. **`sendEmailWithTemplate()`** - Send email using a Blade template

### Email Verification

The system automatically uses OneSignal for email verification when:

- A new user registers
- A user requests a new verification email

The verification email uses the template at `resources/views/emails/verify-email.blade.php`

### Custom Email Templates

You can create custom email templates and send them via OneSignal:

```php
use App\Services\OneSignalEmailService;

$oneSignal = app(OneSignalEmailService::class);

$oneSignal->sendEmailWithTemplate(
    'user@example.com',
    'Welcome to Our Service',
    'emails.welcome', // Blade template path
    [
        'user' => $user,
        'customData' => 'value',
    ],
    'Welcome! We\'re excited to have you.' // Optional preheader
);
```

## Example: Using the Team Invitation Template

To use the existing `team-invitation.blade.php` template:

```php
use App\Services\OneSignalEmailService;

$oneSignal = app(OneSignalEmailService::class);

$oneSignal->sendEmailWithTemplate(
    $invitation->email,
    'You have been invited to join the ' . $team->name . ' team!',
    'emails.team-invitation',
    [
        'invitation' => $invitation,
        'team' => $team,
        'acceptUrl' => $acceptUrl,
    ],
    'Join the team and start collaborating!'
);
```

## Testing

### Test Email Sending

```php
// In tinker or a controller
use App\Services\OneSignalEmailService;

$oneSignal = app(OneSignalEmailService::class);

$result = $oneSignal->sendEmail(
    'test@example.com',
    'Test Email',
    '<h1>Hello!</h1><p>This is a test email.</p>',
    'Test email preheader'
);

dd($result); // Check if success is true
```

### Test Email Verification

1. Create a new user account
2. Check your OneSignal dashboard for email delivery status
3. Check the user's email inbox for the verification email

## Troubleshooting

### Emails Not Sending

1. **Check credentials**: Verify `ONESIGNAL_APP_ID` and `ONESIGNAL_REST_API_KEY` are correct
2. **Check logs**: Check `storage/logs/laravel.log` for errors
3. **Verify sender**: Ensure your sender email is verified in OneSignal
4. **Check DNS**: Ensure DNS records are properly configured for your sending domain

### Template Not Rendering

1. Ensure the Blade template exists at the specified path
2. Check that all variables passed to the template are available
3. Verify Blade syntax is correct

### Common Errors

- **"OneSignal credentials not configured"**: Add `ONESIGNAL_APP_ID` and `ONESIGNAL_REST_API_KEY` to `.env`
- **"401 Unauthorized"**: Check that your REST API Key is correct
- **"400 Bad Request"**: Verify your email addresses are valid and your sender is verified

## API Reference

### OneSignalEmailService Methods

#### `sendEmail($emailAddresses, string $subject, string $htmlBody, ?string $preheader = null)`

Send an email with raw HTML content.

**Parameters:**

- `$emailAddresses`: String or array of email addresses
- `$subject`: Email subject line
- `$htmlBody`: HTML email body
- `$preheader`: Optional preheader text (shown in email preview)

**Returns:** Array with `success` boolean and `data`/`error`

#### `renderBladeTemplate(string $view, array $data = [])`

Render a Blade template to HTML.

**Parameters:**

- `$view`: Blade view path (e.g., `'emails.welcome'`)
- `$data`: Data array to pass to the view

**Returns:** Rendered HTML string

#### `sendEmailWithTemplate($emailAddresses, string $subject, string $template, array $data = [], ?string $preheader = null)`

Send an email using a Blade template.

**Parameters:**

- `$emailAddresses`: String or array of email addresses
- `$subject`: Email subject line
- `$template`: Blade template path
- `$data`: Data array to pass to the template
- `$preheader`: Optional preheader text

**Returns:** Array with `success` boolean and `data`/`error`

## Additional Resources

- [OneSignal Email Documentation](https://documentation.onesignal.com/docs/email-messaging)
- [OneSignal Email Setup Guide](https://documentation.onesignal.com/docs/email-setup)
- [OneSignal REST API Reference](https://documentation.onesignal.com/reference/create-notification)
