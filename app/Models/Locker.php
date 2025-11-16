<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Locker extends Model
{
    /** @use HasFactory<\Database\Factories\LockerFactory> */
    use HasFactory;

    protected $fillable = [
        'number',
        'is_available',
    ];

    public function tickets()
    {
        return $this->belongsToMany(Ticket::class, 'locker_ticket')->withTimestamps();
    }
}
