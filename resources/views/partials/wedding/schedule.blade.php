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