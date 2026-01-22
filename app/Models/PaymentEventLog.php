<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentEventLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'event_id',
        'type',
        'payload_hash',
        'processed_at',
    ];
}
