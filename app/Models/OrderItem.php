<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'product_name',
        'product_image',
        'size',
        'quantity',
        'unit_price',
        'customization_fee',
        'line_total',
        'is_customized',
        'customization_details',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'customization_fee' => 'decimal:2',
        'line_total' => 'decimal:2',
        'is_customized' => 'boolean',
        'customization_details' => 'array',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
