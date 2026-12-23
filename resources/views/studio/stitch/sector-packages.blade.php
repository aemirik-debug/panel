<section class="mx-auto max-w-7xl px-page-margin py-section-sm"
    id="{{ $device === 'mobile' ? 'mobile-ornek-siteler' : 'ornek-siteler' }}"
    data-mp-anchor="ornek-siteler" aria-label="Kurulabilir sektör siteleri">
    <div class="mb-gutter-lg max-w-2xl">
        <h2 class="font-headline text-headline-md text-light-on-surface">Hazır sektör siteleri</h2>
        <p class="mt-2 font-body text-body-md text-light-on-surface-variant">Çalışan örnekleri açın. Menüleri, filtreleri ve sektör modüllerini inceleyin, tasarım dilleri arasında geçiş yapın.</p>
    </div>
    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
        @foreach (\App\Support\SectorThemeCatalog::STITCH as $code => $theme)
            @php($preset = \App\Support\SectorPortfolio::PROFILES[$theme['example']])
            @php($preview = route('sector.demo.home', ['profile' => $theme['example'], 'stil' => $code]))
            <article class="group flex flex-col overflow-hidden rounded-lg border border-light-outline-variant bg-light-surface-container-lowest">
                <a href="{{ $preview }}" tabindex="-1" aria-hidden="true" class="block overflow-hidden">
                    <img src="{{ asset('studio/'.\App\Support\SectorThemeCatalog::cover($code)) }}" width="720" height="400" alt="" loading="lazy" decoding="async" class="aspect-[1.85] w-full object-cover motion-safe:transition-transform motion-safe:duration-500 motion-safe:group-hover:scale-105">
                </a>
                <div class="flex grow flex-col items-start gap-2 p-gutter-md">
                    <h3 class="font-headline text-title-lg text-light-on-surface">{{ $preset['label'] }}</h3>
                    <p class="font-body text-body-sm text-light-on-surface-variant">{{ $preset['types'] }}</p>
                    <div class="mt-auto flex flex-wrap items-center gap-x-4 gap-y-2 pt-2">
                        <a href="{{ $preview }}" class="font-body text-label-lg text-moonpik-teal hover:underline" aria-label="{{ $theme['label'] }} örnek sitesini aç">Örnek siteyi aç <span aria-hidden="true">↗</span></a>
                        <a href="{{ route('contact.index', ['konu' => $preset['label'].' sitesi']) }}" class="font-body text-label-lg text-light-on-surface hover:underline" aria-label="{{ $preset['label'] }} sitesi için teklif iste">Teklif iste</a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
    <div class="mt-gutter-md flex flex-wrap gap-3">
        <a href="{{ route('contact.index', ['konu' => 'Haber sitesi']) }}" class="font-body text-label-lg text-moonpik-teal hover:underline">Haber ve yayın sitesi için teklif iste ↗</a>
        <a href="{{ route('contact.index', ['konu' => 'Güzellik ve bakım sitesi']) }}" class="font-body text-label-lg text-moonpik-teal hover:underline">Güzellik ve bakım sitesi için teklif iste ↗</a>
    </div>
</section>
