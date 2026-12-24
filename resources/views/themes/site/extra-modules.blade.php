@use('App\Support\SectorPortal')
@foreach (($groups ?? []) as $module => $records)
    @continue(in_array($module, $nativeModules ?? [], true) || $records->isEmpty() || !isset($navigation[$module]))
    <section class="mp-site-list" data-site-module="{{ $module }}" data-mp-section-layout="{{ $sectionSettings[$module]['layout'] ?? '' }}">
        <header>
            <h2>{{ $sectionSettings[$module]['heading'] ?? $navigation[$module]['label'] }}</h2>
            @if ($text = $sectionSettings[$module]['description'] ?? null)<p>{{ $text }}</p>@endif
            <a href="{{ $navigation[$module]['url'] }}">Tümünü gör <span aria-hidden="true">↗</span></a>
        </header>
        <div class="mp-site-items">
            @foreach ($records->take($sectionSettings[$module]['limit'] ?? 3) as $entry)
                <article>
                    @if ($entry->image)
                        <img src="{{ SectorPortal::image($entry->image, 480) }}" alt="" width="480" height="280" loading="lazy" decoding="async">
                    @endif
                    <div>
                        <h3><a href="{{ SectorPortal::url('show', [\App\Support\SectorCatalog::MODULES[$module]['path'], $entry->slug]) }}">{{ SectorPortal::copy($entry, 'title') }}</a></h3>
                        @if ($summary = SectorPortal::copy($entry, 'summary'))<p>{{ $summary }}</p>@endif
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endforeach
