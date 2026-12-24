@use('App\Support\SectorPortal')
@use('App\Support\SitePresentation')
@foreach (SitePresentation::blocksAt($siteBlocks ?? null, $placement, $pageSlug ?? null) as $block)
    @php
        $variant = in_array($block->details['variant'] ?? null, ['split', 'center', 'wide'], true) ? $block->details['variant'] : 'split';
        $url = SitePresentation::link($block->details['action_url'] ?? null, tenant());
    @endphp
    <section class="mp-site-block mp-site-block--{{ $variant }}" data-site-block="{{ $block->slug }}">
        @if ($block->image)
            <img src="{{ SectorPortal::image($block->image, 960) }}" alt="" width="960" height="540" loading="lazy" decoding="async">
        @endif
        <div class="mp-site-block-copy">
            <h2>{{ SectorPortal::copy($block, 'title') }}</h2>
            @if ($summary = SectorPortal::copy($block, 'summary'))<p>{{ $summary }}</p>@endif
            @if ($body = SectorPortal::copy($block, 'body'))<div class="mp-site-prose">{{ $body }}</div>@endif
            @if ($url && filled($block->details['action_label'] ?? null))
                <a class="mp-site-action" href="{{ $url }}">{{ $block->details['action_label'] }} <span aria-hidden="true">↗</span></a>
            @endif
        </div>
    </section>
@endforeach
