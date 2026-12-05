<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Support\StorefrontContent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $content = StorefrontContent::load();

        $query = Product::with('category');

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
            $category = Category::with('children')->where('slug', $categorySlug)->first();
            if ($category) {
                $catIds = $category->children->pluck('id')->push($category->id)->all();
                $query->whereIn('category_id', $catIds);
            }
        }

        if ($subcategory = $request->query('subcategory')) {
            $query->where('subcategory', $subcategory);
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

        $categories = Category::with('children')
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->get();

        $subcategories = Product::whereNotNull('subcategory')
            ->distinct()
            ->pluck('subcategory')
            ->sort()
            ->values();

        $brands = Product::distinct()->pluck('brand')->filter()->sort()->values();

        if ($request->boolean('partial') || $request->expectsJson()) {
            return response()->json([
                'html' => view('shop.partials.grid', [
                    'products' => $products,
                    'content' => $content,
                ])->render(),
                'total' => $products->total(),
            ]);
        }

        return view('shop.index', [
            'content' => $content,
            'products' => $products,
            'categories' => $categories,
            'subcategories' => $subcategories,
            'brands' => $brands,
            'sizes' => ['XS', 'S', 'M', 'L', 'XL', 'XXL'],
        ]);
    }

    public function show(string $slug): View
    {
        $content = StorefrontContent::load();
        $product = Product::with('category')->where('slug', $slug)->firstOrFail();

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
        ]);
    }
}
