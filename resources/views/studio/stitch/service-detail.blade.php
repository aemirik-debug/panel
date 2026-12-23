@php
    $serviceImage = \App\Support\MoonPikStudio::VISUALS[$activeService->slug][1] ?? null;
@endphp
<section id="{{ $device === 'mobile' ? 'mobile-cozum-mimarisi' : 'cozum-mimarisi' }}" data-mp-id="cozum-mimarisi" class="mx-auto max-w-7xl px-page-margin pt-section-sm pb-section-md">
    <a class="font-label text-label-md text-moonpik-teal hover:underline" href="/hizmetler">← Tüm hizmetler</a>
    <div class="mt-gutter-lg grid items-center gap-gutter-lg lg:grid-cols-2">
        <div class="flex flex-col items-start gap-gutter-md">
            <h1 class="font-display text-display-lg-mobile text-balance lg:text-display-lg">{{ $activeService->title }}</h1>
            <p class="font-body text-body-lg text-light-on-surface-variant">{{ strip_tags((string) $activeService->short_description) }}</p>
            <a class="rounded-full bg-moonpik-teal px-gutter-lg py-3 font-body text-label-lg text-white hover:bg-light-primary" href="{{ route('contact.index', ['konu' => $activeService->title.' için teklif']) }}">Teklif isteyin</a>
        </div>
        @if ($activeService->image)
            <x-site.image :path="$activeService->image" :alt="$activeService->title" class="aspect-video w-full rounded-xl object-cover" />
        @elseif ($serviceImage)
            <img src="/studio/{{ $serviceImage }}.webp" alt="" class="aspect-video w-full rounded-xl object-cover" decoding="async">
        @endif
    </div>
    <article class="moonpik-service-copy mt-section-sm max-w-3xl rounded-xl border border-light-outline-variant bg-light-surface-bright p-gutter-lg sm:p-gutter-xl">
        {!! \Illuminate\Support\Str::sanitizeHtml((string) $activeService->description) !!}
    </article>
</section>
