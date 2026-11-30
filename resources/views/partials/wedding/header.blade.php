<header class="hero">
    <div class="hero-content">
        <p class="eyebrow">Z radością zapraszamy</p>
        <h1>{{ $settings->first_name }} <span>&amp;</span> {{ $settings->second_name }}</h1>
        <p class="hero-note">Będzie nam ogromnie miło świętować ten dzień razem z Wami.</p>
        <p class="hero-date">{{ $settings->ceremony_at->setTimezone(config('wedding.timezone'))->locale('pl')->translatedFormat('j F Y') }}</p><a class="hero-link" href="#details">Poznaj szczegóły</a>
    </div>
</header>