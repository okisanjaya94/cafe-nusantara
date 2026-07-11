<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CafeProfile extends Model
{
    protected $fillable = [
        'cafe_name', 'address', 'phone', 'whatsapp_number',
        'email', 'opening_hours', 'lat', 'lng',
        'description', 'logo',
    ];

    protected function casts(): array
    {
        return [
            'lat' => 'decimal:7',
            'lng' => 'decimal:7',
        ];
    }
}
