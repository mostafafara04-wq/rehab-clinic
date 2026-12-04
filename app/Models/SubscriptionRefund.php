<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionRefund extends Model
{
    use HasFactory;

    protected $fillable = [
        'subscription_id',
        'amount',
        'refund_date',
        'reason',
        'idempotency_key',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'refund_date' => 'date',
    ];

    public function subscription()
    {
        return $this->belongsTo(
            Subscription::class
        );
    }
}
