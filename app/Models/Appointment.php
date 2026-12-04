<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Appointment extends Model
{
    protected $fillable = [
        'patient_id',
        'appointment_date',
        'start_time',
        'end_time',
        'status',
        'individual_total',
        'discount',
        'final_total',
        'notes',
        'cancelled_at',
    ];

    protected $casts = [
        'appointment_date' => 'date',
        'individual_total' => 'decimal:2',
        'discount' => 'decimal:2',
        'final_total' => 'decimal:2',
        'cancelled_at' => 'datetime',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(AppointmentSession::class);
    }
}
