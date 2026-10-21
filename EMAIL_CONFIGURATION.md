# Email Configuration Guide

## Configuration Values Explained

### Basic Settings

- **MAIL_MAILER**: The mail driver to use (`smtp`, `mailgun`, `ses`, `postmark`, `resend`, `log`)
- **MAIL_SCHEME**: Encryption type (`tls` or `ssl` for SMTP, `null` for Mailpit)
- **MAIL_HOST**: SMTP server hostname
- **MAIL_PORT**: SMTP server port (587 for TLS, 465 for SSL, 25 for unencrypted)
- **MAIL_USERNAME**: SMTP username/email
- **MAIL_PASSWORD**: SMTP password or app password
- **MAIL_FROM_ADDRESS**: The "from" email address (must be verified with your provider)
- **MAIL_FROM_NAME**: The display name for emails

---

## Configuration Examples

### 1. Local Development (Mailpit) ✅ Current Setup

```env
MAIL_MAILER=smtp
MAIL_SCHEME=null
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```

**Note**: Mailpit is perfect for local development. View emails at `http://localhost:8025`

---

### 2. Gmail SMTP

```env
MAIL_MAILER=smtp
MAIL_SCHEME=tls
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_FROM_ADDRESS="your-email@gmail.com"
MAIL_FROM_NAME="${APP_NAME}"
```

**Note**: You need to:

1. Enable 2-Factor Authentication on your Google account
2. Generate an "App Password" (not your regular password)
3. Use the app password in `MAIL_PASSWORD`

---

### 3. Outlook/Office 365 SMTP

```env
MAIL_MAILER=smtp
MAIL_SCHEME=tls
MAIL_HOST=smtp.office365.com
MAIL_PORT=587
MAIL_USERNAME=your-email@outlook.com
MAIL_PASSWORD=your-password
MAIL_FROM_ADDRESS="your-email@outlook.com"
MAIL_FROM_NAME="${APP_NAME}"
```

---

### 4. Mailgun (Recommended for Production)

```env
MAIL_MAILER=mailgun
MAIL_FROM_ADDRESS="noreply@yourdomain.com"
MAIL_FROM_NAME="${APP_NAME}"

# Add to config/services.php or .env
MAILGUN_DOMAIN=your-domain.com
MAILGUN_SECRET=your-mailgun-secret-key
MAILGUN_ENDPOINT=api.mailgun.net
```

**Note**: Requires `guzzlehttp/guzzle` package. Sign up at mailgun.com

---

### 5. AWS SES (Amazon Simple Email Service)

```env
MAIL_MAILER=ses
MAIL_FROM_ADDRESS="noreply@yourdomain.com"
MAIL_FROM_NAME="${APP_NAME}"

# Add to config/services.php or .env
AWS_ACCESS_KEY_ID=your-access-key
AWS_SECRET_ACCESS_KEY=your-secret-key
AWS_DEFAULT_REGION=us-east-1
```

**Note**: Requires AWS account and verified domain/email

---

### 6. Postmark

```env
MAIL_MAILER=postmark
MAIL_FROM_ADDRESS="noreply@yourdomain.com"
MAIL_FROM_NAME="${APP_NAME}"

# Add to config/services.php or .env
POSTMARK_TOKEN=your-postmark-token
```

**Note**: Requires Postmark account. Great for transactional emails.

---

### 7. Resend

```env
MAIL_MAILER=resend
MAIL_FROM_ADDRESS="noreply@yourdomain.com"
MAIL_FROM_NAME="${APP_NAME}"

# Add to config/services.php or .env
RESEND_KEY=your-resend-api-key
```

**Note**: Requires Resend account. Modern email API.

---

## Quick Setup Steps

### For Production (Choose One):

1. **Sign up** for an email service (Mailgun, SES, Postmark, or Resend)
2. **Verify your domain** or email address
3. **Get your API keys/credentials**
4. **Update your `.env` file** with the appropriate configuration above
5. **Test** by creating a user and checking if verification email is sent

### For Local Development:

Your current Mailpit setup is perfect! Just make sure Mailpit is running:

```bash
# If using Laravel Sail
./vendor/bin/sail up mailpit

# Or if installed globally
mailpit
```

Then view emails at: `http://localhost:8025`

---

## Testing Email Configuration

After configuring, test with:

```bash
php artisan tinker
>>> Mail::raw('Test email', function($message) {
...     $message->to('your-email@example.com')
...            ->subject('Test Email');
... });
```

---

## Common Ports

- **587**: TLS (recommended)
- **465**: SSL
- **25**: Unencrypted (often blocked)
- **1025**: Mailpit (local only)

---

## Security Notes

- Never commit `.env` file to version control
- Use app passwords for Gmail (not your regular password)
- Verify your "from" address with your email provider
- Use TLS/SSL encryption in production
