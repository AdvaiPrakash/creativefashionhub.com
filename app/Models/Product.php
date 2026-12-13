<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'subcategory',
        'subcategory_ml',
        'name',
        'name_ml',
        'slug',
        'brand',
        'brand_logo',
        'gender',
        'garment_type',
        'description',
        'description_ml',
        'price',
        'old_price',
        'price_display',
        'discount_label',
        'badge',
        'badge_ml',
        'image',
        'sizes',
        'stock',
        'in_stock',
        'is_customizable',
        'customization_fee',
        'is_featured',
        'is_best_seller',
        'rating',
        'reviews_count',
        'countdown_at',
    ];

    protected $casts = [
        'sizes' => 'array',
        'price' => 'decimal:2',
        'old_price' => 'decimal:2',
        'customization_fee' => 'decimal:2',
        'in_stock' => 'boolean',
        'is_customizable' => 'boolean',
        'is_featured' => 'boolean',
        'is_best_seller' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function localizedName(?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();
        return ($locale === 'ml' && !empty($this->name_ml)) ? $this->name_ml : $this->name;
    }

    public function localizedDescription(?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();
        return ($locale === 'ml' && !empty($this->description_ml)) ? $this->description_ml : ($this->description ?? '');
    }

    public function localizedSubcategory(?string $locale = null): ?string
    {
        $locale = $locale ?? app()->getLocale();
        return ($locale === 'ml' && !empty($this->subcategory_ml)) ? $this->subcategory_ml : $this->subcategory;
    }

    public function localizedBadge(?string $locale = null): ?string
    {
        $locale = $locale ?? app()->getLocale();
        return ($locale === 'ml' && !empty($this->badge_ml)) ? $this->badge_ml : $this->badge;
    }

    public function formattedPrice(): string
    {
        if (!empty($this->price_display)) {
            return $this->price_display;
        }
        return 'Rs. ' . number_format((float) $this->price, 2);
    }

    public function formattedOldPrice(): ?string
    {
        if ($this->old_price === null) {
            return null;
        }
        return 'Rs. ' . number_format((float) $this->old_price, 2);
    }

    /**
     * Convert model to card-compatible array for x-product-card.
     */
    public function toCardArray(?string $locale = null): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'title' => $this->localizedName($locale),
            'brand' => $this->brand,
            'brand_logo' => $this->brand_logo,
            'gender' => $this->gender,
            'garment_type' => $this->garment_type,
            'image' => $this->image,
            'discount' => $this->discount_label,
            'badge' => $this->localizedBadge($locale),
            'countdown' => $this->countdown_at,
            'reviews' => $this->reviews_count,
            'rating' => $this->rating,
            'old_price' => $this->formattedOldPrice(),
            'price' => $this->formattedPrice(),
            'numeric_price' => (float) $this->price,
            'sizes' => $this->sizes ?? ['S', 'M', 'L', 'XL'],
            'in_stock' => $this->in_stock,
            'stock' => $this->stock,
            'is_customizable' => $this->is_customizable,
            'customization_fee' => (float) $this->customization_fee,
        ];
    }
}
