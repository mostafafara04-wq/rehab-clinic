<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'notes',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];
    public function sessionTypes()
    {
        return $this->belongsToMany(
            SessionType::class
        )->withPivot('quantity')
            ->withTimestamps();
    }
    
}
