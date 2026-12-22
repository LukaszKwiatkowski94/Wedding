<section class="photos-section" id="photos" aria-labelledby="photos-title">
    <div class="photos-inner">
        <p class="section-label">Zdjęcia i filmy z wesela</p>
        <h2 id="photos-title">Podzielcie się chwilami</h2>
        @if (session('photo_status') === 'saved')
        <p class="photo-notice" role="status">Dziękujemy! Przesłano {{ session('photo_count') }} plików ze zdjęciami i filmami.</p>
        @elseif (session('photo_status') === 'closed')
        <p class="photo-notice" role="status">Przesyłanie zdjęć i filmów jest teraz zamknięte.</p>
        @endif
        @if ($photosOpen)
        <p class="photos-intro">Nasi goście widzą wesele z wielu perspektyw. Jeśli uchwycicie szczególnie piękny moment na zdjęciu lub filmie, podzielcie się nim z nami.</p>
        <p class="photos-intro">Możesz przesłać zdjęcia i filmy od {{ $settings->photos_open_on->locale('pl')->translatedFormat('j F Y') }} do {{ $settings->photos_close_on->locale('pl')->translatedFormat('j F Y') }} włącznie.</p>
        @php
        $photoErrorKey = collect($errors->getBag('default')->keys())->first(fn ($key) => $key === 'photos' || str_starts_with($key, 'photos.'));
        @endphp
        @if ($photoErrorKey)<p class="photo-error" role="alert">{{ $errors->getBag('default')->first($photoErrorKey) }}</p>@endif
        <form class="photo-form" method="post" action="{{ route('photos.store') }}" enctype="multipart/form-data">
            @csrf
            <label for="photo-author">Imię <span>(opcjonalnie)</span><input id="photo-author" name="guest_name" value="{{ old('guest_name') }}" maxlength="100"></label>
            <label for="photo-files">Zdjęcia i filmy <span>(JPG, PNG, WebP, MP4, MOV lub WebM; maks. 20 plików i 500 MB łącznie)</span><input id="photo-files" name="photos[]" type="file" accept="image/jpeg,image/png,image/webp,video/mp4,video/quicktime,video/webm" multiple required></label>
            <div id="photo-previews" class="photo-previews" aria-live="polite"></div>
            <p id="photo-upload-status" class="photo-upload-status" role="status" aria-live="polite" hidden></p>
            <button type="submit">Wyślij zdjęcia i filmy</button>
        </form>
        @else
        <p class="photos-closed" role="status">
            @if ($photosBeforeStart)
            Nasi goście widzą wesele z wielu perspektyw. Jeśli uchwycicie szczególnie piękny moment na zdjęciu lub filmie, podzielcie się nim z nami. Przesyłanie zdjęć i filmów będzie dostępne od {{ $settings->photos_open_on->locale('pl')->translatedFormat('j F Y') }} do {{ $settings->photos_close_on->locale('pl')->translatedFormat('j F Y') }} włącznie.
            @elseif ($settings->photos_open_on && $settings->photos_close_on)
            Przesyłanie zdjęć i filmów będzie dostępne od {{ $settings->photos_open_on->locale('pl')->translatedFormat('j F Y') }} do {{ $settings->photos_close_on->locale('pl')->translatedFormat('j F Y') }} włącznie.
            @else
            Termin przesyłania zdjęć i filmów nie został jeszcze ustawiony.
            @endif
        </p>
        @endif
    </div>
</section>