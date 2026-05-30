<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

class KPrimeSmsService
{
    protected Client $client;
    protected string $baseUrl;
    protected string $token;
    protected string $key;

    public function __construct(string $token, string $key)
    {
        $this->baseUrl = rtrim(config('kprimesms.base_url', 'https://api.kprimesms.com/v1'), '/');
        $this->token   = $token;
        $this->key     = $key;

        $this->client = new Client([
            'base_uri'    => $this->baseUrl . '/',
            'timeout'     => 15,
            'http_errors' => false,
            'verify'      => false,
        ]);
    }

    protected function headers(bool $multipart = false): array
    {
        $headers = [
            'token' => $this->token,
            'key'   => $this->key,
        ];

        if (!$multipart) {
            $headers['Content-Type'] = 'application/json';
        }

        return $headers;
    }

    public function getTemplates(): array
    {
        $response = $this->client->get('whatsapp/templates', [
            'headers' => $this->headers(),
        ]);

        return $this->format($response);
    }

    public function sendTextMessage(string $country, string $phone, string $title, string $content): array
    {
        $response = $this->client->post('whatsapp/template/text-message', [
            'headers' => $this->headers(),
            'json'    => compact('country', 'phone_number', 'title', 'content') + ['phone_number' => $phone],
        ]);

        return $this->format($response);
    }

    public function sendOtpMessage(string $country, string $phone, string $content): array
    {
        $response = $this->client->post('whatsapp/template/otp-message', [
            'headers' => $this->headers(),
            'json'    => [
                'country'      => $country,
                'phone_number' => $phone,
                'content'      => $content,
            ],
        ]);

        return $this->format($response);
    }

    public function sendTestMessage(string $country, string $phone): array
    {
        $response = $this->client->post('whatsapp/template/test-message', [
            'headers' => $this->headers(),
            'json'    => [
                'country'      => $country,
                'phone_number' => $phone,
            ],
        ]);

        return $this->format($response);
    }

    public function registerWebhook(string $url, string $secret, string $type): array
    {
        $response = $this->client->post('whatsapp/webhook/register', [
            'headers' => $this->headers(),
            'json'    => [
                'webhook_url'    => $url,
                'webhook_secret' => $secret,
                'webhook_type'   => $type,
            ],
        ]);

        return $this->format($response);
    }

    public function checkWebhookEndpoint(string $webhookId): array
    {
        $response = $this->client->post('whatsapp/webhook/check-endpoint', [
            'headers' => $this->headers(),
            'json'    => ['webhook_id' => $webhookId],
        ]);

        return $this->format($response);
    }

    public function uploadDocument(string $filePath, string $originalName): array
    {
        $response = $this->client->post('whatsapp/upload-document', [
            'headers'   => $this->headers(multipart: true),
            'multipart' => [
                [
                    'name'     => 'attachment_file',
                    'contents' => fopen($filePath, 'r'),
                    'filename' => $originalName,
                ],
            ],
        ]);

        return $this->format($response);
    }

    protected function format($response): array
    {
        $statusCode = $response->getStatusCode();
        $body       = (string) $response->getBody();

        $decoded = json_decode($body, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            $decoded = ['raw' => $body];
        }

        return [
            'status'  => $statusCode,
            'ok'      => $statusCode >= 200 && $statusCode < 300,
            'body'    => $decoded,
            'raw'     => $body,
        ];
    }
}
