@isset($activeProject)
    @php($story = \App\Support\ProjectStory::unpack($activeProject->description))
    <article class="mx-auto max-w-7xl px-page-margin pb-section-lg">
        <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg">{{ $activeProject->title }}</h2>
        <p class="mt-3 max-w-prose text-body-lg text-light-on-surface-variant">{{ strip_tags($story['description'] ?? '') }}</p>
        @if (filled($story['chapters'] ?? []))
            <div class="mt-gutter-lg grid gap-gutter-md md:grid-cols-3">
                @foreach ($story['chapters'] as $chapter)
                    <section class="rounded-lg border border-light-outline-variant bg-light-surface-bright p-gutter-lg">
                        <h3 class="font-headline text-headline-sm">{{ $chapter['heading'] }}</h3>
                        <p class="mt-2 whitespace-pre-line text-body-md text-light-on-surface-variant">{{ $chapter['body'] }}</p>
                    </section>
                @endforeach
            </div>
        @endif
        @if ($projectWebsite = \App\Support\ProjectStory::website($activeProject->slug, $story))
            <a class="mt-gutter-lg inline-flex rounded-full bg-moonpik-teal px-gutter-lg py-3 text-light-on-primary" href="{{ $projectWebsite }}" target="_blank" rel="noopener noreferrer">Ürün sitesini aç</a>
        @endif
    </article>
@endisset
@php($moreProjects = $featureProjects->except(array_keys(\App\Support\MoonPikStudio::PROJECTS)))
@if ($moreProjects->isNotEmpty())
    <section class="mx-auto max-w-7xl px-page-margin pb-section-lg">
        <h2 class="mb-gutter-lg font-headline text-headline-lg-mobile lg:text-headline-lg">Diğer projeler</h2>
        <div class="grid gap-gutter-md sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($moreProjects as $record)
                <article class="rounded-lg border border-light-outline-variant bg-light-surface-bright p-gutter-lg">
                    <h3 class="font-headline text-headline-sm"><a class="hover:underline" href="{{ route('studio.case', ['projectSlug' => $record->slug]) }}">{{ $record->title }}</a></h3>
                    <p class="mt-2 text-body-md text-light-on-surface-variant">{{ strip_tags(\App\Support\ProjectStory::unpack($record->description)['description'] ?? '') }}</p>
                </article>
            @endforeach
        </div>
    </section>
@endif
