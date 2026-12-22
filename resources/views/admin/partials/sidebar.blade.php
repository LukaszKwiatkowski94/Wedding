<aside class="cms-sidebar" id="cms-sidebar">
    <a class="cms-brand" href="{{ route('admin.dashboard.index') }}">
        <span class="cms-brand-mark">{{ mb_substr($settings->first_name ?? 'P', 0, 1) }}<i>&amp;</i>{{ mb_substr($settings->second_name ?? 'W', 0, 1) }}</span>
        <span><strong>{{ $settings->first_name ?? '' }} i {{ $settings->second_name ?? '' }}</strong><small>Panel wesela</small></span>
    </a>
    <nav class="cms-nav" aria-label="Nawigacja panelu">
        <p class="cms-nav-label">Przegląd</p>
        <a href="{{ route('admin.dashboard.index') }}" class="{{ request()->routeIs('admin.dashboard.*') ? 'is-active' : '' }}">Panel główny</a>
        <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer">Zobacz stronę wesela</a>

        <p class="cms-nav-label">Ustawienia</p>
        <a href="{{ route('settings.edit') }}" class="{{ request()->routeIs('settings.*') ? 'is-active' : '' }}">Ustawienia wesela</a>

        <p class="cms-nav-label">Treść</p>
        <a href="{{ route('admin.timeline.index') }}" class="{{ request()->routeIs('admin.timeline.*') ? 'is-active' : '' }}">Historia pary</a>
        <a href="{{ route('admin.schedule.index') }}" class="{{ request()->routeIs('admin.schedule.*') ? 'is-active' : '' }}">Harmonogram</a>
        <a href="{{ route('admin.menu.index') }}" class="{{ request()->routeIs('admin.menu.*') ? 'is-active' : '' }}">Menu weselne</a>
        <a href="{{ route('admin.faq.index') }}" class="{{ request()->routeIs('admin.faq.*') ? 'is-active' : '' }}">Pytania i odpowiedzi</a>

        <p class="cms-nav-label">Goście</p>
        <a href="{{ route('admin.songs.index') }}" class="{{ request()->routeIs('admin.songs.*') ? 'is-active' : '' }}">Piosenki</a>
        <a href="{{ route('admin.games.index') }}" class="{{ request()->routeIs('admin.games.*') ? 'is-active' : '' }}">Zabawy</a>
        <a href="{{ route('admin.photos.index') }}" class="{{ request()->routeIs('admin.photos.*') ? 'is-active' : '' }}">Zdjęcia i filmy</a>
    </nav>
    <form class="cms-logout" action="{{ route('logout') }}" method="post">@csrf<button type="submit">Wyloguj</button></form>
</aside>
<button class="cms-backdrop" type="button" aria-label="Zamknij menu panelu"></button>