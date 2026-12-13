<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\CartService;
use App\Support\StorefrontContent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $content = StorefrontContent::load();
        $cartMap = CartService::getCart($request);
        $cart = array_values($cartMap);
        $summary = CartService::summary($cartMap);

        return view('cart.index', [
            'content' => $content,
            'cart' => $cart,
            'subtotal' => $summary['subtotal'],
        ]);
    }

    public function add(Request $request): RedirectResponse|JsonResponse
    {
        $isCustomized = $request->boolean('is_customized');

        $rules = [
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'size' => ['nullable', 'string', 'max:32'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:20'],
            'action' => ['nullable', 'string', 'in:cart,buy_now'],
        ];

        if ($isCustomized) {
            $rules['size'] = ['required', 'string', 'max:32'];
            $rules['measurement_unit'] = ['required', 'string', 'in:in,cm'];
            $rules['measurements'] = ['required', 'array', 'min:1'];
            $rules['measurements.*'] = ['required', 'numeric', 'min:1', 'max:300'];
            $rules['fit_preference'] = ['nullable', 'string', 'max:60'];
            $rules['customisation_type'] = ['nullable', 'string', 'max:80'];
            $rules['placement'] = ['nullable', 'string', 'max:80'];
            $rules['monogram_text'] = ['nullable', 'string', 'max:40'];
            $rules['notes'] = ['nullable', 'string', 'max:500'];
            $rules['reference_image'] = ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:2048'];
        }

        $validated = $request->validate($rules);

        $product = Product::findOrFail($validated['product_id']);
        if (!$product->in_stock || $product->stock < 1) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'This product is currently out of stock.'], 422);
            }
            return back()->with('cart_error', 'This product is currently out of stock.');
        }

        $size = $validated['size'] ?? ($product->sizes[0] ?? 'M');
        $qty = (int) ($validated['quantity'] ?? 1);

        $customization = null;
        $customizationFee = 0.0;

        if ($isCustomized) {
            $refPath = null;
            if ($request->hasFile('reference_image')) {
                $refPath = $request->file('reference_image')->store('custom-refs', 'public');
            }

            $customization = [
                'unit' => $validated['measurement_unit'],
                'measurements' => $validated['measurements'],
                'fit_preference' => $validated['fit_preference'] ?? 'Regular Fit',
                'customisation_type' => $validated['customisation_type'] ?? 'Custom Measurements',
                'placement' => $validated['placement'] ?? 'Left Chest',
                'monogram_text' => $validated['monogram_text'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'reference_image' => $refPath ? '/storage/' . $refPath : null,
            ];
            $customizationFee = (float) $product->customization_fee;
        }

        $result = CartService::addItem($request, $product, $size, $qty, $isCustomized, $customization, $customizationFee);
        if (isset($result['error'])) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $result['error']], 422);
            }
            return back()->with('cart_error', $result['error']);
        }

        if (($validated['action'] ?? 'cart') === 'buy_now') {
            return redirect()->route('checkout.index');
        }

        $summary = CartService::summary($result['cart']);

        if ($request->expectsJson()) {
            return response()->json([
                'cart_count' => $summary['count'],
                'cart_total' => number_format($summary['subtotal'], 2, '.', ''),
                'message' => app()->getLocale() === 'ml'
                    ? 'ഉൽപ്പന്നം കാർട്ടിലേക്ക് ചേർത്തു!'
                    : 'Item added to your cart.',
            ]);
        }

        return redirect()->route('cart.index')->with('cart_success', app()->getLocale() === 'ml'
            ? 'ഉൽപ്പന്നം കാർട്ടിലേക്ക് ചേർത്തു!'
            : 'Item added to your cart.');
    }

    public function update(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'line_key' => ['required', 'string'],
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        $result = CartService::updateQuantity($request, $validated['line_key'], (int) $validated['quantity']);

        if ($request->expectsJson()) {
            $summary = CartService::summary($result['cart']);
            return response()->json([
                'cart_count' => $summary['count'],
                'subtotal' => number_format($summary['subtotal'], 2, '.', ''),
                'shipping' => number_format($summary['subtotal'] >= 130 ? 0 : 20, 2, '.', ''),
                'total' => number_format($summary['subtotal'] + ($summary['subtotal'] >= 130 ? 0 : 20), 2, '.', ''),
                'capped' => $result['capped'] ?? false,
                'error' => $result['error'] ?? null,
            ]);
        }

        if (isset($result['error'])) {
            return redirect()->route('cart.index')->with('cart_error', $result['error']);
        }

        return redirect()->route('cart.index');
    }

    public function remove(Request $request): RedirectResponse|JsonResponse
    {
        $lineKey = (string) $request->input('line_key');
        $cart = CartService::remove($request, $lineKey);

        if ($request->expectsJson()) {
            $summary = CartService::summary($cart);
            return response()->json([
                'cart_count' => $summary['count'],
                'subtotal' => number_format($summary['subtotal'], 2, '.', ''),
            ]);
        }

        return redirect()->route('cart.index')->with('cart_success', 'Item removed from your cart.');
    }
}
