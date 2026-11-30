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