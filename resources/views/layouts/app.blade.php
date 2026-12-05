<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $site['tagline'] ?? 'Creative Fashion Hub — Contemporary Streetwear & Apparel' }}">
    <title>{{ $title ?? ($site['name'] ?? 'Creative Fashion Hub') }}</title>
    <link rel="icon" type="image/png" href="{{ $site['icon_logo'] ?? '/images/brand/icon-logo.png' }}">
    <link rel="apple-touch-icon" href="{{ $site['icon_logo'] ?? '/images/brand/icon-logo.png' }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anek+Malayalam:wght@400..700&family=Jost:ital,wght@0,300..700;1,300..700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="overflow-x-hidden text-ink antialiased selection:bg-ink selection:text-white">
    <div id="vanta-topology-bg" aria-hidden="true" class="pointer-events-none fixed inset-0 z-0 opacity-[0.04]"></div>
    <div class="relative z-10">
        {{ $slot }}
    </div>

    <script src="https://cdn.jsdelivr.net/npm/p5@1.4.0/lib/p5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/vanta@latest/dist/vanta.topology.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            if (typeof VANTA !== 'undefined' && VANTA.TOPOLOGY) {
                VANTA.TOPOLOGY({
                    el: '#vanta-topology-bg',
                    mouseControls: true,
                    touchControls: true,
                    gyroControls: false,
                    minHeight: 200.00,
                    minWidth: 200.00,
                    scale: 1.00,
                    scaleMobile: 1.00,
                    backgroundColor: 0xffffff,
                    color: 0xf97316
                });
            }
        });
    </script>
</body>
</html>
