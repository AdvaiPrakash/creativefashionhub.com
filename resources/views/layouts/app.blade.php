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
    @stack('head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="overflow-x-clip text-ink antialiased selection:bg-ink selection:text-white">
    <div class="relative z-10">
        {{ $slot }}
    </div>
</body>
</html>
