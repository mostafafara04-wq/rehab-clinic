<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SessionType extends Model
{
    protected $fillable = [
        'name',
        'category',
        'duration',
        'price',
        'is_active',
    ];

    public function products()
    {
        return $this->belongsToMany(Product::class)
            ->withPivot('quantity')
            ->withTimestamps();
    }
    public function appointmentSessions()
    {
        return $this->hasMany(AppointmentSession::class);
    }
}
