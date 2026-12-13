@props(['showOnLoad' => false])

<div
    id="cfh-auth-modal"
    data-auth-modal
    data-auto-open="{{ $showOnLoad ? '1' : '0' }}"
    class="fixed inset-0 z-50 hidden items-center justify-center p-4"
    role="dialog"
    aria-modal="true"
    aria-labelledby="cfh-auth-modal-title"
>
    <div data-close-auth-modal class="absolute inset-0 bg-black/50 backdrop-blur-[2px]"></div>

    <div class="relative z-10 w-full max-w-md border border-border bg-canvas p-6 shadow-2xl sm:p-8">
        <button
            type="button"
            data-close-auth-modal
            aria-label="Close modal"
            class="absolute top-4 right-4 p-1 text-ink-muted transition hover:text-ink cursor-pointer"
        >
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
        </button>

        <div class="text-center">
            <span class="text-[11px] font-semibold tracking-[0.2em] text-accent-red uppercase">Creative Fashion Hub</span>
            <h2 id="cfh-auth-modal-title" class="mt-1.5 font-display text-2xl font-medium text-ink">Welcome</h2>
            <p class="mt-1 text-xs text-ink-muted">Sign in to sync your cart, wishlist, and orders, or browse as a guest.</p>
        </div>

        <div data-auth-error class="mt-4 hidden border border-accent-red bg-coupon-bg px-3 py-2 text-xs text-accent-red"></div>

        {{-- Primary 3 Options --}}
        <div data-auth-choices class="mt-6 space-y-3">
            <a
                href="{{ route('auth.google') }}"
                class="flex w-full items-center justify-center gap-2.5 border border-border bg-canvas px-4 py-2.5 text-xs font-semibold text-ink transition hover:border-ink hover:bg-surface"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17z"/>
                    <path fill="#34A853" d="M12 24c3.3 0 6.08-1.09 8.1-2.96l-3.88-3.05c-1.09.73-2.48 1.16-4.22 1.16-3.24 0-5.99-2.19-6.97-5.13H1.03v3.14C3.04 21.15 7.2 24 12 24z"/>
                    <path fill="#FBBC05" d="M5.03 14.02c-.25-.73-.39-1.52-.39-2.32s.14-1.59.39-2.32V6.24H1.03C.37 7.55 0 9.03 0 11.7s.37 4.15 1.03 5.46l4-3.14z"/>
                    <path fill="#EA4335" d="M12 4.63c1.8 0 3.41.62 4.68 1.84l3.51-3.51C18.07 1.13 15.3 0 12 0 7.2 0 3.04 2.85 1.03 6.86l4 3.14c.98-2.94 3.73-5.37 6.97-5.37z"/>
                </svg>
                <span>Continue with Google</span>
            </a>

            <button
                type="button"
                data-show-auth-form="login"
                class="w-full border border-ink bg-ink px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-transparent hover:text-ink cursor-pointer"
            >
                Sign Up / Login
            </button>

            <button
                type="button"
                data-continue-guest
                class="w-full border border-border bg-surface px-4 py-2.5 text-xs font-medium text-ink-muted transition hover:border-ink hover:text-ink cursor-pointer"
            >
                Continue as Guest
            </button>
        </div>

        {{-- Email Login / Sign Up Panel --}}
        <div data-auth-forms class="mt-5 hidden">
            <div class="mb-4 flex border-b border-border text-xs font-semibold">
                <button type="button" data-auth-tab="login" class="flex-1 border-b-2 border-accent-red py-2 text-accent-red cursor-pointer">Login</button>
                <button type="button" data-auth-tab="register" class="flex-1 border-b-2 border-transparent py-2 text-ink-muted hover:text-ink cursor-pointer">Sign Up</button>
            </div>

            {{-- Login Form --}}
            <form data-auth-form="login" action="{{ route('auth.login') }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-[11px] font-semibold text-ink uppercase">Email</label>
                    <input type="email" name="email" required class="mt-1 w-full border border-border px-3 py-2 text-xs text-ink focus:border-ink focus:outline-none">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-ink uppercase">Password</label>
                    <input type="password" name="password" required class="mt-1 w-full border border-border px-3 py-2 text-xs text-ink focus:border-ink focus:outline-none">
                </div>
                <button type="submit" class="w-full bg-ink py-2.5 text-xs font-semibold text-white transition hover:bg-accent-red cursor-pointer">
                    Login
                </button>
            </form>

            {{-- Register Form --}}
            <form data-auth-form="register" action="{{ route('auth.register') }}" method="POST" class="hidden space-y-3">
                @csrf
                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label class="block text-[11px] font-semibold text-ink uppercase">First Name *</label>
                        <input type="text" name="first_name" required class="mt-1 w-full border border-border px-3 py-2 text-xs text-ink focus:border-ink focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-ink uppercase">Last Name</label>
                        <input type="text" name="last_name" class="mt-1 w-full border border-border px-3 py-2 text-xs text-ink focus:border-ink focus:outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-ink uppercase">Email *</label>
                    <input type="email" name="email" required class="mt-1 w-full border border-border px-3 py-2 text-xs text-ink focus:border-ink focus:outline-none">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-ink uppercase">Mobile Number</label>
                    <input type="text" name="phone" class="mt-1 w-full border border-border px-3 py-2 text-xs text-ink focus:border-ink focus:outline-none">
                </div>
                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label class="block text-[11px] font-semibold text-ink uppercase">Password *</label>
                        <input type="password" name="password" required minlength="6" class="mt-1 w-full border border-border px-3 py-2 text-xs text-ink focus:border-ink focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-ink uppercase">Confirm *</label>
                        <input type="password" name="password_confirmation" required minlength="6" class="mt-1 w-full border border-border px-3 py-2 text-xs text-ink focus:border-ink focus:outline-none">
                    </div>
                </div>
                <button type="submit" class="w-full bg-ink py-2.5 text-xs font-semibold text-white transition hover:bg-accent-red cursor-pointer">
                    Create Account
                </button>
            </form>

            <button type="button" data-auth-back class="mt-3 w-full text-center text-[11px] text-ink-muted hover:text-ink cursor-pointer">
                ← Back to all sign-in options
            </button>
        </div>
    </div>
</div>
