<div class="arkon-service-grid">
    @foreach ($offers as $offer)
        <a class="arkon-service-card" href="{{ route('service.detail', $offer->slug) }}">
            @if ($icon = ['mimari-tasarim' => 'heroicon-o-pencil-square', 'anahtar-teslim-insaat' => 'heroicon-o-building-office-2', 'ic-mimarlik' => 'heroicon-o-squares-2x2'][$offer->slug] ?? null)
                <x-dynamic-component :component="$icon" class="arkon-service-icon" aria-hidden="true"/>
            @else
                <x-heroicon-o-arrow-path class="arkon-service-icon" aria-hidden="true"/>
            @endif
            <h3>{{ $offer->title }}</h3>
            <p>{{ $offer->short_description }}</p>
            <span>Hizmeti incele ↗</span>
        </a>
    @endforeach
</div>
