<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FilamentCategory extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'image_path',
    ];

    public function filaments(): HasMany
    {
        return $this->hasMany(Filament::class, 'category_id');
    }
}
