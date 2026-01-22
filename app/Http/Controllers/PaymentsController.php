<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Services\StripeClient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentsController extends Controller
{
    public function store(Request $request, Order $order, StripeClient $stripe): JsonResponse
    {
        // Создаем PaymentIntent с ручным списанием (authorization).
        $intent = $stripe->createManualCaptureIntent(
            amount: $order->amount,
            currency: $order->currency,
            idempotencyKey: $request->header('Idempotency-Key')
        );

        $payment = Payment::create([
            'order_id' => $order->id,
            'provider' => Payment::PROVIDER_STRIPE,
            'payment_intent_id' => $intent['id'],
            'status' => Payment::STATUS_CREATED,
            'amount_authorized' => 0,
            'amount_captured' => 0,
            'last_provider_status' => $intent['status'],
            'idempotency_key' => $request->header('Idempotency-Key'),
        ]);

        $order->update(['status' => Order::STATUS_PENDING_PAYMENT]);

        return response()->json([
            'payment_id' => $payment->id,
            'client_secret' => $intent['client_secret'],
        ]);
    }

    public function show(Payment $payment): JsonResponse
    {
        return response()->json([
            'payment_id' => $payment->id,
            'status' => $payment->status,
            'last_provider_status' => $payment->last_provider_status,
            'amount_authorized' => $payment->amount_authorized,
            'amount_captured' => $payment->amount_captured,
        ]);
    }

    public function capture(Payment $payment, StripeClient $stripe): JsonResponse
    {
        $intent = $stripe->captureIntent($payment->payment_intent_id);

        $payment->update([
            'status' => Payment::STATUS_CAPTURED,
            'amount_captured' => $intent['amount_received'],
            'last_provider_status' => $intent['status'],
        ]);

        $payment->order()->update(['status' => Order::STATUS_CONFIRMED]);

        return response()->json([
            'payment_id' => $payment->id,
            'status' => $payment->status,
        ]);
    }

    public function cancel(Payment $payment, StripeClient $stripe): JsonResponse
    {
        $intent = $stripe->cancelIntent($payment->payment_intent_id);

        $payment->update([
            'status' => Payment::STATUS_CANCELED,
            'last_provider_status' => $intent['status'],
        ]);

        $payment->order()->update(['status' => Order::STATUS_CANCELED]);

        return response()->json([
            'payment_id' => $payment->id,
            'status' => $payment->status,
        ]);
    }
}
