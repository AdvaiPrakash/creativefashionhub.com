<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Support\StorefrontContent;
use Illuminate\View\View;

class UniformsController extends Controller
{
    public function index(): View
    {
        $content = StorefrontContent::load();

        $uniformsCategory = Category::with('children')
            ->where('slug', 'uniforms')
            ->first();

        $catIds = $uniformsCategory
            ? $uniformsCategory->children->pluck('id')->push($uniformsCategory->id)->all()
            : [];

        $readyMadeUniforms = empty($catIds)
            ? collect()
            : Product::with('category')
                ->whereIn('category_id', $catIds)
                ->orderByDesc('is_best_seller')
                ->orderBy('id')
                ->get();

        $customizableUniforms = $readyMadeUniforms->where('is_customizable', true)->values();

        return view('uniforms.index', [
            'content' => $content,
            'uniformsCategory' => $uniformsCategory,
            'readyMadeUniforms' => $readyMadeUniforms,
            'customizableUniforms' => $customizableUniforms,
        ]);
    }
}
