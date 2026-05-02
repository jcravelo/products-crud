<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductShoe extends Model
{
    protected $fillable = ['product_id', 'material', 'size'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
