@php
    $products = $featureProjects->only(array_keys(\App\Support\MoonPikStudio::OWN_PRODUCTS))->except([$activeProject?->slug ?? '']);
@endphp
@if ($products->isNotEmpty())
    <section class="mx-auto max-w-7xl px-gutter-md sm:px-page-margin py-section-sm" aria-label="MoonPik ürünleri">
        <h2 class="mb-gutter-lg font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">{{ isset($activeProject) ? 'Diğer MoonPik ürünleri' : 'MoonPik ürünleri' }}</h2>
        <div class="grid gap-gutter-md md:grid-cols-2">
            @foreach ($products as $record)
                @php
                    $product = \App\Support\MoonPikStudio::OWN_PRODUCTS[$record->slug];
                    $story = $record->story();
                    $website = \App\Support\ProjectStory::website($record->slug, $story);
                    $image = $record->featured_image ? \Illuminate\Support\Facades\Storage::disk('public')->url($record->featured_image) : asset($product['image']);
                    $detailUrl = route('studio.case', ['projectSlug' => $record->slug]);
                @endphp
                <article class="flex min-w-0 flex-col gap-gutter-md rounded-xl border border-light-outline-variant bg-light-surface-container-lowest p-gutter-md sm:p-gutter-lg">
                    <div class="flex items-center gap-gutter-sm">
                        <img src="{{ $image }}" alt="" width="64" height="64" class="size-16 shrink-0 rounded-lg object-contain" loading="lazy" decoding="async">
                        <div class="min-w-0">
                            <h3 class="font-headline text-headline-sm text-light-on-surface"><a class="hover:text-moonpik-teal hover:underline" href="{{ $detailUrl }}">{{ $record->title }}</a></h3>
                            @if (!empty($story['industry']))<p class="text-body-sm text-light-on-surface-variant">{{ $story['industry'] }}</p>@endif
                            @if (($story['status'] ?? null) === 'live')<p class="text-label-sm font-semibold text-moonpik-teal">Yayında</p>@endif
                        </div>
                    </div>
                    <p class="text-body-md text-light-on-surface-variant text-pretty">{{ strip_tags($record->description ?: $product['summary']) }}</p>
                    <div class="mt-auto flex flex-wrap items-center gap-x-gutter-lg gap-y-gutter-sm text-label-lg">
                        <a class="font-semibold text-moonpik-teal hover:underline" href="{{ $detailUrl }}" aria-label="{{ $record->title }} projesini incele">Projeyi incele</a>
                        @if ($website)
                            <a class="inline-flex items-center gap-1 font-semibold text-light-on-surface hover:underline" href="{{ $website }}" aria-label="{{ $record->title }} sitesini aç">Siteyi aç <span aria-hidden="true">↗</span></a>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endif
