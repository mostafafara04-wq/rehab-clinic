<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'package_id',
        'price',
        'start_date',
        'end_date',
        'installments_count',
        'freeze_days_allowed',
        'status',
        'notes',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function sessionTypes()
    {
        return $this->belongsToMany(
            SessionType::class,
            'subscription_session_type'
        )
            ->withPivot([
                'total_quantity',
                'used_quantity',
                'remaining_quantity'
            ])
            ->withTimestamps();
    }

    public function freezes()
    {
        return $this->hasMany(
            SubscriptionFreeze::class
        );
    }

    public function refunds()
    {
        return $this->hasMany(
            SubscriptionRefund::class
        );
    }
    public function installments()
    {
        return $this->hasMany(SubscriptionInstallment::class)
            ->orderBy('installment_number');
    }
    public function appointmentSessions()
    {
        return $this->hasMany(AppointmentSession::class);
    }
}
