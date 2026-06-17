<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FilamentColor extends Model
{
    protected $fillable = [
        'name',
        'hex_code',
        'description',
    ];

    public function filaments(): HasMany
    {
        return $this->hasMany(Filament::class, 'color_id');
    }
}
