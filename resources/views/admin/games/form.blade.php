@extends('admin.layout')
@section('title', $suggestion ? 'Edytuj zabawę' : 'Nowa zabawa')
@section('page-title', $suggestion ? 'Edytuj zabawę' : 'Nowa zabawa')
@section('content')
<div class="cms-form-page">
    <a class="admin-home" href="{{ route('admin.games.index') }}">Wróć do propozycji zabaw</a>
    @if ($errors->any())<div class="error-summary" role="alert">Sprawdź zaznaczone pola i spróbuj ponownie.</div>@endif
    <form method="post" action="{{ $suggestion ? route('admin.games.update', $suggestion->id) : route('admin.games.store') }}">
        @csrf
        @if ($suggestion) @method('PUT') @endif
        <label for="game-name-admin">Nazwa zabawy<input id="game-name-admin" name="name" value="{{ old('name', $suggestion?->name) }}" maxlength="255" required @error('name') aria-invalid="true" aria-describedby="game-name-admin-error" @enderror>@error('name')<span class="field-error" id="game-name-admin-error">{{ $message }}</span>@enderror</label>
        <label for="game-description-admin">Opis i zasady<textarea id="game-description-admin" name="description" rows="6" maxlength="5000" required @error('description') aria-invalid="true" aria-describedby="game-description-admin-error" @enderror>{{ old('description', $suggestion?->description) }}</textarea>@error('description')<span class="field-error" id="game-description-admin-error">{{ $message }}</span>@enderror</label>
        <label for="game-guest-admin">Imię <span>(opcjonalnie)</span><input id="game-guest-admin" name="guest_name" value="{{ old('guest_name', $suggestion?->guest_name) }}" maxlength="100" @error('guest_name') aria-invalid="true" aria-describedby="game-guest-admin-error" @enderror>@error('guest_name')<span class="field-error" id="game-guest-admin-error">{{ $message }}</span>@enderror</label>
        <button type="submit">Zapisz zabawę</button>
    </form>
</div>
@endsection