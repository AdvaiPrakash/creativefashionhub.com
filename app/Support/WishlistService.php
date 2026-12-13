<?php

namespace App\Support;

use App\Models\Product;
use App\Models\User;
use App\Models\WishlistItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistService
{
    public static function getProductIds(Request $request): array
    {
        if (Auth::check()) {
            return WishlistItem::where('user_id', Auth::id())
                ->pluck('product_id')
                ->map(fn ($id) => (int) $id)
                ->values()
                ->all();
        }

        $ids = $request->session()->get('wishlist', []);
        return array_values(array_unique(array_map('intval', is_array($ids) ? $ids : [])));
    }

    public static function toggle(Request $request, int $productId): array
    {
        if (Auth::check()) {
            $existing = WishlistItem::where('user_id', Auth::id())
                ->where('product_id', $productId)
                ->first();

            if ($existing) {
                $existing->delete();
                $wishlisted = false;
            } else {
                WishlistItem::firstOrCreate([
                    'user_id' => Auth::id(),
                    'product_id' => $productId,
                ]);
                $wishlisted = true;
            }

            $ids = self::getProductIds($request);
            return [
                'wishlisted' => $wishlisted,
                'count' => count($ids),
                'ids' => $ids,
            ];
        }

        $ids = self::getProductIds($request);
        if (in_array($productId, $ids, true)) {
            $ids = array_values(array_diff($ids, [$productId]));
            $wishlisted = false;
        } else {
            $ids[] = $productId;
            $ids = array_values(array_unique($ids));
            $wishlisted = true;
        }

        $request->session()->put('wishlist', $ids);

        return [
            'wishlisted' => $wishlisted,
            'count' => count($ids),
            'ids' => $ids,
        ];
    }

    public static function remove(Request $request, int $productId): array
    {
        if (Auth::check()) {
            WishlistItem::where('user_id', Auth::id())
                ->where('product_id', $productId)
                ->delete();
        } else {
            $ids = array_values(array_diff(self::getProductIds($request), [$productId]));
            $request->session()->put('wishlist', $ids);
        }

        $ids = self::getProductIds($request);
        return [
            'count' => count($ids),
            'ids' => $ids,
        ];
    }

    public static function syncGuestIds(Request $request, array $localIds): array
    {
        $clean = array_values(array_unique(array_filter(array_map('intval', $localIds), fn ($id) => $id > 0)));
        if (empty($clean)) {
            return self::getProductIds($request);
        }

        $validIds = Product::whereIn('id', $clean)->pluck('id')->map(fn ($id) => (int) $id)->all();

        if (Auth::check()) {
            foreach ($validIds as $pid) {
                WishlistItem::firstOrCreate([
                    'user_id' => Auth::id(),
                    'product_id' => $pid,
                ]);
            }
            return self::getProductIds($request);
        }

        $merged = array_values(array_unique(array_merge(self::getProductIds($request), $validIds)));
        $request->session()->put('wishlist', $merged);
        return $merged;
    }

    public static function mergeGuestWishlistToUser(Request $request, User $user, array $localIds = []): void
    {
        $sessionIds = $request->session()->get('wishlist', []);
        $allIds = array_values(array_unique(array_filter(
            array_map('intval', array_merge(is_array($sessionIds) ? $sessionIds : [], $localIds)),
            fn ($id) => $id > 0
        )));

        if (!empty($allIds)) {
            $validIds = Product::whereIn('id', $allIds)->pluck('id')->all();
            foreach ($validIds as $pid) {
                WishlistItem::firstOrCreate([
                    'user_id' => $user->id,
                    'product_id' => $pid,
                ]);
            }
        }

        $request->session()->forget('wishlist');
    }
}
