<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    protected $fillable = [
        'user_id',
        'line_key',
        'product_id',
        'size',
        'quantity',
        'is_customized',
        'customization',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'is_customized' => 'boolean',
        'customization' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
