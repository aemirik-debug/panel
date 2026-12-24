@use('App\Support\SectorPortal')
@if ($projects->isNotEmpty())
        <section id="projeler" class="arkon-wrap arkon-section" data-arkon-projects data-mp-section-layout="{{ $sectionSettings['developments']['layout'] ?? '' }}">
            <div class="arkon-section-head">
                <div><p class="arkon-kicker">Proje Portföyü</p><h2>{{ $sectionSettings['developments']['heading'] ?? 'Öne Çıkan Projeler' }}</h2></div>
                <div class="arkon-pills" aria-label="Proje filtresi">
                    @foreach (['all' => 'Tümü', 'ongoing' => 'Devam Eden', 'completed' => 'Tamamlanan', 'commercial' => 'Ticari'] as $key => $label)
                        <button type="button" data-arkon-filter="{{ $key }}" aria-pressed="{{ $key === 'all' ? 'true' : 'false' }}">{{ $label }}</button>
                    @endforeach
                </div>
            </div>
            @if ($intro = $sectionSettings['developments']['description'] ?? null)<p class="mp-section-description">{{ $intro }}</p>@endif
            <div class="arkon-feature-grid">
                @foreach ($projects as $record)
                    <div data-arkon-project="{{ ($record->details['stage'] ?? '').' '.($record->details['project_type'] ?? '') }}">
                        @include('themes.sector.card', ['module' => 'developments'])
                    </div>
                @endforeach
            </div>
            <p data-arkon-empty hidden>Bu filtreyle eşleşen öne çıkan proje bulunamadı.</p>
            <a class="arkon-text-link" href="{{ $navigation['developments']['url'] }}">Tüm projeleri gör ↗</a>
        </section>
    @endif
