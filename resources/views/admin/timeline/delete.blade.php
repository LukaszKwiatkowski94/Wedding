@extends('admin.layout')
@section('title', 'Usuń wydarzenie')
@section('page-title', 'Usuń wydarzenie')
@section('content')
<div class="cms-confirm">
    <h1>Usunąć wydarzenie?</h1>
    <p class="timeline-confirm"><strong>{{ $event->title }}</strong><br>{{ $event->event_date->locale('pl')->translatedFormat('j F Y') }}</p>
    <form method="post" action="{{ route('admin.timeline.destroy', $event->id) }}">
        @csrf
        @method('DELETE')
        <button type="submit">Usuń wydarzenie</button>
    </form>
    <a class="admin-home" href="{{ route('admin.timeline.index') }}">Anuluj</a>
</div>
@endsection