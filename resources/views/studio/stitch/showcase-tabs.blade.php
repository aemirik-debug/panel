@php
    $showcaseTabs = [
        ['berbergo-beauty', 'BerberGo Beauty', 'Mobil CRM', '/studio/brand-berbergo-beauty.png'],
        ['berbergo-store', 'BerberGo Store', 'B2B mağaza', '/studio/stitch/berbergo-store-logo.png'],
        ['moonpik-panel', 'MoonPik Web', 'Web ve SaaS', '/studio/stitch/moonpik.svg'],
        ['istanbul-erkek-berberleri-odasi', 'Berberler Odası', 'Kurumsal portal', '/studio/stitch/istanbul-berberler-odasi.png'],
    ];
@endphp
<div class="moonpik-showcase-tabs" role="tablist" aria-label="Öne çıkan projeler">
    @foreach ($showcaseTabs as $index => [$slug, $title, $category, $image])
        @continue(! $featureProjects->has($slug))
        @php($selected = $visibleFeatured->first() === $slug)
        <button type="button" role="tab" class="moonpik-showcase-tab"
            id="{{ $device }}-showcase-tab-{{ $index }}"
            aria-label="{{ $featureProjects->get($slug)->title }}"
            aria-controls="{{ $device === 'desktop' ? 'desktop-showcase-panel-'.$index : 'mobile-showcase-panel' }}"
            aria-selected="{{ $selected ? 'true' : 'false' }}"
            tabindex="{{ $selected ? '0' : '-1' }}"
            data-mp-action="action-{{ $index + 2 }}" data-hero-tab="{{ $index }}"
            @if ($device === 'mobile') data-mp-id="m-tab-{{ $index }}" @endif>
            <span class="moonpik-showcase-icon"><img src="{{ $image }}" alt="" loading="lazy" decoding="async"></span>
            <span class="moonpik-showcase-name"><strong>{{ $title }}</strong><small>{{ $category }}</small></span>
            <span class="moonpik-showcase-arrow material-symbols-outlined" aria-hidden="true">arrow_outward</span>
        </button>
    @endforeach
</div>
