<?php

namespace App\Http\Middleware;

use App\Support\StorefrontContent;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $requestedLang = $request->query('lang');

        if ($request->isMethod('GET') && in_array($requestedLang, ['en', 'ml'], true)) {
            $request->session()->put('cfh_lang', $requestedLang);

            // Redirect to the exact same path & remaining query params (without ?lang=)
            // so browser Back/Forward and refreshes never revert or mis-redirect.
            $query = $request->query();
            unset($query['lang']);
            $targetUrl = $request->url() . (count($query) > 0 ? '?' . http_build_query($query) : '');

            return redirect($targetUrl)->cookie('cfh_lang', $requestedLang, 60 * 24 * 365);
        }

        $lang = $request->session()->get('cfh_lang', $request->cookie('cfh_lang', 'en'));
        $lang = in_array($lang, ['en', 'ml'], true) ? $lang : 'en';

        app()->setLocale($lang);

        // Share localized storefront content and cart summary across all views
        $cart = $request->session()->get('cart', []);
        $cartCount = array_sum(array_column($cart, 'quantity'));
        $cartTotal = array_sum(array_map(fn ($item) => ($item['unit_price'] + ($item['customization_fee'] ?? 0)) * $item['quantity'], $cart));

        View::share('sharedContent', StorefrontContent::load($lang));
        View::share('cartCount', $cartCount);
        View::share('cartTotal', $cartTotal);

        return $next($request);
    }
}
