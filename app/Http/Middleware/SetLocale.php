<?php

namespace App\Http\Middleware;

use App\Models\Category;
use App\Support\CartService;
use App\Support\StorefrontContent;
use App\Support\WishlistService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $requestedLang = $request->query('lang');

        if ($request->isMethod('GET') && in_array($requestedLang, ['en', 'ml'], true)) {
            $request->session()->put('cfh_lang', $requestedLang);

            $query = $request->query();
            unset($query['lang']);
            $targetUrl = $request->url() . (count($query) > 0 ? '?' . http_build_query($query) : '');

            return redirect($targetUrl)->cookie('cfh_lang', $requestedLang, 60 * 24 * 365);
        }

        $lang = $request->session()->get('cfh_lang', $request->cookie('cfh_lang', 'en'));
        $lang = in_array($lang, ['en', 'ml'], true) ? $lang : 'en';

        app()->setLocale($lang);

        // Skip heavy view-sharing queries on JSON/AJAX API requests
        if (!$request->expectsJson() && !$request->boolean('partial')) {
            $cart = CartService::getCart($request);
            $cartSummary = CartService::summary($cart);
            $wishlistIds = WishlistService::getProductIds($request);

            $sidebarCategories = Schema::hasTable('categories')
                ? Category::sidebarTree()
                : collect();

            $showEntryModal = !Auth::check()
                && !$request->session()->get('cfh_entry_dismissed', false)
                && !$request->session()->get('cfh_guest_mode', false);

            View::share('sharedContent', StorefrontContent::load($lang));
            View::share('sidebarCategories', $sidebarCategories);
            View::share('cartCount', $cartSummary['count']);
            View::share('cartTotal', $cartSummary['subtotal']);
            View::share('wishlistIds', $wishlistIds);
            View::share('wishlistCount', count($wishlistIds));
            View::share('showEntryModal', $showEntryModal);
        }

        $response = $next($request);

        if ($request->is('account*', 'cart*', 'checkout*', 'wishlist*', 'auth*')) {
            $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, private');
        }

        return $response;
    }
}
