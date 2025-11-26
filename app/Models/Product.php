<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    // CAMPOS QUE SE PUEDEN LLENAR MASIVAMENTE
    protected $fillable = [
        'code',
        'name',
        'ammount',
        'unit',
        'price',
    ];

    public function movements(): HasMany
    {
        return $this->hasMany(Movement::class);
    }
}

