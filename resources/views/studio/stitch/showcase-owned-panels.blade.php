@foreach ($visibleFeatured as $index => $slug)
    @continue(! isset(\App\Support\MoonPikStudio::OWN_PRODUCTS[$slug]))
    @php
        $product = \App\Support\MoonPikStudio::OWN_PRODUCTS[$slug];
        $record = $featureProjects->get($slug);
        $story = $record->story();
        $link = route('studio.case', ['projectSlug' => $slug]);
    @endphp
    <div id="{{ $device }}-showcase-panel-{{ $index }}" role="region" aria-labelledby="{{ $device }}-showcase-tab-{{ $index }}"
        data-hero-panel="{{ $index }}" class="moonpik-showcase-panel relative z-10" @if ($visibleFeatured->first() !== $slug) hidden @endif>
        <div class="flex min-w-0 flex-col gap-gutter-md">
            @if (!empty($story['industry']))<p class="font-label text-label-md font-semibold text-light-on-primary-container">{{ $story['industry'] }}</p>@endif
            <h2 class="moonpik-showcase-title"><a href="{{ $link }}" class="hover:underline">{{ $record->title }}</a></h2>
            <p class="font-body text-body-md text-light-on-primary-container text-pretty">{{ strip_tags($record->description ?: $product['summary']) }}</p>
            <a href="{{ $link }}" aria-label="{{ $record->title }} projesini incele" class="inline-flex self-start items-center gap-gutter-xs rounded-full bg-light-surface-container-lowest px-gutter-lg py-2.5 font-body text-label-lg text-moonpik-teal hover:bg-moonpik-coral-soft">
                Projeyi incele <span aria-hidden="true">↗</span>
            </a>
        </div>
        <a href="{{ $link }}" aria-label="{{ $record->title }} proje sayfası" class="block min-w-0 rounded-xl focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4">
            @include('studio.stitch.project-stage', ['kind' => 'brand', 'art' => $product['image'], 'alt' => $record->title.' resmi logosu', 'caption' => $record->title])
        </a>
    </div>
@endforeach
