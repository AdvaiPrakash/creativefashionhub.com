<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\StorefrontContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LandingPageController extends Controller
{
    /**
     * Render the storefront landing page with database products and localized content.
     */
    public function index(): View
    {
        $content = StorefrontContent::load();

        $bestSellers = Product::where('is_best_seller', true)
            ->orderBy('id')
            ->get()
            ->map(fn (Product $p) => $p->toCardArray())
            ->all();

        $featuredProducts = Product::where('is_featured', true)
            ->orderBy('id')
            ->get()
            ->map(fn (Product $p) => $p->toCardArray())
            ->all();

        if (!empty($bestSellers)) {
            $content['BEST_SELLERS']['items'] = $bestSellers;
        }
        if (!empty($featuredProducts)) {
            $content['FEATURED_PRODUCTS']['items'] = $featuredProducts;
        }

        return view('landing.index', [
            'content' => $content,
        ]);
    }

    /**
     * Handle footer newsletter subscription.
     */
    public function subscribeNewsletter(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        return back()->with('newsletter_success', "Thank you! Your $10 welcome voucher has been sent to {$validated['email']}.");
    }
}
