@extends('admin.layout')
@section('title', 'Usuń zdjęcie')
@section('page-title', 'Usuń zdjęcie')
@section('content')
<div class="cms-confirm">
    <h1>Usunąć zdjęcie?</h1>
    <p class="timeline-confirm"><strong>{{ $photo->original_name }}</strong></p>
    <form method="post" action="{{ route('admin.photos.destroy', $photo->id) }}">
        @csrf
        @method('DELETE')
        <button type="submit">Usuń zdjęcie</button>
    </form>
    <a class="admin-home" href="{{ route('admin.photos.index') }}">Anuluj</a>
</div>
@endsection