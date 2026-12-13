<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use App\Support\CartService;
use App\Support\WishlistService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
            'guest_wishlist' => ['nullable', 'array'],
            'guest_wishlist.*' => ['integer'],
        ]);

        if (!Auth::attempt(['email' => $validated['email'], 'password' => $validated['password']], (bool) ($validated['remember'] ?? true))) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Invalid email or password.',
                    'errors' => ['email' => ['Invalid email or password.']],
                ], 422);
            }

            return back()->withErrors(['email' => 'Invalid email or password.'])->withInput();
        }

        $request->session()->regenerate();
        /** @var User $user */
        $user = Auth::user();

        $this->afterLogin($request, $user, $validated['guest_wishlist'] ?? []);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Welcome back, ' . $user->firstName() . '!',
                'redirect' => $request->input('redirect') ?: url()->previous(),
            ]);
        }

        return redirect()->intended(route('landing.index'))->with('auth_success', 'Welcome back, ' . $user->firstName() . '!');
    }

    public function register(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['nullable', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:180', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:32'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'guest_wishlist' => ['nullable', 'array'],
            'guest_wishlist.*' => ['integer'],
        ]);

        $fullName = trim($validated['first_name'] . ' ' . ($validated['last_name'] ?? ''));

        $user = User::create([
            'name' => $fullName,
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'] ?? null,
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => $validated['password'],
        ]);

        Auth::login($user, true);
        $request->session()->regenerate();

        $this->afterLogin($request, $user, $validated['guest_wishlist'] ?? []);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Account created! Welcome, ' . $user->firstName() . '.',
                'redirect' => $request->input('redirect') ?: url()->previous(),
            ]);
        }

        return redirect()->intended(route('landing.index'))->with('auth_success', 'Account created! Welcome, ' . $user->firstName() . '.');
    }

    public function continueAsGuest(Request $request): JsonResponse|RedirectResponse
    {
        $request->session()->put('cfh_guest_mode', true);
        $request->session()->put('cfh_entry_dismissed', true);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back();
    }

    public function dismissModal(Request $request): JsonResponse
    {
        $request->session()->put('cfh_entry_dismissed', true);
        return response()->json(['ok' => true]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $request->session()->put('cfh_entry_dismissed', true);

        return redirect()->route('landing.index')->with('auth_success', 'You have been signed out.');
    }

    public function redirectToGoogle(Request $request): RedirectResponse
    {
        $clientId = config('services.google.client_id');
        $clientSecret = config('services.google.client_secret');

        if (empty($clientId) || empty($clientSecret)) {
            return redirect()->route('landing.index')->with(
                'auth_error',
                'Google Sign-In is not configured yet. Please set GOOGLE_CLIENT_ID and GOOGLE_CLIENT_SECRET in .env.'
            );
        }

        $state = Str::random(40);
        $request->session()->put('google_oauth_state', $state);
        $request->session()->put('google_oauth_intended', url()->previous());

        $redirectUri = $this->googleRedirectUri();

        $query = http_build_query([
            'client_id' => $clientId,
            'redirect_uri' => $redirectUri,
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'access_type' => 'online',
            'prompt' => 'select_account',
        ]);

        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?' . $query);
    }

    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        if ($request->filled('error')) {
            return redirect()->route('landing.index')->with('auth_error', 'Google sign-in was cancelled or denied.');
        }

        $expectedState = (string) $request->session()->pull('google_oauth_state', '');
        $actualState = (string) $request->query('state', '');

        if ($expectedState === '' || !hash_equals($expectedState, $actualState)) {
            return redirect()->route('landing.index')->with('auth_error', 'Invalid Google OAuth state. Please try again.');
        }

        $code = (string) $request->query('code', '');
        if ($code === '') {
            return redirect()->route('landing.index')->with('auth_error', 'Missing authorization code from Google.');
        }

        $tokenResponse = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'code' => $code,
            'client_id' => config('services.google.client_id'),
            'client_secret' => config('services.google.client_secret'),
            'redirect_uri' => $this->googleRedirectUri(),
            'grant_type' => 'authorization_code',
        ]);

        if (!$tokenResponse->successful()) {
            return redirect()->route('landing.index')->with('auth_error', 'Failed to exchange Google authorization code.');
        }

        $accessToken = $tokenResponse->json('access_token');
        if (!$accessToken) {
            return redirect()->route('landing.index')->with('auth_error', 'Google did not return an access token.');
        }

        $profileResponse = Http::withToken($accessToken)->get('https://www.googleapis.com/oauth2/v2/userinfo');
        if (!$profileResponse->successful()) {
            return redirect()->route('landing.index')->with('auth_error', 'Unable to fetch your Google profile.');
        }

        $profile = $profileResponse->json();
        $googleId = (string) ($profile['id'] ?? '');
        $email = (string) ($profile['email'] ?? '');

        if ($googleId === '' || $email === '') {
            return redirect()->route('landing.index')->with('auth_error', 'Google account did not provide an email address.');
        }

        $firstName = (string) ($profile['given_name'] ?? '');
        $lastName = (string) ($profile['family_name'] ?? '');
        $fullName = trim((string) ($profile['name'] ?? ($firstName . ' ' . $lastName)));
        $picture = $profile['picture'] ?? null;

        $user = User::where('google_id', $googleId)->orWhere('email', $email)->first();

        if ($user) {
            $user->forceFill([
                'google_id' => $googleId,
                'first_name' => $user->first_name ?: ($firstName ?: $user->firstName()),
                'last_name' => $user->last_name ?: ($lastName ?: null),
                'name' => $user->name ?: $fullName,
                'avatar' => $user->avatar ?: $picture,
                'email_verified_at' => $user->email_verified_at ?: now(),
            ])->save();
        } else {
            $user = User::create([
                'name' => $fullName ?: $email,
                'first_name' => $firstName ?: ($fullName ?: 'User'),
                'last_name' => $lastName ?: null,
                'email' => $email,
                'avatar' => $picture,
                'google_id' => $googleId,
                'email_verified_at' => now(),
            ]);
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        $this->afterLogin($request, $user);

        $intended = (string) $request->session()->pull('google_oauth_intended', route('landing.index'));

        return redirect()->to($intended)->with('auth_success', 'Signed in with Google as ' . $user->firstName() . '!');
    }

    private function afterLogin(Request $request, User $user, array $guestWishlist = []): void
    {
        $request->session()->put('cfh_entry_dismissed', true);
        $request->session()->forget('cfh_guest_mode');

        CartService::mergeGuestCartToUser($request, $user);
        WishlistService::mergeGuestWishlistToUser($request, $user, $guestWishlist);

        Order::whereNull('user_id')
            ->where('customer_email', $user->email)
            ->update(['user_id' => $user->id]);
    }

    private function googleRedirectUri(): string
    {
        $configured = (string) config('services.google.redirect', '/auth/google/callback');
        if (str_starts_with($configured, 'http://') || str_starts_with($configured, 'https://')) {
            return $configured;
        }

        return url($configured);
    }
}
