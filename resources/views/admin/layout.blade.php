<!doctype html>
<html lang="pl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Panel wesela') - {{ $settings->first_name ?? '' }} i {{ $settings->second_name ?? '' }}</title>@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="cms-body">
    @php($settings ??= \App\Models\WeddingSettings::find(\App\Models\WeddingSettings::ID))
    <div class="cms-shell">
        @include('admin.partials.sidebar')
        <div class="cms-main">
            @include('admin.partials.topbar')
            <main class="cms-content">
                @include('admin.partials.status')
                @yield('content')
            </main>
        </div>
    </div>
</body>

</html>