<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionFreeze extends Model
{
    protected $fillable = [
        'subscription_id',
        'start_date',
        'end_date',
        'days',
        'notes',
    ];

    public function subscription()
    {
        return $this->belongsTo(
            Subscription::class
        );
    }
}
