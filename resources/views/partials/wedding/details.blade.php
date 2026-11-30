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