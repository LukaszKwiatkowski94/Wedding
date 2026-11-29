<!doctype html>
<html lang="pl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Usuń punkt harmonogramu</title>@vite('resources/css/app.css')
</head>

<body>
    <main class="admin-shell narrow">
        <h1>Usunąć punkt?</h1>
        @php($local = $event->starts_at->setTimezone(config('wedding.timezone')))
        <p class="timeline-confirm"><strong>{{ $event->title }}</strong><br>{{ $local->locale('pl')->translatedFormat('j F Y, H:i') }}</p>
        <form method="post" action="{{ route('admin.schedule.destroy', $event->id) }}">
            @csrf
            @method('DELETE')
            <button type="submit">Usuń punkt</button>
        </form>
        <a class="admin-home" href="{{ route('admin.schedule.index') }}">Anuluj</a>
    </main>
</body>

</html>