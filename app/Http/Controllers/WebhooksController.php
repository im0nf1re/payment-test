<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\PaymentEventLog;
use App\Services\StripeClient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WebhooksController extends Controller
{
    public function handleStripe(Request $request, StripeClient $stripe): JsonResponse
    {
        $payload = $request->getContent();
        $signature = $request->header('Stripe-Signature');

        $event = $stripe->constructWebhookEvent($payload, $signature);

        if (PaymentEventLog::where('event_id', $event['id'])->exists()) {
            return response()->json(['status' => 'ignored']);
        }

        PaymentEventLog::create([
            'event_id' => $event['id'],
            'type' => $event['type'],
            'payload_hash' => hash('sha256', $payload),
            'processed_at' => now(),
        ]);

        $intent = $event['data']['object'];
        $payment = Payment::where('payment_intent_id', $intent['id'])->first();

        if ($payment) {
            $payment->update([
                'last_provider_status' => $intent['status'],
                'status' => Payment::mapStripeStatus($intent['status']),
                'amount_authorized' => $intent['amount'] ?? 0,
            ]);
        }

        return response()->json(['status' => 'ok']);
    }
}
