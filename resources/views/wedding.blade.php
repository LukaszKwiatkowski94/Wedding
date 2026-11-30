<!doctype html>
<html lang="pl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, follow">
    <title>{{ $settings->first_name }} i {{ $settings->second_name }}</title>@vite(['resources/css/app.css', 'resources/js/app.js'])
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