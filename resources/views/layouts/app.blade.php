<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        @php
            $meta = $meta ?? [];
            $globals = $globals ?? [];
            $seoTitle = $meta['title'] ?? ($globals['seo_title'] ?? config('app.name', 'PEN-Plus Nepal'));
            $seoDescription = $meta['description'] ?? ($globals['seo_description'] ?? 'Strengthening care for severe chronic NCDs across Nepal.');
            $seoImage = $meta['image'] ?? ($globals['seo_image'] ?? null);
            $seoUrl = $meta['url'] ?? url()->current();
        @endphp

        <title>{{ $seoTitle }}</title>
        <meta name="description" content="{{ $seoDescription }}">
        <link rel="canonical" href="{{ $seoUrl }}">

        <meta property="og:title" content="{{ $seoTitle }}">
        <meta property="og:description" content="{{ $seoDescription }}">
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ $seoUrl }}">
        @if ($seoImage)
            <meta property="og:image" content="{{ $seoImage }}">
        @endif
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $seoTitle }}">
        <meta name="twitter:description" content="{{ $seoDescription }}">
        @if ($seoImage)
            <meta name="twitter:image" content="{{ $seoImage }}">
        @endif

        @if (!empty($globals['favicon']))
            <link rel="icon" href="{{ $globals['favicon'] }}">
        @endif

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link
            href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,600;9..144,700&family=Manrope:wght@300;400;500;600;700&display=swap"
            rel="stylesheet"
        >

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('head')
    </head>
    <body class="min-h-screen bg-white text-ink-900">
        <div class="bg-noise">
            <x-nav :globals="$globals" />

            <main class="relative">
                @yield('content')
            </main>

            <x-footer :globals="$globals" />
        </div>
    </body>
</html>
