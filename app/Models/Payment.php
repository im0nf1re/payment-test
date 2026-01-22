<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    public const PROVIDER_STRIPE = 'stripe';

    public const STATUS_CREATED = 'created';
    public const STATUS_REQUIRES_ACTION = 'requires_action';
    public const STATUS_AUTHORIZED = 'authorized';
    public const STATUS_CAPTURED = 'captured';
    public const STATUS_CANCELED = 'canceled';
    public const STATUS_FAILED = 'failed';

    protected $fillable = [
        'order_id',
        'provider',
        'payment_intent_id',
        'status',
        'amount_authorized',
        'amount_captured',
        'last_provider_status',
        'idempotency_key',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public static function mapStripeStatus(string $status): string
    {
        return match ($status) {
            'requires_action' => self::STATUS_REQUIRES_ACTION,
            'requires_capture' => self::STATUS_AUTHORIZED,
            'succeeded' => self::STATUS_CAPTURED,
            'canceled' => self::STATUS_CANCELED,
            'requires_payment_method', 'requires_confirmation' => self::STATUS_FAILED,
            default => self::STATUS_CREATED,
        };
    }
}
