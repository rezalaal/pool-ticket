<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    /** @use HasFactory<\Database\Factories\TicketFactory> */
    use HasFactory;

    protected $fillable = [
        'tariff_id',
        'people_count',
        'total_amount',
        'printed_at',
    ];

    protected $casts = [
        'printed_at' => 'datetime',
    ];

    public function tariff()
    {
        return $this->belongsTo(Tariff::class);
    }

    public function lockers()
    {
        return $this->belongsToMany(Locker::class, 'locker_ticket')->withTimestamps();
    }
}
