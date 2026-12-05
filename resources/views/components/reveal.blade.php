@props(['delay' => 0])

<div {{ $attributes->merge(['data-reveal' => '', 'data-reveal-delay' => $delay]) }}>
    {{ $slot }}
</div>
