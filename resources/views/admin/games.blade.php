@extends('admin.layout')
@section('title', 'Propozycje zabaw')
@section('page-title', 'Propozycje zabaw')
@section('content')
<div class="cms-list-page">
    <div class="cms-page-head">
        <div>
            <p class="cms-eyebrow">Moderacja</p>
            <h2>Propozycje zabaw</h2>
        </div><a class="cms-button" href="{{ route('admin.games.create') }}">Dodaj zabawę</a>
    </div>
    @if (session('status'))<p class="success" role="status">{{ session('status') }}</p>@endif
    <p class="admin-count">Zgłoszenia: {{ $suggestions->total() }}</p>
    @forelse ($suggestions as $suggestion)
    <article class="song-entry">
        <div class="song-entry-heading">
            <h2>{{ $suggestion->name }}</h2>
            <time datetime="{{ $suggestion->created_at->toIso8601String() }}">{{ $suggestion->created_at->setTimezone(config('wedding.timezone'))->format('d.m.Y H:i') }}</time>
        </div>
        <p class="game-status">{{ $suggestion->published_at ? 'Opublikowana' : 'Nieopublikowana' }}</p>
        @if ($suggestion->guest_name)<p class="song-byline">Od: {{ $suggestion->guest_name }}</p>@endif
        <p class="song-comment">{{ $suggestion->description }}</p>
        <form class="game-moderation" method="post" action="{{ $suggestion->published_at ? route('admin.games.unpublish', $suggestion->id) : route('admin.games.publish', $suggestion->id) }}">
            @csrf @method('PATCH')
            <input type="hidden" name="page" value="{{ $suggestions->currentPage() }}">
            <button class="{{ $suggestion->published_at ? 'secondary' : '' }}" type="submit">{{ $suggestion->published_at ? 'Cofnij publikację' : 'Opublikuj' }}</button>
            <a href="{{ route('admin.games.edit', $suggestion->id) }}">Edytuj</a>
        </form>
    </article>
    @empty
    <p class="song-empty">Nie ma jeszcze żadnych propozycji zabaw.</p>
    @endforelse
    @if ($suggestions->hasPages())
    <nav class="pagination" aria-label="Strony zgłoszeń">
        @if ($suggestions->previousPageUrl())<a href="{{ $suggestions->previousPageUrl() }}">Poprzednia</a>@endif
        <span>Strona {{ $suggestions->currentPage() }} z {{ $suggestions->lastPage() }}</span>
        @if ($suggestions->nextPageUrl())<a href="{{ $suggestions->nextPageUrl() }}">Następna</a>@endif
    </nav>
    @endif
</div>
@endsection