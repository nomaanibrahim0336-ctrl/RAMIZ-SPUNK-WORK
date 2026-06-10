<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'alt_phone',
        'whatsapp',
        'house_number',
        'street',
        'city',
        'province',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
