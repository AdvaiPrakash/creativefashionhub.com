<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\StorefrontContent;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomisationController extends Controller
{
    public function index(Request $request): View
    {
        $content = StorefrontContent::load();

        $products = Product::with('category')
            ->where('is_customizable', true)
            ->orderByDesc('is_best_seller')
            ->orderBy('id')
            ->get();

        $selectedSlug = $request->query('product');
        $selectedProduct = $selectedSlug
            ? $products->firstWhere('slug', $selectedSlug)
            : $products->first();

        if (!$selectedProduct) {
            $selectedProduct = $products->first();
        }

        return view('customisation.index', [
            'content' => $content,
            'products' => $products,
            'selectedProduct' => $selectedProduct,
        ]);
    }
}
