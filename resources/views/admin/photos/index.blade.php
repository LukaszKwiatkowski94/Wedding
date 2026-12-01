@extends('admin.layout')
@section('title', 'Zdjęcia gości')
@section('page-title', 'Zdjęcia gości')
@section('content')
<div class="cms-list-page">
    <div class="cms-page-head">
        <div>
            <p class="cms-eyebrow">Przyjęte pliki</p>
            <h2>Zdjęcia gości</h2>
        </div>
    </div>
    @if (session('status'))<p class="success" role="status">{{ session('status') }}</p>@endif
    @if ($errors->any())<div class="error-summary" role="alert">{{ $errors->first() }}</div>@endif

    <p class="admin-count">Zdjęcia: {{ $photos->total() }}. Pliki są prywatne i dostępne tylko z tego panelu.</p>
    @if ($photos->isNotEmpty())
    <div class="photos-admin-grid">
        @foreach ($photos as $photo)
        <article class="photo-admin-card">
            <a href="{{ route('admin.photos.preview', $photo->id) }}" target="_blank" rel="noopener">
                <img src="{{ route('admin.photos.preview', $photo->id) }}" alt="{{ $photo->original_name }}">
            </a>
            <h2>{{ $photo->original_name }}</h2>
            @if ($photo->guest_name)<p>Autor: {{ $photo->guest_name }}</p>@endif
            <p>{{ number_format($photo->size_bytes / 1048576, 2, ',', ' ') }} MB · {{ $photo->created_at->locale('pl')->translatedFormat('j F Y, H:i') }}</p>
            <div class="photo-admin-actions">
                <a class="secondary" href="{{ route('admin.photos.download', $photo->id) }}">Pobierz</a>
                <a class="secondary" href="{{ route('admin.photos.delete', $photo->id) }}">Usuń</a>
            </div>
        </article>
        @endforeach
    </div>
    @else
    <p class="song-empty">Nie ma jeszcze przesłanych zdjęć.</p>
    @endif

    @if ($photos->hasPages())
    <nav class="pagination" aria-label="Strony zdjęć">
        @if ($photos->previousPageUrl())<a href="{{ $photos->previousPageUrl() }}">Poprzednia</a>@endif
        <span>Strona {{ $photos->currentPage() }} z {{ $photos->lastPage() }}</span>
        @if ($photos->nextPageUrl())<a href="{{ $photos->nextPageUrl() }}">Następna</a>@endif
    </nav>
    @endif
</div>
@endsection