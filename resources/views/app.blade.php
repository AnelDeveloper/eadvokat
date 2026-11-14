<!DOCTYPE html>
<html lang="bs">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#F3F6F7">

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/brand/favicon-32.png" type="image/png" sizes="32x32">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        @php($public = in_array($page['component'], ['Landing', 'auth/Register', 'auth/Login'], true))
        @unless ($public)
            {{-- The signed-in app, the demo and error flows stay out of search results. --}}
            <meta name="robots" content="noindex, nofollow">
        @endunless

        @vite(['resources/css/app.css', 'resources/js/app.ts', "resources/js/pages/{$page['component']}.vue"])
        <x-inertia::head>
            <title>{{ config('app.name', 'Ročište') }}</title>
            @if ($page['component'] === 'Landing')
                {{-- Fallback when the SSR server is unavailable. --}}
                <meta name="description" content="{{ __('seo.description') }}">
                <link rel="canonical" href="{{ config('rokovnik.site_url') }}/">
            @endif
        </x-inertia::head>

        @isset($jsonLd)
            <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
        @endisset
    </head>
    <body>
        <x-inertia::app />
    </body>
</html>
