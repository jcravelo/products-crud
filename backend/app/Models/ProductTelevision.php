<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductTelevision extends Model
{
    protected $fillable = ['product_id', 'screen_type', 'screen_size'];

    protected $casts = [
        'screen_size' => 'float',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
