@props(['content'])

@component('layouts.app', [
    'site' => $content['SITE'],
    'title' => $content['SITE']['name'] . ' — ' . $content['SITE']['tagline'],
])
    <x-navbar :site="$content['SITE']" :nav="$content['NAV']" :sidebar="$content['SIDEBAR_CATEGORIES']" :ui="$content['UI'] ?? []" />

    <main>
        {{ $slot }}
    </main>

    <x-footer :site="$content['SITE']" :footer="$content['FOOTER']" />
@endcomponent
