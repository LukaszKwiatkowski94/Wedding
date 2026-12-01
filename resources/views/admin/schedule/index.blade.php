@extends('admin.layout')
@section('title', 'Harmonogram dnia')
@section('page-title', 'Harmonogram dnia')
@section('content')
<div class="cms-list-page">
    <div class="cms-page-head">
        <div>
            <p class="cms-eyebrow">Przebieg wesela</p>
            <h2>Harmonogram dnia</h2>
        </div><a class="cms-button" href="{{ route('admin.schedule.create') }}">Dodaj punkt</a>
    </div>
    @if (session('status'))<p class="success" role="status">{{ session('status') }}</p>@endif
    <p class="admin-count">Dodatkowe punkty: {{ $events->total() }}. Ceremonia i przyjęcie są dodawane automatycznie z ustawień.</p>
    @forelse ($events as $event)
    @php($local = $event->starts_at->setTimezone(config('wedding.timezone')))
    <article class="song-entry">
        <div class="song-entry-heading">
            <h2>{{ $event->title }}</h2>
            <time datetime="{{ $local->format('Y-m-d\\TH:i') }}">{{ $local->locale('pl')->translatedFormat('j F Y, H:i') }}</time>
        </div>
        @if ($event->location)<p class="song-byline">{{ $event->location }}</p>@endif
        @if ($event->description)<p class="song-comment">{{ $event->description }}</p>@endif
        <p class="timeline-actions"><a href="{{ route('admin.schedule.edit', $event->id) }}">Edytuj</a><a href="{{ route('admin.schedule.delete', $event->id) }}">Usuń</a></p>
    </article>
    @empty
    <p class="song-empty">Nie ma jeszcze dodatkowych punktów harmonogramu.</p>
    @endforelse
    @if ($events->hasPages())
    <nav class="pagination" aria-label="Strony harmonogramu">
        @if ($events->previousPageUrl())<a href="{{ $events->previousPageUrl() }}">Poprzednia</a>@endif
        <span>Strona {{ $events->currentPage() }} z {{ $events->lastPage() }}</span>
        @if ($events->nextPageUrl())<a href="{{ $events->nextPageUrl() }}">Następna</a>@endif
    </nav>
    @endif
</div>
@endsection