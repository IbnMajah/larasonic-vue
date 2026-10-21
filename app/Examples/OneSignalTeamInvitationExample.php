<?php

declare(strict_types=1);

namespace App\Examples;

use Log;
use Illuminate\Support\Facades\URL;
use App\Services\OneSignalEmailService;

/**
 * Example: How to send team invitation emails using OneSignal
 *
 * This is an example file showing how to use OneSignalEmailService
 * with the team-invitation.blade.php template.
 *
 * You can adapt this code to your actual team invitation logic.
 */
final class OneSignalTeamInvitationExample
{
    public function sendTeamInvitation($invitation, $team): void
    {
        $oneSignal = app(OneSignalEmailService::class);

        // Generate the acceptance URL (adjust based on your routing)
        $acceptUrl = URL::signedRoute('team-invitations.accept', [
            'invitation' => $invitation->id,
        ]);

        // Send email using the team-invitation template
        $result = $oneSignal->sendEmailWithTemplate(
            $invitation->email,
            __('You have been invited to join the :team team!', ['team' => $team->name]),
            'emails.team-invitation', // Path to resources/views/emails/team-invitation.blade.php
            [
                'invitation' => $invitation,
                'team' => $team,
                'acceptUrl' => $acceptUrl,
            ],
            __('Join the team and start collaborating!') // Preheader text
        );

        if (! $result['success']) {
            // Handle error
            Log::error('Failed to send team invitation email', [
                'error' => $result['error'] ?? 'Unknown error',
                'email' => $invitation->email,
            ]);
        }
    }
}
