<?php

declare(strict_types=1);

namespace App\Notifications\Channels;

use App\Services\OneSignalEmailService;
use Illuminate\Notifications\Notification;

final class OneSignalChannel
{
    public function send($notifiable, Notification $notification): void
    {
        if (! method_exists($notification, 'toOneSignal')) {
            return;
        }

        $oneSignalService = app(OneSignalEmailService::class);
        call_user_func([$notification, 'toOneSignal'], $notifiable, $oneSignalService);
    }
}
