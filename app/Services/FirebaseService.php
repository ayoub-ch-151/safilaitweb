<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Firebase service for push notifications and future communication
 * with client mobile app and chauffeur mobile app.
 */
class FirebaseService
{
    protected ?string $serverKey = null;

    protected ?string $projectId = null;

    public function __construct()
    {
        $this->serverKey = config('firebase.server_key') ?? env('FIREBASE_SERVER_KEY');
        $this->projectId = config('firebase.project_id') ?? env('FIREBASE_PROJECT_ID');
    }

    /**
     * Send a push notification to a device via FCM (Firebase Cloud Messaging).
     * Token: FCM device token from the mobile app.
     *
     * @param  string  $token  FCM device token
     * @param  string  $title  Notification title
     * @param  string  $body  Notification body
     * @param  array  $data  Optional data payload for the app
     * @return bool
     */
    public function sendPushNotification(string $token, string $title, string $body, array $data = []): bool
    {
        if (! config('firebase.fcm.enabled') || ! $this->serverKey) {
            Log::debug('Firebase FCM not configured or disabled, skipping notification.');

            return false;
        }

        $payload = [
            'to' => $token,
            'notification' => [
                'title' => $title,
                'body' => $body,
            ],
            'data' => $data,
        ];

        try {
            $response = Http::withHeaders([
                'Authorization' => 'key=' . $this->serverKey,
                'Content-Type' => 'application/json',
            ])->post('https://fcm.googleapis.com/fcm/send', $payload);

            if (! $response->successful()) {
                Log::warning('Firebase FCM request failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return false;
            }

            return true;
        } catch (\Throwable $e) {
            Log::error('Firebase FCM exception: ' . $e->getMessage());

            return false;
        }
    }

    /**
     * Send notification to multiple device tokens (e.g. all clients or chauffeurs).
     *
     * @param  array  $tokens  Array of FCM device tokens
     * @param  string  $title
     * @param  string  $body
     * @param  array  $data
     * @return int  Number of successful sends
     */
    public function sendToMany(array $tokens, string $title, string $body, array $data = []): int
    {
        $sent = 0;
        foreach ($tokens as $token) {
            if ($this->sendPushNotification($token, $title, $body, $data)) {
                $sent++;
            }
        }

        return $sent;
    }

    /**
     * Check if Firebase is configured and ready for notifications.
     */
    public function isConfigured(): bool
    {
        return (bool) $this->serverKey && config('firebase.fcm.enabled');
    }
}
