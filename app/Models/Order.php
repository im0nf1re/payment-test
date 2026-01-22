<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const STATUS_NEW = 'new';
    public const STATUS_PENDING_PAYMENT = 'pending_payment';
    public const STATUS_RESERVED = 'reserved';
    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_CANCELED = 'canceled';

    protected $fillable = [
        'user_id',
        'amount',
        'currency',
        'status',
    ];

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
