<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Support\CartService;
use App\Support\StorefrontContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $cartMap = CartService::getCart($request);
        $cart = array_values($cartMap);
        if (empty($cart)) {
            return redirect()->route('cart.index');
        }

        $content = StorefrontContent::load();
        $summary = CartService::summary($cartMap);
        $subtotal = $summary['subtotal'];
        $shippingFee = $subtotal >= 130 ? 0.00 : 20.00;

        $user = Auth::user();
        $defaultAddress = $user?->addresses()->where('is_default', true)->first() ?? $user?->addresses()->first();

        return view('checkout.index', [
            'content' => $content,
            'cart' => $cart,
            'subtotal' => $subtotal,
            'shippingFee' => $shippingFee,
            'total' => $subtotal + $shippingFee,
            'user' => $user,
            'defaultAddress' => $defaultAddress,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $cartMap = CartService::getCart($request);
        $cart = array_values($cartMap);
        if (empty($cart)) {
            return redirect()->route('cart.index');
        }

        // Verify stock availability before placing order
        foreach ($cart as $item) {
            $product = Product::find($item['product_id']);
            if (!$product || !$product->in_stock || $product->stock < $item['quantity']) {
                return redirect()->route('cart.index')->with(
                    'cart_error',
                    ($item['name'] ?? 'Product') . ' does not have enough stock available.'
                );
            }
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_email' => ['required', 'email', 'max:180'],
            'customer_phone' => ['required', 'string', 'max:32'],
            'shipping_address' => ['required', 'string', 'max:400'],
            'city' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:20'],
            'payment_method' => ['required', 'string', 'in:cod,card,upi'],
        ]);

        $summary = CartService::summary($cartMap);
        $subtotal = $summary['subtotal'];
        $shippingFee = $subtotal >= 130 ? 0.00 : 20.00;
        $total = $subtotal + $shippingFee;

        $order = DB::transaction(function () use ($validated, $cart, $subtotal, $shippingFee, $total) {
            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => 'CFH-' . strtoupper(Str::random(8)),
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'customer_phone' => $validated['customer_phone'],
                'shipping_address' => $validated['shipping_address'],
                'city' => $validated['city'],
                'postal_code' => $validated['postal_code'],
                'payment_method' => $validated['payment_method'],
                'locale' => app()->getLocale(),
                'subtotal' => $subtotal,
                'shipping_fee' => $shippingFee,
                'total' => $total,
                'status' => 'confirmed',
            ]);

            foreach ($cart as $item) {
                $fee = (float) ($item['customization_fee'] ?? 0);
                $lineTotal = ($item['unit_price'] + $fee) * $item['quantity'];

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'product_name' => $item['name'],
                    'product_image' => $item['image'],
                    'size' => $item['size'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'customization_fee' => $fee,
                    'line_total' => $lineTotal,
                    'is_customized' => (bool) ($item['is_customized'] ?? false),
                    'customization_details' => $item['customization'] ?? null,
                ]);

                $product = Product::find($item['product_id']);
                if ($product) {
                    $newStock = max(0, (int) $product->stock - (int) $item['quantity']);
                    $product->update([
                        'stock' => $newStock,
                        'in_stock' => $newStock > 0,
                    ]);
                }
            }

            return $order;
        });

        CartService::clear($request);

        return redirect()->route('checkout.confirmation', $order->order_number);
    }

    public function confirmation(string $orderNumber): View
    {
        $content = StorefrontContent::load();
        $order = Order::with('items')->where('order_number', $orderNumber)->firstOrFail();

        return view('checkout.confirmation', [
            'content' => $content,
            'order' => $order,
        ]);
    }
}
