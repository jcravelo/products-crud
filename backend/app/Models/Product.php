<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    const MARGINS = [
        'televisor' => 0.35,
        'laptop'    => 0.40,
        'zapato'    => 0.30,
    ];

    protected $fillable = ['name', 'type_id', 'sku', 'brand', 'cost', 'sale_price'];

    protected $casts = [
        'cost'       => 'float',
        'sale_price' => 'float',
    ];

    public function productType(): BelongsTo
    {
        return $this->belongsTo(ProductType::class, 'type_id');
    }

    public function television(): HasOne
    {
        return $this->hasOne(ProductTelevision::class);
    }

    public function laptop(): HasOne
    {
        return $this->hasOne(ProductLaptop::class);
    }

    public function shoe(): HasOne
    {
        return $this->hasOne(ProductShoe::class);
    }

    public function calculateSalePrice(): float
    {
        $typeName = strtolower($this->productType->name);
        $margin = self::MARGINS[$typeName] ?? 0;

        return round($this->cost * (1 + $margin), 2);
    }

    public function getSpecificAttributes(): ?Model
    {
        return match (strtolower($this->productType->name ?? '')) {
            'televisor' => $this->television,
            'laptop'    => $this->laptop,
            'zapato'    => $this->shoe,
            default     => null,
        };
    }
}
