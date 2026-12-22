<nav class="site-nav" aria-label="Nawigacja główna">
    <a class="site-brand" href="#">{{ $settings->first_name }} <span>&amp;</span> {{ $settings->second_name }}</a>
    <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-nav-links" aria-label="Otwórz menu"><span></span><span></span><span></span></button>
    <div class="site-nav-links" id="site-nav-links">
        <a href="#details">Szczegóły</a>
        <a href="#schedule">Harmonogram</a>
        <a href="#photos">Zdjęcia i filmy</a>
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