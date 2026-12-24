@php
    $showcaseTabs = [
        'berbergo-beauty' => ['BerberGo Beauty', 'Mobil CRM', '/studio/brand-berbergo-beauty.png'],
        'berbergo-store' => ['BerberGo Store', 'B2B mağaza', '/studio/stitch/berbergo-store-logo.png'],
        'moonpik-panel' => ['MoonPik Web', 'Web ve SaaS', '/studio/stitch/moonpik.svg'],
        'istanbul-erkek-berberleri-odasi' => ['Berberler Odası', 'Kurumsal portal', '/studio/stitch/istanbul-berberler-odasi.png'],
    ];
    $ownedProducts = \App\Support\MoonPikStudio::OWN_PRODUCTS;
    $productLabels = ['ortaknaber' => 'İş fırsatları', 'promptvido' => 'Video üretimi'];
@endphp
<div class="moonpik-showcase-tabs" role="group" aria-label="Öne çıkan projeler">
    @foreach ($visibleFeatured as $index => $slug)
        @php
            $record = $featureProjects->get($slug);
            $product = $ownedProducts[$slug] ?? null;
            [$title, $category, $image] = $product
                ? [$record->title, $productLabels[$slug] ?? ($record->story()['industry'] ?? ''), $product['image']]
                : $showcaseTabs[$slug];
            $selected = $visibleFeatured->first() === $slug;
            $tag = $product ? 'a' : 'button';
        @endphp
        <{{ $tag }} class="moonpik-showcase-tab"
            id="{{ $device }}-showcase-tab-{{ $index }}"
            aria-label="{{ $record->title }}"
            data-hero-tab="{{ $index }}"
            @if ($product)
                href="{{ route('studio.case', ['projectSlug' => $slug]) }}" aria-current="{{ $selected ? 'true' : 'false' }}"
            @else
                type="button" aria-pressed="{{ $selected ? 'true' : 'false' }}"
                aria-controls="{{ $device === 'desktop' ? 'desktop-showcase-panel-'.$index : 'mobile-showcase-panel' }}"
            @endif>
            <span class="moonpik-showcase-icon"><img src="{{ $image }}" alt="" loading="lazy" decoding="async"></span>
            <span class="moonpik-showcase-name"><strong>{{ $title }}</strong><small>{{ $category }}</small></span>
            <span class="moonpik-showcase-arrow" aria-hidden="true">↗</span>
        </{{ $tag }}>
    @endforeach
</div>
