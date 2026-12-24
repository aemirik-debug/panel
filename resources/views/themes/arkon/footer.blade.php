@use('App\Support\SectorPortal')
<footer class="arkon-footer">
    <div class="arkon-wrap arkon-footer-grid">
        <div>
            <h2>{{ $siteName }}</h2>
            <p>{{ $settings?->hero_subtitle ?: $preset['intro'] }}</p>
            @if ($arkonExample)<small>MoonPik şablon demosu · Temsili görseller ve içerikler</small>@endif
        </div>
        <div><h2>Keşfet</h2>
            @foreach ($arkonNav as $label => $href)<a href="{{ $href }}">{{ $label }}</a>@endforeach
        </div>
        <div><h2>Portföy</h2>
            @foreach (array_intersect_key($navigation, array_flip(['properties','people','documents','photo_sets','faq'])) as $link)
                <a href="{{ $link['url'] }}">{{ $link['label'] }}</a>
            @endforeach
        </div>
        <div><h2>İletişim</h2>
            @if ($settings?->address)<p>{{ $settings->address }}</p>@endif
            @if ($settings?->phone)<a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings->phone) }}">{{ $settings->phone }}</a>@endif
            @if ($settings?->email)<a href="mailto:{{ $settings->email }}">{{ $settings->email }}</a>@endif
            @if (! $demo && $contactEnabled)<a href="{{ route('contact.index') }}">İletişim formu</a>@endif
            @if ($requestsEnabled)<a href="{{ SectorPortal::url('apply') }}">Teklif formu ↗</a>@endif
        </div>
    </div>
    <div class="arkon-wrap arkon-footer-base">
        <small>© {{ now()->year }} {{ $siteName }}</small>
        @if ($settings?->footer_text)<small>{{ $settings->footer_text }}</small>@endif
        @foreach (($footerPages ?? []) as $slug => $label)<a href="{{ route('pages.show', $slug) }}">{{ $label }}</a>@endforeach
    </div>
</footer>
@if ($requestsEnabled)
    <nav class="arkon-mobile-actions" aria-label="Hızlı iletişim">
        @if ($settings?->phone)<a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings->phone) }}">Ara</a>@endif
        @if ($whatsapp)<a href="{{ $whatsapp }}" target="_blank" rel="noopener">WhatsApp</a>@endif
        <a class="sector-action" href="{{ isset($requestLabel) && $requestLabel ? '#basvuru' : SectorPortal::url('apply') }}">Teklif Al ↗</a>
    </nav>
@endif
