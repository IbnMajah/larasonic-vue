<?php

declare(strict_types=1);

namespace App\Services;

use Exception;
use RuntimeException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Config;

final class OneSignalEmailService
{
    private string $appId;

    private string $restApiKey;

    private string $apiUrl = 'https://onesignal.com/api/v1/notifications';

    public function __construct()
    {
        $this->appId = Config::get('services.onesignal.app_id');
        $this->restApiKey = Config::get('services.onesignal.rest_api_key');

        if (! $this->appId || ! $this->restApiKey) {
            throw new RuntimeException('OneSignal credentials not configured. Please set ONESIGNAL_APP_ID and ONESIGNAL_REST_API_KEY in your .env file.');
        }
    }

    /**
     * Send email via OneSignal REST API
     *
     * @param  string|array  $emailAddresses  Single email or array of emails
     * @param  string  $subject  Email subject
     * @param  string  $htmlBody  HTML email body
     * @param  string|null  $preheader  Optional preheader text
     */
    public function sendEmail($emailAddresses, string $subject, string $htmlBody, ?string $preheader = null): array
    {
        // Convert single email to array
        $emails = is_array($emailAddresses) ? $emailAddresses : [$emailAddresses];

        $payload = [
            'app_id' => $this->appId,
            'include_email_tokens' => $emails,
            'email_subject' => $subject,
            'email_body' => $htmlBody,
        ];

        if ($preheader) {
            $payload['email_preheader'] = $preheader;
        }

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json; charset=utf-8',
                'Authorization' => 'Basic '.$this->restApiKey,
            ])->post($this->apiUrl, $payload);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                ];
            }

            Log::error('OneSignal email send failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return [
                'success' => false,
                'error' => $response->body(),
            ];
        } catch (Exception $e) {
            Log::error('OneSignal email send exception', [
                'message' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Render a Blade template to HTML
     *
     * @param  string  $view  Blade view path
     * @param  array  $data  Data to pass to the view
     * @return string Rendered HTML
     */
    public function renderBladeTemplate(string $view, array $data = []): string
    {
        return View::make($view, $data)->render();
    }

    /**
     * Send email using a Blade template
     *
     * @param  string|array  $emailAddresses  Single email or array of emails
     * @param  string  $subject  Email subject
     * @param  string  $template  Blade template path
     * @param  array  $data  Data to pass to the template
     * @param  string|null  $preheader  Optional preheader text
     */
    public function sendEmailWithTemplate($emailAddresses, string $subject, string $template, array $data = [], ?string $preheader = null): array
    {
        $htmlBody = $this->renderBladeTemplate($template, $data);

        return $this->sendEmail($emailAddresses, $subject, $htmlBody, $preheader);
    }
}
