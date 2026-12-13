<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\CartService;
use App\Support\StorefrontContent;
use App\Support\WishlistService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(Request $request): View
    {
        $content = StorefrontContent::load();
        $ids = WishlistService::getProductIds($request);

        $products = empty($ids)
            ? collect()
            : Product::with('category')->whereIn('id', $ids)->get()->sortBy(
                fn (Product $p) => array_search($p->id, $ids, true)
            )->values();

        return view('wishlist.index', [
            'content' => $content,
            'products' => $products,
        ]);
    }

    public function toggle(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
        ]);

        $result = WishlistService::toggle($request, (int) $validated['product_id']);

        if ($request->expectsJson()) {
            return response()->json($result);
        }

        return back()->with('wishlist_success', $result['wishlisted'] ? 'Added to your wishlist.' : 'Removed from your wishlist.');
    }

    public function remove(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer'],
        ]);

        $result = WishlistService::remove($request, (int) $validated['product_id']);

        if ($request->expectsJson()) {
            return response()->json($result);
        }

        return back()->with('wishlist_success', 'Removed from your wishlist.');
    }

    public function moveToCart(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'size' => ['nullable', 'string', 'max:32'],
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $size = $validated['size'] ?? ($product->sizes[0] ?? 'M');

        $added = CartService::addItem($request, $product, $size, 1);
        if (isset($added['error'])) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $added['error']], 422);
            }
            return back()->with('wishlist_error', $added['error']);
        }

        $wishlistResult = WishlistService::remove($request, $product->id);
        $summary = CartService::summary($added['cart']);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'cart_count' => $summary['count'],
                'wishlist_count' => $wishlistResult['count'],
                'wishlist_ids' => $wishlistResult['ids'],
            ]);
        }

        return back()->with('wishlist_success', 'Moved item to your shopping cart.');
    }

    public function sync(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_ids' => ['nullable', 'array'],
            'product_ids.*' => ['integer'],
        ]);

        $ids = WishlistService::syncGuestIds($request, $validated['product_ids'] ?? []);

        return response()->json([
            'ids' => $ids,
            'count' => count($ids),
        ]);
    }
}
