<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Services\OneSignalEmailService;

final class TestOneSignalController extends Controller
{
    /**
     * Test OneSignal email sending
     * Only available in non-production environments
     */
    public function __invoke(Request $request): JsonResponse
    {
        // Only allow in non-production
        if (app()->environment('production')) {
            return response()->json(['error' => 'Not available in production'], 403);
        }

        $email = $request->input('email', auth()->user()?->email);

        if (! $email) {
            return response()->json([
                'error' => 'Email is required. Provide ?email=your@email.com or be logged in.',
            ], 400);
        }

        try {
            $oneSignal = app(OneSignalEmailService::class);

            // Test 1: Simple HTML email
            $result = $oneSignal->sendEmail(
                $email,
                'OneSignal Test Email',
                '<h1>Test Email from OneSignal</h1><p>If you received this, OneSignal is working correctly!</p><p>Sent at: '.now()->toDateTimeString().'</p>',
                'Testing OneSignal email integration'
            );

            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'message' => 'Test email sent successfully!',
                    'email' => $email,
                    'onesignal_response' => $result['data'] ?? null,
                ]);
            }

            return response()->json([
                'success' => false,
                'error' => 'Failed to send email',
                'details' => $result['error'] ?? 'Unknown error',
            ], 500);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Test email with Blade template
     */
    public function testTemplate(Request $request): JsonResponse
    {
        // Only allow in non-production
        if (app()->environment('production')) {
            return response()->json(['error' => 'Not available in production'], 403);
        }

        $email = $request->input('email', auth()->user()?->email);

        if (! $email) {
            return response()->json([
                'error' => 'Email is required. Provide ?email=your@email.com or be logged in.',
            ], 400);
        }

        try {
            $oneSignal = app(OneSignalEmailService::class);

            // Test with verify-email template
            $result = $oneSignal->sendEmailWithTemplate(
                $email,
                'Test Email Verification Template',
                'emails.verify-email',
                [
                    'user' => auth()->user() ?? (object) ['name' => 'Test User', 'email' => $email],
                    'verificationUrl' => url('/test-verification-url'),
                    'appName' => config('app.name'),
                ],
                'Testing email template rendering'
            );

            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'message' => 'Test email with template sent successfully!',
                    'email' => $email,
                    'template' => 'emails.verify-email',
                    'onesignal_response' => $result['data'] ?? null,
                ]);
            }

            return response()->json([
                'success' => false,
                'error' => 'Failed to send email',
                'details' => $result['error'] ?? 'Unknown error',
            ], 500);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
