<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FilamentBrand extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'logo_path',
        'website',
    ];

    public function filaments(): HasMany
    {
        return $this->hasMany(Filament::class, 'brand_id');
    }
}
