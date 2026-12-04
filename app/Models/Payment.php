<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\SubscriptionInstallment;
class Payment extends Model
{
    protected $fillable = [
        'subscription_installment_id',
        'amount',
        'payment_date',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_date' => 'date',
    ];

    public function installment(): BelongsTo
    {
        return $this->belongsTo(SubscriptionInstallment::class, 'subscription_installment_id');
    }
}

