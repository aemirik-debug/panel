<section class="orbit-invite" id="iletisim">
    <div class="orbit-wrap">
        <h2>{{ $settings?->cta_title ?: \App\Support\MoonPikStudio::COPY['cta_title'] }}</h2>
        <p>{{ $settings?->cta_description ?: \App\Support\MoonPikStudio::COPY['cta_description'] }}</p>
        <a class="orbit-pill orbit-primary" href="{{ route('contact.index', ['konu' => $topic ?? null]) }}">Teklif isteyin <x-heroicon-o-arrow-up-right/></a>
    </div>
</section>
