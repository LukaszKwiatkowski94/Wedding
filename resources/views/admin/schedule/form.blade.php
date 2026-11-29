<!doctype html>
<html lang="pl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $event ? 'Edytuj punkt' : 'Nowy punkt' }}</title>@vite('resources/css/app.css')
</head>

<body>
    <main class="admin-shell">
        <h1>{{ $event ? 'Edytuj punkt' : 'Nowy punkt' }}</h1>
        <a class="admin-home" href="{{ route('admin.schedule.index') }}">Wróć do harmonogramu</a>
        @if ($errors->any())<div class="error-summary" role="alert">Sprawdź zaznaczone pola i spróbuj ponownie.</div>@endif
        @php
        $localValue = $event?->starts_at?->setTimezone(config('wedding.timezone'))->format('Y-m-d\TH:i');
        @endphp
        <form method="post" action="{{ $event ? route('admin.schedule.update', $event->id) : route('admin.schedule.store') }}">
            @csrf
            @if ($event) @method('PUT') @endif
            <label for="schedule-starts-at">Data i godzina<input id="schedule-starts-at" name="starts_at" type="datetime-local" value="{{ old('starts_at', $localValue) }}" required>@error('starts_at')<span class="field-error">{{ $message }}</span>@enderror</label>
            <label for="schedule-title">Nazwa punktu<input id="schedule-title" name="title" value="{{ old('title', $event?->title) }}" maxlength="255" required>@error('title')<span class="field-error">{{ $message }}</span>@enderror</label>
            <label for="schedule-location">Miejsce <span>(opcjonalnie)</span><input id="schedule-location" name="location" value="{{ old('location', $event?->location) }}" maxlength="255">@error('location')<span class="field-error">{{ $message }}</span>@enderror</label>
            <label for="schedule-description">Opis <span>(opcjonalnie)</span><textarea id="schedule-description" name="description" rows="5" maxlength="2000">{{ old('description', $event?->description) }}</textarea>@error('description')<span class="field-error">{{ $message }}</span>@enderror</label>
            <button type="submit">Zapisz punkt</button>
        </form>
    </main>
</body>

</html>