<section class="photos-section" id="photos" aria-labelledby="photos-title">
    <div class="photos-inner">
        <p class="section-label">Zdjęcia z wesela</p>
        <h2 id="photos-title">Podzielcie się chwilami</h2>
        @if (session('photo_status') === 'saved')
        <p class="photo-notice" role="status">Dziękujemy! Przesłano {{ session('photo_count') }} zdjęć.</p>
        @elseif (session('photo_status') === 'closed')
        <p class="photo-notice" role="status">Przesyłanie zdjęć jest teraz zamknięte.</p>
        @endif
        @if ($photosOpen)
        <p class="photos-intro">Nasi goście widzą wesele z wielu perspektyw. Jeśli sfotografujecie szczególnie piękny moment, podzielcie się nim z nami.</p>
        <p class="photos-intro">Możesz przesłać zdjęcia od {{ $settings->photos_open_on->locale('pl')->translatedFormat('j F Y') }} do {{ $settings->photos_close_on->locale('pl')->translatedFormat('j F Y') }} włącznie.</p>
        @if ($errors->has('photos'))<p class="photo-error" role="alert">{{ $errors->first('photos') }}</p>@endif
        <form class="photo-form" method="post" action="{{ route('photos.store') }}" enctype="multipart/form-data">
            @csrf
            <label for="photo-author">Imię <span>(opcjonalnie)</span><input id="photo-author" name="guest_name" value="{{ old('guest_name') }}" maxlength="100"></label>
            <label for="photo-files">Zdjęcia <span>(JPG, PNG lub WebP, maks. 20)</span><input id="photo-files" name="photos[]" type="file" accept="image/jpeg,image/png,image/webp" multiple required></label>
            <div id="photo-previews" class="photo-previews" aria-live="polite"></div>
            <button type="submit">Wyślij zdjęcia</button>
        </form>
        @else
        <p class="photos-closed" role="status">
            @if ($photosBeforeStart)
            Nasi goście widzą wesele z wielu perspektyw. Jeśli sfotografujecie szczególnie piękny moment, podzielcie się nim z nami. Przesyłanie będzie dostępne od {{ $settings->photos_open_on->locale('pl')->translatedFormat('j F Y') }} do {{ $settings->photos_close_on->locale('pl')->translatedFormat('j F Y') }} włącznie.
            @elseif ($settings->photos_open_on && $settings->photos_close_on)
            Przesyłanie zdjęć będzie dostępne od {{ $settings->photos_open_on->locale('pl')->translatedFormat('j F Y') }} do {{ $settings->photos_close_on->locale('pl')->translatedFormat('j F Y') }} włącznie.
            @else
            Termin przesyłania zdjęć nie został jeszcze ustawiony.
            @endif
        </p>
        @endif
    </div>
</section>