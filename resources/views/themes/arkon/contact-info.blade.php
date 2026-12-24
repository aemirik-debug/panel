@use('Illuminate\Support\Str')
@use('App\Support\SectorPortal')
<div class="arkon-contact-info">
    <div>
        <p class="arkon-kicker">İletişim &amp; Teklif</p>
        <h2>Tasarım Stüdyosu</h2>
    </div>
    @if ($settings?->address)
        <div class="arkon-contact-card">
            <x-heroicon-o-map-pin aria-hidden="true"/>
            <div><h3>Adres</h3><p>{{ $settings->address }}</p></div>
        </div>
    @endif
    @if ($settings?->phone || $settings?->email || $whatsapp)
        <div class="arkon-contact-card">
            <x-heroicon-o-envelope aria-hidden="true"/>
            <div><h3>Telefon &amp; E-posta</h3>
                @if ($settings?->phone)<a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings->phone) }}">{{ $settings->phone }}</a>@endif
                @if ($settings?->email)<a href="mailto:{{ $settings->email }}">{{ $settings->email }}</a>@endif
                @if ($whatsapp)<a href="{{ $whatsapp }}" target="_blank" rel="noopener">WhatsApp ↗</a>@endif
            </div>
        </div>
    @endif
    @if ($office?->content)
        <div class="arkon-contact-card">
            <x-heroicon-o-clock aria-hidden="true"/>
            <div><h3>{{ $office->title }}</h3><div class="sector-prose">{!! Str::sanitizeHtml($office->content) !!}</div></div>
        </div>
    @endif
    @if ($settings?->address)
        <a class="arkon-map" href="https://www.openstreetmap.org/search?query={{ rawurlencode($settings->address) }}" target="_blank" rel="noopener">
            <span><x-heroicon-o-map-pin aria-hidden="true"/> Adresi haritada aç ↗</span>
        </a>
    @endif
</div>
