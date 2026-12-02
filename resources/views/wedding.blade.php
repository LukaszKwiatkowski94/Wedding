<!doctype html>
<html lang="pl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, follow">
    <meta name="theme-color" content="#183b34">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="32x32">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}" sizes="180x180">
    @php
    $pageTitle = $settings->first_name . ' i ' . $settings->second_name;
    $ceremonyDate = $settings->ceremony_at->setTimezone(config('wedding.timezone'))->locale('pl')->translatedFormat('j F Y');
    $pageDescription = 'Dołącz do nas na ślub ' . $settings->first_name . ' i ' . $settings->second_name . '. Ceremonia odbędzie się ' . $ceremonyDate . '.';
    $canonicalUrl = url('/');
    $socialImage = asset('main_photo_web.png');
    @endphp
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">

    <meta property="og:type" content="website">
    <meta property="og:locale" content="pl_PL">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:image" content="{{ $socialImage }}">
    <meta property="og:image:secure_url" content="{{ $socialImage }}">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1536">
    <meta property="og:image:height" content="1024">
    <meta property="og:image:alt" content="{{ $pageTitle }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ $canonicalUrl }}">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    <meta name="twitter:image" content="{{ $socialImage }}">
    <meta name="twitter:image:alt" content="{{ $pageTitle }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    @include('partials.wedding.nav')
    @include('partials.wedding.header')
    <main>
        @include('partials.wedding.details')
        @include('partials.wedding.schedule')
        @include('partials.wedding.photos')
        @include('partials.wedding.songs')
        @include('partials.wedding.games')
        @include('partials.wedding.menu')
        @include('partials.wedding.timeline')
        @include('partials.wedding.faq')
    </main>
    @include('partials.wedding.footer')
</body>

</html>