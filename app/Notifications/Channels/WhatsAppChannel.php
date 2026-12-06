<?php

namespace App\Notifications\Channels;

use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class WhatsAppChannel
{
    public function send(object $notifiable, Notification $notification): void
    {
        $apiKey = config('services.whatsapp.api_key');

        if (! $apiKey) {
            return;
        }

        $endpoint = config('services.whatsapp.endpoint');
        $recipient = config('services.whatsapp.admin_to');

        if (! $endpoint || ! $recipient) {
            throw new RuntimeException('WHATSAPP_API_URL dan WHATSAPP_ADMIN_TO wajib diisi saat WhatsApp diaktifkan.');
        }

        Http::withToken($apiKey)
            ->timeout(10)
            ->post($endpoint, [
                'to' => $recipient,
                'message' => $notification->toWhatsapp(),
            ])
            ->throw();
    }
}
