<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrdersController extends Controller
{
    // Создание заказа со статусом pending_payment.
    public function store(Request $request): JsonResponse
    {
        $order = Order::create([
            'user_id' => $request->integer('user_id'),
            'amount' => $request->integer('amount'),
            'currency' => $request->string('currency', 'usd'),
            'status' => Order::STATUS_PENDING_PAYMENT,
        ]);

        return response()->json([
            'order_id' => $order->id,
            'status' => $order->status,
        ]);
    }
}
