<section class="mx-auto max-w-7xl px-page-margin py-section-sm" aria-label="Kurulabilir sektör siteleri">
    <div class="mb-gutter-lg max-w-2xl">
        <h2 class="font-headline text-headline-md text-light-on-surface">Hazır sektör siteleri</h2>
        <p class="mt-2 font-body text-body-md text-light-on-surface-variant">Her sektör kendi sitesiyle açılır. İçerik, yayın ve başvuruları kendi yönetim ekranınızdan düzenlersiniz.</p>
    </div>
    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
        @foreach (\App\Support\SectorCatalog::PROFILES as $profileId => $preset)
            <article class="flex flex-col items-start gap-2 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-md">
                <h3 class="font-headline text-title-lg text-light-on-surface">{{ $preset['label'] }}</h3>
                <p class="font-body text-body-sm text-light-on-surface-variant">
                    {{ collect($preset['modules'])->filter(fn ($module) => isset(\App\Support\SectorCatalog::MODULES[$module]))->map(fn ($module) => \App\Support\SectorCatalog::moduleLabel($module, $profileId))->join(' · ') }}
                </p>
                <a href="{{ route('contact.index', ['konu' => $preset['label'].' sitesi']) }}" class="mt-auto font-body text-label-lg text-moonpik-teal hover:underline">Teklif iste <span aria-hidden="true">↗</span></a>
            </article>
        @endforeach
    </div>
</section>
