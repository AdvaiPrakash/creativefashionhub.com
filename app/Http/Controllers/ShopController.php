<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Support\StorefrontContent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $content = StorefrontContent::load();

        $query = Product::with('category');
        $activeCategory = null;
        $activeParentCategory = null;

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('name_ml', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('subcategory', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($categorySlug = $request->query('category')) {
            $category = Category::with(['children', 'parent'])->where('slug', $categorySlug)->first();
            if ($category) {
                $activeCategory = $category;
                if ($category->parent_id) {
                    $activeParentCategory = $category->parent;
                    $query->where(function ($q) use ($category) {
                        $q->where('category_id', $category->id)
                            ->orWhere(function ($subQ) use ($category) {
                                $subQ->where('category_id', $category->parent_id)
                                    ->where('subcategory', $category->name);
                            });
                    });
                } else {
                    $activeParentCategory = $category;
                    $catIds = $category->children->pluck('id')->push($category->id)->all();
                    $query->whereIn('category_id', $catIds);
                }
            }
        }

        if ($subcategory = $request->query('subcategory')) {
            $query->where('subcategory', $subcategory);
            if (!$activeCategory || !$activeCategory->parent_id) {
                $subModel = Category::with('parent')->where('name', $subcategory)->whereNotNull('parent_id')->first();
                if ($subModel) {
                    $activeCategory = $subModel;
                    $activeParentCategory = $subModel->parent;
                }
            }
        }

        if ($gender = $request->query('gender')) {
            if (in_array($gender, ['men', 'women', 'unisex', 'kids'], true)) {
                $query->where(function ($q) use ($gender) {
                    $q->where('gender', $gender);
                    if (in_array($gender, ['men', 'women'], true)) {
                        $q->orWhere('gender', 'unisex');
                    }
                });
            }
        }

        if ($size = $request->query('size')) {
            $query->whereJsonContains('sizes', $size);
        }

        if ($brand = $request->query('brand')) {
            $query->where('brand', $brand);
        }

        if ($request->filled('min_price') && is_numeric($request->query('min_price'))) {
            $query->where('price', '>=', (float) $request->query('min_price'));
        }

        if ($request->filled('max_price') && is_numeric($request->query('max_price'))) {
            $query->where('price', '<=', (float) $request->query('max_price'));
        }

        if ($request->boolean('in_stock')) {
            $query->where('in_stock', true);
        }

        if ($request->boolean('customizable')) {
            $query->where('is_customizable', true);
        }

        $sort = $request->query('sort', 'featured');
        match ($sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'newest' => $query->orderBy('created_at', 'desc'),
            default => $query->orderByDesc('is_best_seller')->orderByDesc('is_featured')->orderBy('id'),
        };

        $products = $query->paginate(12)->withQueryString();

        if ($request->boolean('partial') || $request->expectsJson()) {
            $isMl = app()->getLocale() === 'ml';
            $heading = $search
                ? ($isMl ? "തിരയൽ ഫലങ്ങൾ: \"{$search}\"" : "Search Results for \"{$search}\"")
                : ($activeCategory ? $activeCategory->localizedName() : ($isMl ? 'എല്ലാ ഉൽപ്പന്നങ്ങളും' : 'All Products'));

            return response()->json([
                'html' => view('shop.partials.grid', [
                    'products' => $products,
                    'content' => $content,
                    'activeCategory' => $activeCategory,
                ])->render(),
                'total' => $products->total(),
                'heading' => $heading,
            ]);
        }

        $categories = Category::sidebarTree();

        $subcategories = collect(Cache::remember('cfh.shop_subcategories_v2', 600, fn () => Product::whereNotNull('subcategory')
            ->distinct()
            ->pluck('subcategory')
            ->sort()
            ->values()
            ->all()));

        $brands = collect(Cache::remember('cfh.shop_brands_v2', 600, fn () => Product::distinct()
            ->pluck('brand')
            ->filter()
            ->sort()
            ->values()
            ->all()));

        return view('shop.index', [
            'content' => $content,
            'products' => $products,
            'categories' => $categories,
            'subcategories' => $subcategories,
            'brands' => $brands,
            'sizes' => ['XS', 'S', 'M', 'L', 'XL', 'XXL'],
            'activeCategory' => $activeCategory,
            'activeParentCategory' => $activeParentCategory,
        ]);
    }

    public function show(Request $request, string $slug): View
    {
        $content = StorefrontContent::load();
        $product = Product::with('category.parent')->where('slug', $slug)->firstOrFail();

        $activeCategory = null;
        $activeParentCategory = null;

        if ($categorySlug = $request->query('category')) {
            $activeCategory = Category::with('parent')->where('slug', $categorySlug)->first();
        }
        if (!$activeCategory) {
            $activeCategory = $product->category;
        }
        if ($activeCategory) {
            $activeParentCategory = $activeCategory->parent_id ? $activeCategory->parent : $activeCategory;
        }

        $related = Product::where('id', '!=', $product->id)
            ->where(function ($q) use ($product) {
                $q->where('category_id', $product->category_id)
                    ->orWhere('gender', $product->gender);
            })
            ->limit(4)
            ->get();

        return view('shop.show', [
            'content' => $content,
            'product' => $product,
            'related' => $related,
            'activeCategory' => $activeCategory,
            'activeParentCategory' => $activeParentCategory,
        ]);
    }
}
