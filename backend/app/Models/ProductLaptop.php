<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductLaptop extends Model
{
    protected $fillable = ['product_id', 'processor', 'ram_memory'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
