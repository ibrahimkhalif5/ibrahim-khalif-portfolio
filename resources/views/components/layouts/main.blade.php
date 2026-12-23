<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @php
        $seo = config('portfolio.seo');
        $pageTitle = $seo['title'] ?? config('portfolio.personal.name');
        $pageDescription = $seo['description'] ?? '';
        $canonicalUrl = rtrim($seo['canonical'] ?? url('/'), '/');
        $ogImage = asset($seo['og_image'] ?? '');
    @endphp

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">

    <link rel="canonical" href="{{ $canonicalUrl }}">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:site_name" content="{{ $seo['site_name'] ?? '' }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:image:alt" content="Ibrahim Khalif, Full-Stack Software Developer and AI Application Developer">

    {{-- Twitter / X --}}
    <meta name="twitter:card" content="summary_large_image">
    @if(!empty($seo['twitter_handle']))
        <meta name="twitter:site" content="{{ $seo['twitter_handle'] }}">
    @endif
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    <meta name="twitter:image" content="{{ $ogImage }}">
    <meta name="twitter:image:alt" content="Ibrahim Khalif, Full-Stack Software Developer and AI Application Developer">

    {{-- Favicon --}}
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link href="https://fonts.bunny.net/css?family=schibsted-grotesk:400,500,600,700,800" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a href="#main" class="skip-link">Skip to content</a>

    <header class="site-header">
        <div class="wrap">
            <a href="#top" class="site-name">{{ config('portfolio.personal.name') }}</a>
            <button type="button" class="menu-button" id="menu-button" aria-expanded="false" aria-controls="site-nav">Menu</button>
            <nav id="site-nav" class="site-nav" aria-label="Main">
                @foreach(config('portfolio.nav') as $item)
                    <a href="#{{ $item['id'] }}" class="nav-link">{{ $item['label'] }}</a>
                @endforeach
            </nav>
        </div>
    </header>

    <main id="main">
        {{ $slot }}
    </main>

    <footer class="site-footer">
        <div class="wrap">Designed and built by {{ config('portfolio.personal.name') }}</div>
    </footer>
</body>
</html>
