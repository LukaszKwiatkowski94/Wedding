<section class="song-section" id="songs" aria-labelledby="songs-title">
    <div class="song-inner">
        <p class="section-label">Zaproponuj piosenkę</p>
        <h2 id="songs-title">Jaką piosenkę chcesz usłyszeć na naszym weselu?</h2>
        @if (session('song_status') === 'saved')
        <p class="song-notice" role="status">Dziękujemy! Twoja propozycja trafiła do nas.</p>
        @endif
        @if ($songsOpen)
        <p class="song-intro">Czekamy na propozycje do {{ $settings->songs_close_at->locale('pl')->translatedFormat('j F Y') }} włącznie.</p>
        @if (session('song_status') === 'closed')<p class="song-notice" role="status">Zgłoszenia zostały ponownie otwarte.</p>@endif
        @if ($errors->songs->any())<p class="song-error-summary" role="alert">Sprawdź zaznaczone pola i spróbuj ponownie.</p>@else<p class="song-error-summary" role="alert" hidden>Sprawdź zaznaczone pola i spróbuj ponownie.</p>@endif
        <form class="song-form" method="post" action="{{ route('songs.store') }}">
            @csrf
            <div class="song-form-grid">
                <label for="song-title">Tytuł piosenki<input id="song-title" name="title" value="{{ old('title') }}" maxlength="255" required @if ($errors->songs->has('title')) aria-invalid="true" aria-describedby="song-title-error" @endif>@if ($errors->songs->has('title'))<span class="field-error" id="song-title-error">{{ $errors->songs->first('title') }}</span>@endif</label>
                <label for="song-artist">Wykonawca<input id="song-artist" name="artist" value="{{ old('artist') }}" maxlength="255" required @if ($errors->songs->has('artist')) aria-invalid="true" aria-describedby="song-artist-error" @endif>@if ($errors->songs->has('artist'))<span class="field-error" id="song-artist-error">{{ $errors->songs->first('artist') }}</span>@endif</label>
            </div>
            <label for="song-guest">Imię <span>(opcjonalnie)</span><input id="song-guest" name="guest_name" value="{{ $errors->songs->any() ? old('guest_name') : '' }}" maxlength="100" @if ($errors->songs->has('guest_name')) aria-invalid="true" aria-describedby="song-guest-error" @endif>@if ($errors->songs->has('guest_name'))<span class="field-error" id="song-guest-error">{{ $errors->songs->first('guest_name') }}</span>@endif</label>
            <label for="song-comment">Dedykacja lub komentarz <span>(opcjonalnie)</span><textarea id="song-comment" name="comment" rows="4" maxlength="2000" @if ($errors->songs->has('comment')) aria-invalid="true" aria-describedby="song-comment-error" @endif>{{ old('comment') }}</textarea>@if ($errors->songs->has('comment'))<span class="field-error" id="song-comment-error">{{ $errors->songs->first('comment') }}</span>@endif</label>
            <button type="submit">Wyślij propozycję</button>
        </form>
        @else
        <div class="song-closed" role="status">
            <p>Przyjmowanie propozycji piosenek zostało zakończone.</p>
            <p>Dziękujemy za wszystkie zgłoszenia!</p>
        </div>
        @endif
    </div>
</section>