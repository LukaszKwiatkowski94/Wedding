@extends('admin.layout')
@section('title', 'Zdjęcia i filmy gości')
@section('page-title', 'Zdjęcia i filmy gości')
@section('content')
<div class="cms-list-page">
    <div class="cms-page-head">
        <div>
            <p class="cms-eyebrow">Przyjęte pliki</p>
            <h2>Zdjęcia i filmy gości</h2>
        </div>
        @if ($photos->total() > 0)
        <a class="cms-button" href="{{ route('admin.photos.download-all') }}">Pobierz wszystko (ZIP)</a>
        @endif
    </div>
    @if (session('status'))<p class="success" role="status">{{ session('status') }}</p>@endif
    @if ($errors->any())<div class="error-summary" role="alert">{{ $errors->first() }}</div>@endif

    <p class="admin-count">Zdjęcia i filmy: {{ $photos->total() }}. Pliki są prywatne i dostępne tylko z tego panelu.</p>
    <nav class="photo-media-filter" aria-label="Filtruj multimedia">
        <a class="{{ $filter === 'all' ? 'is-active' : '' }}" href="{{ route('admin.photos.index') }}">Wszystko</a>
        <a class="{{ $filter === 'image' ? 'is-active' : '' }}" href="{{ route('admin.photos.index', ['type' => 'image']) }}">Zdjęcia</a>
        <a class="{{ $filter === 'video' ? 'is-active' : '' }}" href="{{ route('admin.photos.index', ['type' => 'video']) }}">Filmy</a>
    </nav>
    @if ($photos->isNotEmpty())
    <div class="photos-admin-grid">
        @foreach ($photos as $photo)
        <article class="photo-admin-card">
            @if ($photo->media_type === 'video')
            <a href="{{ route('admin.photos.preview', $photo->id) }}" target="_blank" rel="noopener">
                <video src="{{ route('admin.photos.preview', $photo->id) }}" controls preload="metadata" aria-label="{{ $photo->original_name }}"></video>
            </a>
            @else
            <a href="{{ route('admin.photos.preview', $photo->id) }}" target="_blank" rel="noopener">
                <img src="{{ route('admin.photos.preview', $photo->id) }}" alt="{{ $photo->original_name }}">
            </a>
            @endif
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
    <p class="song-empty">Nie ma jeszcze przesłanych zdjęć ani filmów.</p>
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