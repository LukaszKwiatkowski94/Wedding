@extends('admin.layout')

@section('title', 'Przegląd')
@section('page-title', 'Przegląd')

@section('content')
<div class="cms-page-head">
    <div>
        <p class="cms-eyebrow">Podsumowanie wesela</p>
        <h2>{{ $settings->first_name }} i {{ $settings->second_name }}</h2>
    </div>
    <a class="cms-button" href="{{ route('settings.edit') }}">Ustawienia wesela</a>
</div>

<section class="cms-kpi-grid" aria-label="Podsumowanie danych">
    <article class="cms-kpi">
        <p>Piosenki</p>
        <strong>{{ $metrics['songs'] }}</strong>
        <a href="{{ route('admin.songs.index') }}">Zobacz zgłoszenia</a>
    </article>
    <article class="cms-kpi">
        <p>Zabawy</p>
        <strong>{{ $metrics['games'] }}</strong>
        <a href="{{ route('admin.games.index') }}">{{ $metrics['games'] - $metrics['games_published'] }} oczekujących</a>
    </article>
    <article class="cms-kpi">
        <p>Zdjęcia i filmy</p>
        <strong>{{ $metrics['photos'] }}</strong>
        <a href="{{ route('admin.photos.index') }}">Przejdź do plików</a>
    </article>
    <article class="cms-kpi">
        <p>Data wesela</p>
        <strong>{{ $daysToWedding > 0 ? $daysToWedding.' dni' : ($daysToWedding === 0 ? 'Dziś' : 'Za nami') }}</strong>
        <span>{{ $settings->ceremony_at->setTimezone(config('wedding.timezone'))->locale('pl')->translatedFormat('j F Y') }}</span>
    </article>
</section>

<div class="cms-dashboard-grid">
    <section class="cms-panel">
        <div class="cms-panel-head">
            <div>
                <p class="cms-eyebrow">Terminy</p>
                <h2>Okna zgłoszeń</h2>
            </div>
        </div>
        <dl class="cms-window-list">
            <div>
                <dt>Piosenki</dt>
                <dd>{{ \Carbon\CarbonImmutable::createFromFormat('Y-m-d', $songDeadline, config('wedding.timezone'))->locale('pl')->translatedFormat('j F Y') }}</dd>
            </div>
            <div>
                <dt>Zabawy</dt>
                <dd>{{ \Carbon\CarbonImmutable::createFromFormat('Y-m-d', $gameDeadline, config('wedding.timezone'))->locale('pl')->translatedFormat('j F Y') }}</dd>
            </div>
            <div>
                <dt>Zdjęcia i filmy</dt>
                <dd>{{ $photoOpen && $photoClose ? \Carbon\CarbonImmutable::createFromFormat('Y-m-d', $photoOpen, config('wedding.timezone'))->locale('pl')->translatedFormat('j F Y').' – '.\Carbon\CarbonImmutable::createFromFormat('Y-m-d', $photoClose, config('wedding.timezone'))->locale('pl')->translatedFormat('j F Y') : 'Nieustalone' }}</dd>
            </div>
        </dl>
    </section>

    <section class="cms-panel">
        <div class="cms-panel-head">
            <div>
                <p class="cms-eyebrow">Treść</p>
                <h2>Stan sekcji</h2>
            </div>
        </div>
        <dl class="cms-window-list">
            <div>
                <dt>Historia</dt>
                <dd>{{ $metrics['timeline'] }} wydarzeń</dd>
            </div>
            <div>
                <dt>Harmonogram</dt>
                <dd>{{ $metrics['schedule'] }} punktów</dd>
            </div>
            <div>
                <dt>Menu</dt>
                <dd>{{ $metrics['menu_categories'] }} kategorii · {{ $metrics['menu_items'] }} dań</dd>
            </div>
            <div>
                <dt>FAQ</dt>
                <dd>{{ $metrics['faq_items'] }} pytań</dd>
            </div>
        </dl>
    </section>
</div>

<section class="cms-panel cms-recent">
    <div class="cms-panel-head">
        <div>
            <p class="cms-eyebrow">Ostatnia aktywność</p>
            <h2>Zgłoszenia i przesyłki</h2>
        </div>
    </div>
    <div class="cms-recent-grid">
        <div>
            <h3>Piosenki</h3>
            @forelse ($recentSongs as $song)
            <a class="cms-activity" href="{{ route('admin.songs.index') }}"><strong>{{ $song->title }}</strong><span>{{ $song->artist }}</span></a>
            @empty
            <p class="cms-empty">Brak zgłoszeń piosenek.</p>
            @endforelse
        </div>
        <div>
            <h3>Zabawy</h3>
            @forelse ($recentGames as $game)
            <a class="cms-activity" href="{{ route('admin.games.index') }}"><strong>{{ $game->name }}</strong><span>{{ $game->published_at ? 'Opublikowana' : 'Do moderacji' }}</span></a>
            @empty
            <p class="cms-empty">Brak zgłoszeń zabaw.</p>
            @endforelse
        </div>
        <div>
            <h3>Zdjęcia i filmy</h3>
            @forelse ($recentPhotos as $photo)
            <a class="cms-activity" href="{{ route('admin.photos.preview', $photo->id) }}" target="_blank" rel="noopener noreferrer"><strong>{{ $photo->original_name }}</strong><span>{{ $photo->guest_name ?: 'Autor niepodany' }}</span></a>
            @empty
            <p class="cms-empty">Brak przesłanych zdjęć.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection