<!doctype html>
<html lang="pl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pytania i odpowiedzi</title>@vite('resources/css/app.css')
</head>

<body>
    <main class="admin-shell">
        <div class="admin-header">
            <div>
                <h1>Pytania i odpowiedzi</h1>
                <a class="admin-home" href="{{ route('settings.edit') }}">Wróć do ustawień</a>
            </div>
        </div>
        @if (session('status'))<p class="success" role="status">{{ session('status') }}</p>@endif

        @foreach ($groups as $group)
        <section class="faq-admin-group">
            <h2>{{ $group->name }}</h2>

            @foreach ($group->items as $item)
            <article class="faq-admin-item">
                <form method="post" action="{{ route('admin.faq.update', $item->id) }}">
                    @csrf @method('PUT')
                    <input type="hidden" name="faq_group_id" value="{{ $group->id }}">
                    <label>Pytanie<input name="question" value="{{ $item->question }}" maxlength="255" required></label>
                    <label>Odpowiedź<textarea name="answer" rows="5" maxlength="5000" required>{{ $item->answer }}</textarea></label>
                    <div class="faq-admin-actions">
                        <button type="submit">Zapisz</button>
                        @if (! $loop->first)<button type="submit" class="secondary" form="faq-up-{{ $item->id }}">W górę</button>@endif
                        @if (! $loop->last)<button type="submit" class="secondary" form="faq-down-{{ $item->id }}">W dół</button>@endif
                    </div>
                </form>
                @if (! $loop->first)<form id="faq-up-{{ $item->id }}" method="post" action="{{ route('admin.faq.move', [$item->id, 'up']) }}">@csrf @method('PATCH')</form>@endif
                @if (! $loop->last)<form id="faq-down-{{ $item->id }}" method="post" action="{{ route('admin.faq.move', [$item->id, 'down']) }}">@csrf @method('PATCH')</form>@endif
                <a class="faq-delete-link" href="{{ route('admin.faq.delete', $item->id) }}">Usuń</a>
            </article>
            @endforeach

            <form class="faq-admin-add" method="post" action="{{ route('admin.faq.store') }}">
                @csrf
                <input type="hidden" name="faq_group_id" value="{{ $group->id }}">
                <label>Pytanie<input name="question" value="{{ old('question') }}" maxlength="255" required></label>
                <label>Odpowiedź<textarea name="answer" rows="5" maxlength="5000" required>{{ old('answer') }}</textarea></label>
                <button type="submit">Dodaj pytanie</button>
            </form>
        </section>
        @endforeach
    </main>
</body>

</html>