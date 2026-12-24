@use('App\Filament\Admin\Resources\TenantResource')
@use('App\Support\SectorThemeCatalog')
@use('Filament\Facades\Filament')

<x-filament-panels::page>
    <div class="mp-theme-grid">
        @foreach (SectorThemeCatalog::THEMES as $code => $theme)
            @php($preview = Filament::getPanel('admin')->route('sector-preview.home', ['profile' => $theme['example'], 'stil' => $code]))
            <article class="mp-block mp-theme-card">
                <img class="mp-theme-image" src="{{ asset('studio/'.SectorThemeCatalog::cover($code)) }}" height="240" width="420" alt="" loading="lazy" decoding="async">
                <div class="mp-theme-content">
                    <h2>{{ $theme['label'] }}</h2>
                    <code class="mp-code">{{ $code }}</code>
                    <p>{{ $theme['character'] }}</p>
                    <ul class="mp-theme-sectors" aria-label="Önerilen sektörler">
                        @foreach ($theme['sectors'] as $sector)<li>{{ $sector }}</li>@endforeach
                    </ul>
                    <div class="mp-theme-actions">
                        <a class="mp-button mp-secondary" href="{{ $preview }}" target="_blank" rel="noopener"
                            aria-label="{{ $theme['label'] }} şablonunu yeni sekmede önizle">
                            Şablonu önizle <x-heroicon-o-arrow-top-right-on-square/>
                        </a>
                        @if (TenantResource::canCreate())
                            <a class="mp-button" href="{{ TenantResource::getUrl('create', ['tema' => $code, 'sektor' => $theme['example']]) }}"
                                aria-label="{{ $theme['label'] }} temasıyla site kur">Site kur</a>
                        @endif
                        @if (isset($theme['project']))
                            <a class="mp-button mp-secondary" href="https://stitch.google.com/projects/{{ $theme['project'] }}" target="_blank" rel="noopener"
                                aria-label="{{ $theme['label'] }} için Stitch tasarımını aç">Stitch tasarımı <x-heroicon-o-arrow-top-right-on-square/></a>
                        @endif
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</x-filament-panels::page>
