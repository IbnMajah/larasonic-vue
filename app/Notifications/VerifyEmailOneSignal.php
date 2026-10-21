<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\User;
use Illuminate\Support\Facades\URL;
use App\Services\OneSignalEmailService;
use Illuminate\Notifications\Notification;

final class VerifyEmailOneSignal extends Notification
{
    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(User $notifiable): array
    {
        return ['onesignal'];
    }

    /**
     * Send the email verification notification via OneSignal
     */
    public function toOneSignal(User $notifiable, OneSignalEmailService $oneSignalService): void
    {
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $notifiable->id, 'hash' => sha1($notifiable->email)]
        );

        // Render the Blade template
        $htmlBody = $oneSignalService->renderBladeTemplate('emails.verify-email', [
            'user' => $notifiable,
            'verificationUrl' => $verificationUrl,
            'appName' => config('app.name'),
        ]);

        // Send via OneSignal
        $oneSignalService->sendEmail(
            $notifiable->email,
            'Verify Your Email Address',
            $htmlBody,
            'Please verify your email address to continue.'
        );
    }
}
