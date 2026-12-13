<?php

namespace App\Support;

use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartService
{
    public static function getCart(Request $request): array
    {
        if (Auth::check()) {
            $items = CartItem::with('product')
                ->where('user_id', Auth::id())
                ->orderBy('id')
                ->get();

            $cart = [];
            foreach ($items as $item) {
                if (!$item->product) {
                    continue;
                }
                $cart[$item->line_key] = self::formatLine(
                    $item->line_key,
                    $item->product,
                    $item->size,
                    $item->quantity,
                    $item->is_customized,
                    $item->customization,
                    $item->is_customized ? (float) $item->product->customization_fee : 0.0
                );
            }

            $request->session()->put('cart', $cart);
            return $cart;
        }

        $sessionCart = $request->session()->get('cart', []);
        if (empty($sessionCart)) {
            return [];
        }

        $productIds = array_unique(array_column($sessionCart, 'product_id'));
        $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

        $updated = [];
        foreach ($sessionCart as $key => $row) {
            $product = $products->get($row['product_id'] ?? 0);
            if (!$product) {
                continue;
            }
            $updated[$key] = self::formatLine(
                $key,
                $product,
                $row['size'] ?? ($product->sizes[0] ?? 'M'),
                (int) ($row['quantity'] ?? 1),
                (bool) ($row['is_customized'] ?? false),
                $row['customization'] ?? null,
                (float) ($row['customization_fee'] ?? 0)
            );
        }

        $request->session()->put('cart', $updated);
        return $updated;
    }

    public static function addItem(
        Request $request,
        Product $product,
        string $size,
        int $qty,
        bool $isCustomized = false,
        ?array $customization = null,
        float $customizationFee = 0.0
    ): array {
        if (!$product->in_stock || $product->stock < 1) {
            return ['error' => 'This product is currently out of stock.'];
        }

        $lineKey = md5($product->id . '|' . $size . '|' . ($isCustomized ? json_encode($customization) : 'standard'));
        $maxAllowed = min(20, (int) $product->stock);

        if (Auth::check()) {
            $existing = CartItem::where('user_id', Auth::id())
                ->where('line_key', $lineKey)
                ->first();

            $newQty = $existing ? min($maxAllowed, $existing->quantity + $qty) : min($maxAllowed, $qty);

            CartItem::updateOrCreate(
                ['user_id' => Auth::id(), 'line_key' => $lineKey],
                [
                    'product_id' => $product->id,
                    'size' => $size,
                    'quantity' => max(1, $newQty),
                    'is_customized' => $isCustomized,
                    'customization' => $customization,
                ]
            );

            $cart = self::getCart($request);
            return ['cart' => $cart];
        }

        $cart = $request->session()->get('cart', []);
        $currentQty = isset($cart[$lineKey]) ? (int) $cart[$lineKey]['quantity'] : 0;
        $newQty = min($maxAllowed, $currentQty + $qty);

        $cart[$lineKey] = self::formatLine(
            $lineKey,
            $product,
            $size,
            max(1, $newQty),
            $isCustomized,
            $customization,
            $customizationFee
        );

        $request->session()->put('cart', $cart);
        return ['cart' => $cart];
    }

    public static function updateQuantity(Request $request, string $lineKey, int $qty): array
    {
        $cart = self::getCart($request);
        if (!isset($cart[$lineKey])) {
            return ['error' => 'Cart item not found.', 'cart' => $cart];
        }

        $product = Product::find($cart[$lineKey]['product_id']);
        if (!$product || !$product->in_stock || $product->stock < 1) {
            return ['error' => 'This product is currently out of stock.', 'cart' => $cart];
        }

        $clampedQty = max(1, min(20, (int) $product->stock, $qty));

        if (Auth::check()) {
            CartItem::where('user_id', Auth::id())
                ->where('line_key', $lineKey)
                ->update(['quantity' => $clampedQty]);
            $cart = self::getCart($request);
        } else {
            $cart[$lineKey]['quantity'] = $clampedQty;
            $request->session()->put('cart', $cart);
        }

        return ['cart' => $cart, 'capped' => $qty > $clampedQty];
    }

    public static function remove(Request $request, string $lineKey): array
    {
        if (Auth::check()) {
            CartItem::where('user_id', Auth::id())
                ->where('line_key', $lineKey)
                ->delete();
            return self::getCart($request);
        }

        $cart = $request->session()->get('cart', []);
        unset($cart[$lineKey]);
        $request->session()->put('cart', $cart);
        return $cart;
    }

    public static function clear(Request $request): void
    {
        if (Auth::check()) {
            CartItem::where('user_id', Auth::id())->delete();
        }
        $request->session()->forget('cart');
    }

    public static function mergeGuestCartToUser(Request $request, User $user): void
    {
        $guestCart = $request->session()->get('cart', []);
        if (empty($guestCart)) {
            self::getCart($request);
            return;
        }

        foreach ($guestCart as $lineKey => $item) {
            $product = Product::find($item['product_id'] ?? 0);
            if (!$product || !$product->in_stock || $product->stock < 1) {
                continue;
            }

            $maxAllowed = min(20, (int) $product->stock);
            $existing = CartItem::where('user_id', $user->id)
                ->where('line_key', $lineKey)
                ->first();

            $qty = (int) ($item['quantity'] ?? 1);
            $mergedQty = $existing ? min($maxAllowed, $existing->quantity + $qty) : min($maxAllowed, $qty);

            CartItem::updateOrCreate(
                ['user_id' => $user->id, 'line_key' => $lineKey],
                [
                    'product_id' => $product->id,
                    'size' => $item['size'] ?? ($product->sizes[0] ?? 'M'),
                    'quantity' => max(1, $mergedQty),
                    'is_customized' => (bool) ($item['is_customized'] ?? false),
                    'customization' => $item['customization'] ?? null,
                ]
            );
        }

        self::getCart($request);
    }

    public static function summary(array $cart): array
    {
        $count = array_sum(array_column($cart, 'quantity'));
        $subtotal = array_sum(array_map(
            fn ($i) => ($i['unit_price'] + ($i['customization_fee'] ?? 0)) * $i['quantity'],
            $cart
        ));

        return [
            'count' => (int) $count,
            'subtotal' => (float) $subtotal,
        ];
    }

    private static function formatLine(
        string $lineKey,
        Product $product,
        string $size,
        int $qty,
        bool $isCustomized,
        ?array $customization,
        float $customizationFee
    ): array {
        return [
            'line_key' => $lineKey,
            'product_id' => $product->id,
            'slug' => $product->slug,
            'name' => $product->localizedName(),
            'image' => $product->image,
            'size' => $size,
            'quantity' => $qty,
            'unit_price' => (float) $product->price,
            'customization_fee' => $customizationFee,
            'is_customized' => $isCustomized,
            'customization' => $customization,
            'stock' => (int) $product->stock,
            'in_stock' => (bool) ($product->in_stock && $product->stock > 0),
        ];
    }
}
