@extends('admin.layout')
@section('title', 'Propozycje piosenek')
@section('page-title', 'Propozycje piosenek')
@section('content')
<div class="cms-list-page">
    <div class="cms-page-head">
        <div>
            <p class="cms-eyebrow">Zgłoszenia gości</p>
            <h2>Propozycje piosenek</h2>
        </div><a class="cms-button" href="{{ route('admin.songs.export') }}">Pobierz CSV</a>
    </div>
    <p class="admin-count">Zgłoszenia: {{ $suggestions->total() }}</p>
    @forelse ($suggestions as $suggestion)
    <article class="song-entry">
        <div class="song-entry-heading">
            <h2>{{ $suggestion->title }}</h2>
            <time datetime="{{ $suggestion->created_at->toIso8601String() }}">{{ $suggestion->created_at->setTimezone(config('wedding.timezone'))->format('d.m.Y H:i') }}</time>
        </div>
        <p class="song-artist">{{ $suggestion->artist }}</p>
        @if ($suggestion->guest_name)<p class="song-byline">Od: {{ $suggestion->guest_name }}</p>@endif
        @if ($suggestion->comment)<p class="song-comment">{{ $suggestion->comment }}</p>@endif
    </article>
    @empty
    <p class="song-empty">Nie ma jeszcze żadnych propozycji.</p>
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