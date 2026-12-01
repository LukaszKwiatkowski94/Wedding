@extends('admin.layout')
@section('title', 'Usuń pytanie')
@section('page-title', 'Usuń pytanie')
@section('content')
<div class="cms-confirm">
    <h1>Usunąć pytanie?</h1>
    <p class="timeline-confirm"><strong>{{ $item->question }}</strong><br>{{ $item->group->name }}</p>
    <form method="post" action="{{ route('admin.faq.destroy', $item->id) }}">
        @csrf
        @method('DELETE')
        <button type="submit">Usuń pytanie</button>
    </form>
    <a class="admin-home" href="{{ route('admin.faq.index') }}">Anuluj</a>
</div>
@endsection