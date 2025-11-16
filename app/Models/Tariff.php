<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Tariff extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'price_per_person',
        'is_active',
    ];

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}
