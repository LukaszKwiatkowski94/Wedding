@extends('admin.layout')

@section('title', 'Ustawienia wesela')
@section('page-title', 'Ustawienia wesela')

@section('content')
<div class="cms-page-head">
    <div>
        <p class="cms-eyebrow">Konfiguracja</p>
        <h2>Ustawienia wesela</h2>
    </div>
    <a class="cms-view-site" href="{{ route('home') }}" target="_blank" rel="noopener noreferrer">Zobacz stronę wesela</a>
</div>
<form class="cms-settings-form" method="post" action="{{ route('settings.update') }}">@csrf @method('PUT') @include('partials.wedding-fields')<div class="cms-form-actions"><button type="submit">Zapisz ustawienia</button></div>
</form>
@endsection