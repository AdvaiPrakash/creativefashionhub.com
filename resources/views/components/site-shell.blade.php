@props(['content'])

@component('layouts.app', [
    'site' => $content['SITE'],
    'title' => $content['SITE']['name'] . ' — ' . $content['SITE']['tagline'],
])
    <x-navbar :site="$content['SITE']" :nav="$content['NAV']" :sidebar="$content['SIDEBAR_CATEGORIES']" :ui="$content['UI'] ?? []" />

    @if (session('auth_success'))
        <div data-flash-banner class="mx-auto mt-3 max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="border border-accent-green bg-surface px-4 py-2.5 text-xs font-medium text-accent-green">
                {{ session('auth_success') }}
            </div>
        </div>
    @endif
    @if (session('auth_error'))
        <div data-flash-banner class="mx-auto mt-3 max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="border border-accent-red bg-coupon-bg px-4 py-2.5 text-xs font-medium text-accent-red">
                {{ session('auth_error') }}
            </div>
        </div>
    @endif

    <main>
        {{ $slot }}
    </main>

    <x-footer :site="$content['SITE']" :footer="$content['FOOTER']" />

    <x-auth-modal :show-on-load="$showEntryModal ?? false" />

    <div
        id="cfh-toast"
        role="status"
        aria-live="polite"
        class="pointer-events-none fixed right-4 bottom-20 z-50 hidden max-w-xs border border-border bg-ink px-4 py-2.5 text-xs font-medium text-white shadow-lg lg:bottom-6"
    ></div>
@endcomponent
