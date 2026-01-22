<?php

namespace App\Services;

use Illuminate\Support\Arr;

class StripeClient
{
    // В этом классе должны быть реальные вызовы SDK Stripe.
    public function createManualCaptureIntent(int $amount, string $currency, ?string $idempotencyKey): array
    {
        return [
            'id' => 'pi_test_123',
            'status' => 'requires_confirmation',
            'client_secret' => 'pi_test_123_secret_456',
        ];
    }

    public function captureIntent(string $paymentIntentId): array
    {
        return [
            'id' => $paymentIntentId,
            'status' => 'succeeded',
            'amount_received' => 1000,
        ];
    }

    public function cancelIntent(string $paymentIntentId): array
    {
        return [
            'id' => $paymentIntentId,
            'status' => 'canceled',
        ];
    }

    public function constructWebhookEvent(string $payload, ?string $signature): array
    {
        $decoded = json_decode($payload, true) ?? [];

        return [
            'id' => Arr::get($decoded, 'id', 'evt_test_123'),
            'type' => Arr::get($decoded, 'type', 'payment_intent.succeeded'),
            'data' => Arr::get($decoded, 'data', [
                'object' => [
                    'id' => 'pi_test_123',
                    'status' => 'requires_capture',
                    'amount' => 1000,
                ],
            ]),
        ];
    }
}
