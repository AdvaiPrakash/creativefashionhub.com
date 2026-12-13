@props([
    'src',
    'alt' => '',
    'class' => '',
    'sizes' => '(max-width: 640px) 480px, 900px',
    'eager' => false,
    'width' => null,
    'height' => null,
])

@php
    static $mediaCache = [];
    $srcStr = (string) $src;

    if (!isset($mediaCache[$srcStr])) {
        $webp = null;
        $smWebp = null;
        if (str_starts_with($srcStr, '/images/') && preg_match('/\.(jpe?g|png)$/i', $srcStr)) {
            $webpCandidate = preg_replace('/\.(jpe?g|png)$/i', '.webp', $srcStr);
            $smCandidate = preg_replace('/\.(jpe?g|png)$/i', '-sm.webp', $srcStr);
            if (is_file(public_path(ltrim($webpCandidate, '/')))) {
                $webp = $webpCandidate;
            }
            if (is_file(public_path(ltrim($smCandidate, '/')))) {
                $smWebp = $smCandidate;
            }
        }
        $mediaCache[$srcStr] = [$webp, $smWebp];
    }

    [$webpUrl, $smWebpUrl] = $mediaCache[$srcStr];
    $srcset = $webpUrl ? ($smWebpUrl ? "{$smWebpUrl} 480w, {$webpUrl} 900w" : $webpUrl) : null;
@endphp

@if ($srcset)
    <picture class="contents">
        <source type="image/webp" srcset="{{ $srcset }}" @if ($smWebpUrl) sizes="{{ $sizes }}" @endif>
        <img
            src="{{ $srcStr }}"
            alt="{{ $alt }}"
            @if ($width) width="{{ $width }}" @endif
            @if ($height) height="{{ $height }}" @endif
            loading="{{ $eager ? 'eager' : 'lazy' }}"
            decoding="async"
            @if ($eager) fetchpriority="high" @endif
            {{ $attributes->merge(['class' => $class]) }}
        >
    </picture>
@else
    <img
        src="{{ $srcStr }}"
        alt="{{ $alt }}"
        @if ($width) width="{{ $width }}" @endif
        @if ($height) height="{{ $height }}" @endif
        loading="{{ $eager ? 'eager' : 'lazy' }}"
        decoding="async"
        @if ($eager) fetchpriority="high" @endif
        {{ $attributes->merge(['class' => $class]) }}
    >
@endif
