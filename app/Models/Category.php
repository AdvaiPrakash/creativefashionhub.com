<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class Category extends Model
{
    protected $fillable = [
        'parent_id',
        'name',
        'name_ml',
        'slug',
        'image',
        'badge',
        'sort_order',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id')->orderBy('sort_order');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function localizedName(?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();
        return ($locale === 'ml' && !empty($this->name_ml)) ? $this->name_ml : $this->name;
    }

    public static function sidebarTree(): Collection
    {
        $rows = Cache::remember('cfh.sidebar_categories_v2', 3600, function () {
            return self::with('children')
                ->whereNull('parent_id')
                ->orderBy('sort_order')
                ->get()
                ->map(fn (self $cat) => [
                    'id' => $cat->id,
                    'parent_id' => $cat->parent_id,
                    'name' => $cat->name,
                    'name_ml' => $cat->name_ml,
                    'slug' => $cat->slug,
                    'image' => $cat->image,
                    'badge' => $cat->badge,
                    'sort_order' => $cat->sort_order,
                    'children' => $cat->children->map(fn (self $c) => [
                        'id' => $c->id,
                        'parent_id' => $c->parent_id,
                        'name' => $c->name,
                        'name_ml' => $c->name_ml,
                        'slug' => $c->slug,
                        'sort_order' => $c->sort_order,
                    ])->all(),
                ])->all();
        });

        $collection = new Collection();
        foreach ($rows as $row) {
            $childrenData = $row['children'] ?? [];
            unset($row['children']);
            $parent = (new self())->forceFill($row);
            $parent->setRelation('children', new Collection(
                array_map(fn ($c) => (new self())->forceFill($c), $childrenData)
            ));
            $collection->push($parent);
        }

        return $collection;
    }
}
