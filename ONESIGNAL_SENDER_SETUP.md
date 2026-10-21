# Setting Up Sender Email in OneSignal

## Quick Setup for majaboujallow@gmail.com

### Step 1: Add to .env

Add this to your `.env` file:

```env
ONESIGNAL_SENDER_EMAIL=majaboujallow@gmail.com
ONESIGNAL_SENDER_NAME="HillTop Radio"
```

### Step 2: Verify Sender in OneSignal Dashboard

1. **Log in to OneSignal Dashboard**
   - Go to https://app.onesignal.com

2. **Navigate to Email Settings**
   - Click **Settings** (gear icon) in the top right
   - Go to **Email** → **Senders**

3. **Add New Sender**
   - Click **Add Sender** button
   - Enter:
     - **Email**: `majaboujallow@gmail.com`
     - **Name**: `HillTop Radio` (or your preferred name)
     - **Reply-To**: `majaboujallow@gmail.com` (or leave default)

4. **Verify the Sender**
   
   **For Gmail addresses, you have two options:**

   **Option A: Email Verification (Easiest)**
   - OneSignal will send a verification email to `majaboujallow@gmail.com`
   - Check your Gmail inbox (and spam folder)
   - Click the verification link in the email
   - Sender will be verified immediately

   **Option B: Domain Verification (More Complex)**
   - If you own a domain, you can verify the domain instead
   - OneSignal will provide DNS records (SPF, DKIM, etc.)
   - Add these records to your domain's DNS settings
   - This allows sending from any email on that domain

5. **Wait for Verification**
   - Email verification: Usually instant after clicking link
   - Domain verification: Can take a few minutes to 24 hours
   - Check status in OneSignal Dashboard → Settings → Email → Senders

### Step 3: Set as Default Sender (Optional)

1. Go to **Settings → Email → Set up Email**
2. Set `majaboujallow@gmail.com` as your default sender
3. Set default sender name to `HillTop Radio`

### Step 4: Test

After verification is complete:

1. Clear Laravel config cache:
   ```bash
   php artisan config:clear
   ```

2. Test sending an email:
   ```
   http://localhost:8000/test/onesignal
   ```

3. Check your email inbox for the test email
4. Verify the "From" address shows `majaboujallow@gmail.com`

## Troubleshooting

### "Sender not verified" error

- Make sure you completed the verification process
- Check OneSignal Dashboard → Settings → Email → Senders
- Status should show "Verified" (green checkmark)

### Gmail verification email not received

- Check spam/junk folder
- Check Gmail filters
- Try resending verification from OneSignal dashboard
- Make sure the email address is correct

### Emails going to spam

- Complete domain verification (not just email verification)
- Set up SPF and DKIM records
- Use a custom domain instead of Gmail (recommended for production)

## Important Notes

⚠️ **Gmail Limitations:**
- Gmail addresses may have sending limits
- For production, consider using a custom domain
- Gmail may mark emails as spam more often

✅ **Best Practices:**
- Use a custom domain for production
- Complete domain verification (not just email)
- Set up proper SPF, DKIM, and DMARC records
- Monitor email deliverability in OneSignal dashboard

## Next Steps

Once verified:
- ✅ Test email sending
- ✅ Monitor delivery rates in OneSignal dashboard
- ✅ Consider custom domain for production use
- ✅ Set up email analytics tracking

