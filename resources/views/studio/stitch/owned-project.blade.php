<article class="mx-auto max-w-7xl px-gutter-md sm:px-page-margin py-section-sm">
    <nav aria-label="Sayfa yolu" class="mb-gutter-lg flex flex-wrap items-center gap-gutter-xs text-label-md text-light-on-surface-variant">
        <a href="/" class="hover:underline">Ana Sayfa</a><span aria-hidden="true">/</span>
        <a href="/projeler" class="hover:underline">Projeler</a><span aria-hidden="true">/</span>
        <span aria-current="page">{{ $activeProject->title }}</span>
    </nav>
    <header class="grid items-center gap-gutter-xl rounded-xl border border-light-outline-variant bg-light-surface-container-low p-gutter-lg sm:p-gutter-xl md:grid-cols-2">
        <div>
            <p class="text-label-md font-semibold text-moonpik-teal">MoonPik Teknoloji ürünü @if (($ownedProduct['story']['status'] ?? null) === 'live')<span> · Yayında</span>@endif</p>
            <h1 class="mt-2 font-display text-display-lg-mobile lg:text-display-lg text-balance text-light-on-surface">{{ $activeProject->title }}</h1>
            <p class="mt-4 max-w-prose text-body-lg text-light-on-surface-variant text-pretty">{{ strip_tags((string) $activeProject->description) }}</p>
            @if ($ownedProduct['website'])
                <a class="mt-gutter-lg inline-flex items-center gap-gutter-xs rounded-full bg-moonpik-teal px-gutter-lg py-3 font-semibold text-light-on-primary hover:bg-light-primary" href="{{ $ownedProduct['website'] }}">
                    {{ $activeProject->title }} sitesini aç <span aria-hidden="true">↗</span>
                </a>
            @endif
        </div>
        <img class="mx-auto w-36 rounded-xl object-contain sm:w-44 md:w-56" width="512" height="512" src="{{ $ownedProduct['image'] }}" alt="{{ $activeProject->title }} logosu" decoding="async">
    </header>
    @if (!empty($ownedProduct['story']['chapters']))
        <div class="mt-gutter-xl grid gap-gutter-md md:grid-cols-2">
            @foreach ($ownedProduct['story']['chapters'] as $chapter)
                <section class="rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
                    <h2 class="font-headline text-headline-sm text-light-on-surface">{{ $chapter['heading'] }}</h2>
                    <p class="mt-2 whitespace-pre-line text-body-md text-light-on-surface-variant">{{ $chapter['body'] }}</p>
                </section>
            @endforeach
        </div>
    @endif
</article>
@include('studio.stitch.owned-products')
