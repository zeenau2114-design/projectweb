<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Filament extends Model
{
    protected $fillable = [
        'name',
        'sku',
        'description',
        'category_id',
        'brand_id',
        'color_id',
        'price',
        'stock_quantity',
        'minimum_stock',
        'weight',
        'diameter',
        'print_temp_min',
        'print_temp_max',
        'bed_temp',
        'image_path',
        'status',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'stock_quantity' => 'integer',
        'minimum_stock' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(FilamentCategory::class, 'category_id');
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(FilamentBrand::class, 'brand_id');
    }

    public function color(): BelongsTo
    {
        return $this->belongsTo(FilamentColor::class, 'color_id');
    }

    public function transactionDetails(): HasMany
    {
        return $this->hasMany(TransactionDetail::class);
    }

    // Accessor untuk mengetahui apakah stok hampir habis
    public function isLowStock(): bool
    {
        return $this->stock_quantity <= $this->minimum_stock;
    }
}
