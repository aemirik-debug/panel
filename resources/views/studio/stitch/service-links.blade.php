@if ($offers->isNotEmpty())
    <section class="mx-auto max-w-7xl px-page-margin pb-section-lg">
        <h2 class="mb-gutter-lg font-headline text-headline-lg-mobile lg:text-headline-lg">Hizmet detayları</h2>
        <div class="grid gap-gutter-md sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($offers as $offer)
                <a data-mp-card class="block rounded-lg border border-light-outline-variant bg-light-surface-bright p-gutter-lg hover:border-moonpik-teal" href="{{ route('service.detail', ['slug' => $offer->slug]) }}">
                    <h3 class="font-headline text-headline-sm">{{ $offer->title }}</h3>
                    <p class="mt-2 text-body-md text-light-on-surface-variant">{{ $offer->short_description }}</p>
                </a>
            @endforeach
        </div>
    </section>
@endif
