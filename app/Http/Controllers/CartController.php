<?php

namespace App\Http\Controllers;

use App\Models\Product;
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
        $cart = array_values($request->session()->get('cart', []));
        $subtotal = array_sum(array_map(fn ($item) => ($item['unit_price'] + ($item['customization_fee'] ?? 0)) * $item['quantity'], $cart));

        return view('cart.index', [
            'content' => $content,
            'cart' => $cart,
            'subtotal' => $subtotal,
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

        // Unique key includes customization payload so different measurements never merge
        $lineKey = md5($product->id . '|' . $size . '|' . ($isCustomized ? json_encode($customization) : 'standard'));

        $cart = $request->session()->get('cart', []);

        if (isset($cart[$lineKey])) {
            $cart[$lineKey]['quantity'] += $qty;
        } else {
            $cart[$lineKey] = [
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
            ];
        }

        $request->session()->put('cart', $cart);

        if (($validated['action'] ?? 'cart') === 'buy_now') {
            return redirect()->route('checkout.index');
        }

        if ($request->expectsJson()) {
            $count = array_sum(array_column($cart, 'quantity'));
            $total = array_sum(array_map(fn ($i) => ($i['unit_price'] + ($i['customization_fee'] ?? 0)) * $i['quantity'], $cart));

            return response()->json([
                'cart_count' => $count,
                'cart_total' => number_format($total, 2, '.', ''),
            ]);
        }

        return redirect()->route('cart.index')->with('cart_success', app()->getLocale() === 'ml'
            ? 'ഉൽപ്പന്നം കാർട്ടിലേക്ക് ചേർത്തു!'
            : 'Item added to your cart.');
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'line_key' => ['required', 'string'],
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        $cart = $request->session()->get('cart', []);
        if (isset($cart[$validated['line_key']])) {
            $cart[$validated['line_key']]['quantity'] = (int) $validated['quantity'];
            $request->session()->put('cart', $cart);
        }

        return redirect()->route('cart.index');
    }

    public function remove(Request $request): RedirectResponse
    {
        $lineKey = (string) $request->input('line_key');
        $cart = $request->session()->get('cart', []);
        unset($cart[$lineKey]);
        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index');
    }
}
