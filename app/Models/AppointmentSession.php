<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class AppointmentSession extends Model
{
    protected $fillable = [
        'appointment_id',
        'session_type_id',
        'subscription_id',
        'session_name',
        'duration',
        'price',
        'discount',
        'sort_order',
        'start_time',
        'end_time',
        'status',
        'is_deducted',
        'commission_percentage',
        'commission_amount',
        'commission_payout_id',
    ];

    protected $casts = [
        'duration' => 'integer',
        'price' => 'decimal:2',
        'discount' => 'decimal:2',
        'sort_order' => 'integer',
        'is_deducted' => 'boolean',
        'commission_percentage' => 'decimal:2',
        'commission_amount' => 'decimal:2',
    ];

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function sessionType(): BelongsTo
    {
        return $this->belongsTo(SessionType::class);
    }

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }

    public function therapists(): BelongsToMany
    {
        return $this->belongsToMany(
            Therapist::class,
            'appointment_session_therapist'
        )
            ->withPivot(['start_time', 'end_time'])
            ->withTimestamps();
    }

    public function commissionPayout(): BelongsTo
    {
        return $this->belongsTo(TherapistCommissionPayout::class, 'commission_payout_id');
    }
}
