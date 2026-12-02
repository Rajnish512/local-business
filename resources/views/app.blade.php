@php
    $business = app(\App\Support\Business::class);
    $seo = $page['props']['seo'] ?? null;
    $isPublic = is_array($seo);
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @class(['dark' => ($appearance ?? 'system') == 'dark'])>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        {{-- Inline script to detect system dark mode preference and apply it immediately --}}
        <script>
            (function() {
                const appearance = '{{ $appearance ?? "system" }}';

                if (appearance === 'system') {
                    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

                    if (prefersDark) {
                        document.documentElement.classList.add('dark');
                    }
                }
            })();
        </script>

        {{-- Inline style to set the HTML background color based on our theme in app.css --}}
        <style>
            html {
                background-color: oklch(1 0 0);
            }

            html.dark {
                background-color: oklch(0.145 0 0);
            }

            {{-- Brand colours from config/business.php or Admin -> Business settings --}}
            :root {
                @foreach ($business->cssVariables() as $var => $value)
                {{ $var }}: {{ $value }};
                @endforeach
            }
        </style>

        @php($iconVersion = app(\App\Support\Favicon::class)->version())
        <link rel="icon" href="/favicon.ico?v={{ $iconVersion }}" sizes="32x32">
        <link rel="icon" href="/favicon.svg?v={{ $iconVersion }}" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png?v={{ $iconVersion }}">
        <meta name="theme-color" content="{{ $business->cssVariables()['--brand'] }}">

        @if ($isPublic)
            {{-- Server-rendered SEO tags for crawlers; the React <Seo> component keeps them in sync on navigation. --}}
            <meta name="description" content="{{ $seo['description'] }}" data-inertia="description">
            <link rel="canonical" href="{{ $seo['canonical'] }}" data-inertia="canonical">
            <meta property="og:site_name" content="{{ $business->get('name') }}" data-inertia="og:site_name">
            <meta property="og:type" content="{{ $seo['type'] }}" data-inertia="og:type">
            <meta property="og:title" content="{{ $seo['title'] }}" data-inertia="og:title">
            <meta property="og:description" content="{{ $seo['description'] }}" data-inertia="og:description">
            <meta property="og:url" content="{{ $seo['canonical'] }}" data-inertia="og:url">
            @if ($seo['image'])
                <meta property="og:image" content="{{ $seo['image'] }}" data-inertia="og:image">
            @endif
            <meta name="twitter:card" content="{{ $seo['image'] ? 'summary_large_image' : 'summary' }}" data-inertia="twitter:card">
            <script type="application/ld+json">{!! json_encode($business->jsonLd(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
        @else
            <meta name="robots" content="noindex">
        @endif

        @viteReactRefresh
        @vite(['resources/css/app.css', 'resources/js/app.tsx', "resources/js/pages/{$page['component']}.tsx"])
        <x-inertia::head>
            <title>{{ $isPublic ? $seo['title'] : $business->get('name') }}</title>
        </x-inertia::head>
    </head>
    <body class="font-sans antialiased">
        <x-inertia::app />
    </body>
</html>
