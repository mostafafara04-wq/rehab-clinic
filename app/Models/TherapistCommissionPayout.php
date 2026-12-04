<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TherapistCommissionPayout extends Model
{
    protected $fillable = [
        'therapist_id',
        'amount',
        'payout_date',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payout_date' => 'date',
    ];

    public function therapist(): BelongsTo
    {
        return $this->belongsTo(Therapist::class);
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(AppointmentSession::class, 'commission_payout_id');
    }
}
