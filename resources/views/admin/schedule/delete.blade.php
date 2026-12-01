@extends('admin.layout')
@section('title', 'Usuń punkt harmonogramu')
@section('page-title', 'Usuń punkt')
@section('content')
<div class="cms-confirm">
    <h1>Usunąć punkt?</h1>
    @php($local = $event->starts_at->setTimezone(config('wedding.timezone')))
    <p class="timeline-confirm"><strong>{{ $event->title }}</strong><br>{{ $local->locale('pl')->translatedFormat('j F Y, H:i') }}</p>
    <form method="post" action="{{ route('admin.schedule.destroy', $event->id) }}">
        @csrf
        @method('DELETE')
        <button type="submit">Usuń punkt</button>
    </form>
    <a class="admin-home" href="{{ route('admin.schedule.index') }}">Anuluj</a>
</div>
@endsection