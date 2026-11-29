<!doctype html>
<html lang="pl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Usuń pytanie</title>@vite('resources/css/app.css')
</head>

<body>
    <main class="admin-shell narrow">
        <h1>Usunąć pytanie?</h1>
        <p class="timeline-confirm"><strong>{{ $item->question }}</strong><br>{{ $item->group->name }}</p>
        <form method="post" action="{{ route('admin.faq.destroy', $item->id) }}">
            @csrf
            @method('DELETE')
            <button type="submit">Usuń pytanie</button>
        </form>
        <a class="admin-home" href="{{ route('admin.faq.index') }}">Anuluj</a>
    </main>
</body>

</html>