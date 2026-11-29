<!doctype html>
<html lang="pl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Usuń zdjęcie</title>@vite('resources/css/app.css')
</head>

<body>
    <main class="admin-shell narrow">
        <h1>Usunąć zdjęcie?</h1>
        <p class="timeline-confirm"><strong>{{ $photo->original_name }}</strong></p>
        <form method="post" action="{{ route('admin.photos.destroy', $photo->id) }}">
            @csrf
            @method('DELETE')
            <button type="submit">Usuń zdjęcie</button>
        </form>
        <a class="admin-home" href="{{ route('admin.photos.index') }}">Anuluj</a>
    </main>
</body>

</html>