<!DOCTYPE html>
<html lang="{{ $xeo->language ?? 'en' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,500&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <title>@yield('title', $xeo->title ?? 'Blackcube Demo Laravel')</title>

    @if ($xeo && $xeo->title)
        <meta name="title" content="{{ $xeo->title }}">
        <meta property="og:title" content="{{ $xeo->title }}">
    @endif

    @if ($xeo && $xeo->description)
        <meta name="description" content="{{ $xeo->description }}">
        <meta property="og:description" content="{{ $xeo->description }}">
    @endif

    @if ($xeo)
        @php
            $robots = [];
            if ($xeo->noIndex) $robots[] = 'noindex';
            if ($xeo->noFollow) $robots[] = 'nofollow';
        @endphp
        @if ($robots)
            <meta name="robots" content="{{ implode(',', $robots) }}">
        @endif

        @if ($xeo->og)
            <meta property="og:type" content="{{ $xeo->og->type }}">
        @endif

        @if ($xeo->twitter)
            <meta name="twitter:card" content="{{ $xeo->twitter->type }}">
        @endif

        @if (!empty($ogUrl))
            <meta property="og:url" content="{{ $ogUrl }}">
        @endif

        @if ($xeo->canonicalLink)
            <link rel="canonical" href="{{ $xeo->canonicalLink->getHref() }}">
        @endif

        @foreach ($xeo->alternates as $alternate)
            <link rel="alternate" hreflang="{{ $alternate['language'] }}" href="{{ $alternate['link']->getHref() }}">
        @endforeach
    @endif

    @if (!empty($mdAlternateUrl))
        <link rel="alternate" type="text/markdown" href="{{ $mdAlternateUrl }}">
    @endif

    <link rel="stylesheet" href="/css/app.css">

    @foreach ($jsonLds ?? [] as $jsonLd)
        <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endforeach
</head>
<body class="bg-white dark:bg-secondary-900 text-secondary-800 dark:text-secondary-200 font-sans antialiased">
    @yield('body')
</body>
</html>
