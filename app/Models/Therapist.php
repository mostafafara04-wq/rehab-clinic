<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Therapist extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'speciality',
        'commission_percentage',
        'is_active',
    ];
    public function appointmentSessions()
    {
        return $this->belongsToMany(
            AppointmentSession::class,
            'appointment_session_therapist'
        )->withTimestamps();
    }

    public function commissionPayouts()
    {
        return $this->hasMany(TherapistCommissionPayout::class);
    }
}
