@if ($metrics->isNotEmpty())
    <section class="arkon-metric-strip" aria-label="Proje göstergeleri">
        <dl class="arkon-wrap arkon-metrics">
            @foreach ($metrics as $metric)
                <div>
                    <dt>{{ $metric->title }}</dt>
                    <dd>{{ $metric->details['value'] ?? '' }}</dd>
                </div>
            @endforeach
        </dl>
    </section>
@endif
