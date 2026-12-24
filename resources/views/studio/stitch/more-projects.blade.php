@isset($activeProject)
    @php($story = $activeProject->story())
    <article class="mx-auto max-w-7xl px-page-margin pb-section-lg">
        <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg">{{ $activeProject->title }}</h2>
        <p class="mt-3 max-w-prose text-body-lg text-light-on-surface-variant">{{ strip_tags($story['description'] ?? '') }}</p>
        @if (filled($story['chapters'] ?? []))
            <h3 class="mt-gutter-lg font-headline text-headline-sm">Proje hikâyesi</h3>
            <div class="mt-gutter-lg grid gap-gutter-md md:grid-cols-3">
                @foreach ($story['chapters'] as $chapter)
                    <section class="rounded-lg border border-light-outline-variant bg-light-surface-bright p-gutter-lg">
                        <h4 class="font-headline text-title-lg">{{ $chapter['heading'] }}</h4>
                        <p class="mt-2 whitespace-pre-line text-body-md text-light-on-surface-variant">{{ $chapter['body'] }}</p>
                    </section>
                @endforeach
            </div>
        @endif
        @if ($projectWebsite = \App\Support\ProjectStory::website($activeProject->slug, $story))
            <a class="mt-gutter-lg inline-flex rounded-full bg-moonpik-teal px-gutter-lg py-3 text-light-on-primary" href="{{ $projectWebsite }}" target="_blank" rel="noopener noreferrer">Ürün sitesini aç</a>
        @endif
        @if ($activeProject->images)
            <h3 class="mt-gutter-lg font-headline text-headline-sm">Projeden kareler</h3>
            <div class="mt-gutter-md grid gap-gutter-md sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($activeProject->images as $image)
                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($image) }}">
                        <x-site.image :path="$image" :alt="$activeProject->title.' · '.$loop->iteration.'. görsel'" class="rounded-lg" />
                    </a>
                @endforeach
            </div>
        @endif
    </article>
@endisset
@php($moreProjects = $featureProjects->except(array_keys(\App\Support\MoonPikStudio::PROJECTS + \App\Support\MoonPikStudio::OWN_PRODUCTS)))
@if ($moreProjects->isNotEmpty())
    <section class="mx-auto max-w-7xl px-page-margin pb-section-lg">
        <h2 class="mb-gutter-lg font-headline text-headline-lg-mobile lg:text-headline-lg">Diğer projeler</h2>
        <div class="grid gap-gutter-md sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($moreProjects as $record)
                <article class="rounded-lg border border-light-outline-variant bg-light-surface-bright p-gutter-lg">
                    <h3 class="font-headline text-headline-sm"><a class="hover:underline" href="{{ route('studio.case', ['projectSlug' => $record->slug]) }}">{{ $record->title }}</a></h3>
                    <p class="mt-2 text-body-md text-light-on-surface-variant">{{ strip_tags($record->description ?? '') }}</p>
                </article>
            @endforeach
        </div>
    </section>
@endif
