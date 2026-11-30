<!doctype html>
<html lang="pl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $settings->first_name }} i {{ $settings->second_name }}</title>@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <nav class="site-nav" aria-label="Nawigacja główna">
        <a class="site-brand" href="#">{{ $settings->first_name }} <span>&amp;</span> {{ $settings->second_name }}</a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-nav-links" aria-label="Otwórz menu"><span></span><span></span><span></span></button>
        <div class="site-nav-links" id="site-nav-links">
            <a href="#details">Szczegóły</a>
            <a href="#schedule">Harmonogram</a>
            <a href="#photos">Zdjęcia</a>
            <a href="#songs">Piosenki</a>
            <a href="#games">Zabawy</a>
            <a href="#menu">Menu</a>
            <a href="#timeline">Historia</a>
            <a href="#faq">FAQ</a>
        </div>
        <a class="song-nav {{ $songsOpen ? 'is-open' : 'is-closed' }}" href="#songs">
            <span>Zaproponuj piosenkę</span><small>{{ $songsOpen ? 'Zgłoszenia otwarte' : 'Zgłoszenia zamknięte' }}</small>
        </a>
    </nav>
    <header class="hero">
        <div class="hero-content">
            <p class="eyebrow">Z radością zapraszamy</p>
            <h1>{{ $settings->first_name }} <span>&amp;</span> {{ $settings->second_name }}</h1>
            <p class="hero-note">Będzie nam ogromnie miło świętować ten dzień razem z Wami.</p>
            <p class="hero-date">{{ $settings->ceremony_at->setTimezone(config('wedding.timezone'))->locale('pl')->translatedFormat('j F Y') }}</p><a class="hero-link" href="#details">Poznaj szczegóły</a>
        </div>
    </header>
    <main>
        <section class="details" id="details">
            <div class="details-inner">
                <p class="section-label">Gdzie i kiedy</p>
                <h2>Miejsce naszego święta</h2>
                <div class="details-grid">
                    @foreach (['ceremony' => 'Ceremonia ślubna', 'reception' => 'Przyjęcie weselne'] as $prefix => $label)
                    <article class="detail-item">
                        <h3>{{ $label }}</h3>
                        <p class="venue">{{ $settings->{$prefix.'_venue'} }}</p>
                        <p>{{ $settings->{$prefix.'_city'} }}@if ($settings->{$prefix.'_address'}), {{ $settings->{$prefix.'_address'} }}@endif</p>
                        <p>{{ $settings->{$prefix.'_at'}->setTimezone(config('wedding.timezone'))->locale('pl')->translatedFormat('j F Y, H:i') }}</p>@if ($settings->{$prefix.'_map_url'})<a href="{{ $settings->{$prefix.'_map_url'} }}" target="_blank" rel="noopener noreferrer">Otwórz mapę</a>@endif
                    </article>
                    @endforeach
                </div>
            </div>
        </section>
        <section class="schedule-section" id="schedule" aria-labelledby="schedule-title">
            <div class="schedule-inner">
                <p class="section-label">Przebieg wesela</p>
                <h2 id="schedule-title">Harmonogram dnia</h2>
                <ol class="schedule-list">
                    @foreach ($schedule as $entry)
                    <li class="schedule-item{{ $entry['automatic'] ? ' is-automatic' : '' }}">
                        <time datetime="{{ str_replace(' ', 'T', $entry['timestamp']) }}">{{ $entry['time'] }}</time>
                        <div>
                            <h3>{{ $entry['title'] }}</h3>
                            @if ($entry['location'])<p class="schedule-location">{{ $entry['location'] }}</p>@endif
                            @if ($entry['description'])<p class="schedule-description">{{ $entry['description'] }}</p>@endif
                        </div>
                    </li>
                    @endforeach
                </ol>
            </div>
        </section>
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
                    @if ($settings->photos_open_on && $settings->photos_close_on)
                    Przesyłanie zdjęć będzie dostępne od {{ $settings->photos_open_on->locale('pl')->translatedFormat('j F Y') }} do {{ $settings->photos_close_on->locale('pl')->translatedFormat('j F Y') }} włącznie.
                    @else
                    Termin przesyłania zdjęć nie został jeszcze ustawiony.
                    @endif
                </p>
                @endif
            </div>
        </section>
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
                @if ($errors->songs->any())<p class="song-error-summary" role="alert">Sprawdź zaznaczone pola i spróbuj ponownie.</p>@endif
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
        <section class="game-section" id="games" aria-labelledby="games-title">
            <div class="game-inner">
                <p class="section-label">Zaproponuj zabawę weselną</p>
                <h2 id="games-title">Masz pomysł na zabawę?</h2>
                @if (session('game_status') === 'saved')<p class="song-notice" role="status">Dziękujemy! Twoja propozycja trafiła do nas.</p>@endif
                @if ($gamesOpen)
                <p class="game-intro">Czekamy na propozycje do {{ $settings->games_close_at->locale('pl')->translatedFormat('j F Y') }} włącznie.</p>
                @if (session('game_status') === 'closed')<p class="song-notice" role="status">Zgłoszenia zostały ponownie otwarte.</p>@endif
                @if ($errors->games->any())<p class="song-error-summary" role="alert">Sprawdź zaznaczone pola i spróbuj ponownie.</p>@endif
                <form class="song-form" method="post" action="{{ route('games.store') }}">
                    @csrf
                    <label for="game-name">Nazwa zabawy<input id="game-name" name="name" value="{{ old('name') }}" maxlength="255" required @if ($errors->games->has('name')) aria-invalid="true" aria-describedby="game-name-error" @endif>@if ($errors->games->has('name'))<span class="field-error" id="game-name-error">{{ $errors->games->first('name') }}</span>@endif</label>
                    <label for="game-description">Opis i zasady<textarea id="game-description" name="description" rows="4" maxlength="5000" required @if ($errors->games->has('description')) aria-invalid="true" aria-describedby="game-description-error" @endif>{{ old('description') }}</textarea>@if ($errors->games->has('description'))<span class="field-error" id="game-description-error">{{ $errors->games->first('description') }}</span>@endif</label>
                    <label for="game-guest">Imię <span>(opcjonalnie)</span><input id="game-guest" name="guest_name" value="{{ $errors->games->any() ? old('guest_name') : '' }}" maxlength="100" @if ($errors->games->has('guest_name')) aria-invalid="true" aria-describedby="game-guest-error" @endif>@if ($errors->games->has('guest_name'))<span class="field-error" id="game-guest-error">{{ $errors->games->first('guest_name') }}</span>@endif</label>
                    <button type="submit">Prześlij pomysł</button>
                </form>
                @else
                <p class="game-closed" role="status">Przyjmowanie propozycji zabaw zostało zakończone. Dziękujemy za zgłoszenia!</p>
                @endif
                <div class="game-list">
                    @if ($games->isEmpty())
                    @if (! $gamesOpen)
                    <h3>Zabawy na weselu</h3>
                    <p>Wkrótce podamy, jakie zabawy was czekają.</p>
                    @endif
                    @else
                    <h3>Lista zabaw</h3>
                    @foreach ($games as $game)
                    <details>
                        <summary>{{ $game->name }}</summary>
                        <p>{{ $game->description }}</p>
                    </details>
                    @endforeach
                    @endif
                </div>
            </div>
        </section>
        <section class="menu-section" id="menu" aria-labelledby="menu-title">
            <div class="menu-inner">
                <p class="section-label">Menu weselne</p>
                <h2 id="menu-title">Co serwujemy</h2>
                @if ($menuCategories->isEmpty())
                <p class="menu-empty">Menu pojawi się tutaj później.</p>
                @else
                <div class="menu-categories">
                    @foreach ($menuCategories as $category)
                    <section class="menu-category" aria-labelledby="menu-category-{{ $category->id }}">
                        <h3 id="menu-category-{{ $category->id }}">{{ $category->name }}</h3>
                        <ol class="menu-items">
                            @foreach ($category->items as $item)
                            <li>
                                <span class="menu-item-name">{{ $item->name }}</span>
                                @if ($item->description)<p>{{ $item->description }}</p>@endif
                            </li>
                            @endforeach
                        </ol>
                    </section>
                    @endforeach
                </div>
                @endif
            </div>
        </section>
        <section class="timeline-section" id="timeline" aria-labelledby="timeline-title">
            <div class="timeline-inner">
                <p class="section-label">Nasza historia</p>
                <h2 id="timeline-title">Najważniejsze chwile</h2>
                <ol class="timeline" style="--timeline-count: {{ max(count($timeline), 1) }}">
                    @foreach ($timeline as $entry)
                    <li class="timeline-item{{ $entry['is_wedding'] ? ' is-wedding' : '' }}">
                        <time datetime="{{ $entry['date'] }}">{{ $entry['label'] }}</time>
                        <h3>{{ $entry['title'] }}</h3>
                        @if ($entry['description'])<p>{{ $entry['description'] }}</p>@endif
                    </li>
                    @endforeach
                </ol>
            </div>
        </section>
        <section class="faq-section" id="faq" aria-labelledby="faq-title">
            <div class="faq-inner">
                <p class="section-label">Pytania i odpowiedzi</p>
                <h2 id="faq-title">Co warto wiedzieć</h2>
                @if ($faqGroups->isEmpty() || $faqGroups->sum(fn ($group) => $group->items->count()) === 0)
                <p class="faq-empty">Odpowiedzi pojawią się tutaj później.</p>
                @else
                @foreach ($faqGroups as $group)
                @if ($group->items->isNotEmpty())
                <section class="faq-group" aria-labelledby="faq-group-{{ $group->id }}">
                    <h3 id="faq-group-{{ $group->id }}">{{ $group->name }}</h3>
                    @foreach ($group->items as $item)
                    <details class="faq-item">
                        <summary>{{ $item->question }}</summary>
                        <p>{{ $item->answer }}</p>
                    </details>
                    @endforeach
                </section>
                @endif
                @endforeach
                @endif
            </div>
        </section>
    </main>
    <footer>Projekt i realizacja <a href="https://kwiatkowskilukasz.pl/" target="_blank" rel="noopener noreferrer">Łukasz Kwiatkowski</a></footer>
</body>

</html>