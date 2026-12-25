@extends('themes.corporate_v2.layout')

@section('content')
    @php
        $name = $settings?->site_name ?: \Illuminate\Support\Str::headline((string) tenant('id'));
        $title = $settings?->hero_title ?: $name;
        $lead = $settings?->hero_subtitle ?: $settings?->meta_description;
        $contactLink = \App\Support\SiteTheme::safeLink($settings?->hero_button_link) ?: '/iletisim';
        $contactLink = tenant()->allowsPublicPath($contactLink) ? $contactLink : null;
        $homeSections = \App\Models\Setting::normalizeHomeSections($settings?->home_sections);
        $albumCards = $homeAlbums->filter(fn ($album) => filled($album->cover_image))->take(3);
        $announcements = tenant()->publishesModule('announcements') && \Illuminate\Support\Facades\Schema::hasTable('announcements')
            ? \App\Models\Announcement::active()->latest()->limit(tenant()->package === 'baslangic' ? 1 : 3)->get()
            : collect();
        $slides = $sliders->flatMap(function ($slider) {
            $items = collect($slider->publishedSlides());

            return $items->concat([
                ['image' => $slider->right_top_image, 'title' => $slider->right_top_caption],
                ['image' => $slider->right_bottom_image, 'title' => $slider->right_bottom_caption],
            ]);
        })->filter(fn ($slide) => is_array($slide) && filled($slide['image'] ?? null));
    @endphp

    <div class="site-shell pt-7 md:pt-12">
        <section class="site-hero grid gap-7 rounded-[1.6rem] p-6 sm:p-8 md:grid-cols-[1.12fr_1fr] md:items-stretch lg:gap-12 lg:rounded-[2.25rem] lg:p-11">
            <div class="flex flex-col items-start justify-center py-3 md:py-9">
                @if ($name !== $title)<p class="site-kicker">{{ $name }}</p>@endif
                <h1 class="site-title max-w-[16ch] lg:text-[4.5rem]">{{ $title }}</h1>
                @if ($lead)<p class="site-description">{{ $lead }}</p>@endif
                <div class="mt-7 flex flex-wrap gap-3">
                    @if ($contactLink)
                        <a class="site-button site-button-primary" href="{{ $contactLink }}">{{ $settings?->hero_button_text ?: 'İletişime geçin' }} <span aria-hidden="true">↗</span></a>
                    @endif
                    @if ($services->isNotEmpty())
                        <a class="site-button site-button-outline" href="/hizmetler">Hizmetleri inceleyin</a>
                    @endif
                </div>
            </div>
            @if (filled($settings?->hero_background))
                <div class="aspect-[5/4] overflow-hidden rounded-2xl bg-white md:min-h-72 md:rounded-3xl">
                    <x-site.image :path="$settings->hero_background" alt="" :priority="true" />
                </div>
            @else
                <div class="site-hero-mark relative flex min-h-45 items-end overflow-hidden rounded-2xl p-6 sm:min-h-56 md:min-h-72 md:rounded-3xl md:p-8" aria-hidden="true">
                    <span class="text-[clamp(3.5rem,10vw,9rem)] leading-[.85] font-semibold tracking-[-.09em]">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($name, 0, 2)) }}</span>
                </div>
            @endif
        </section>
    </div>

    @if ($announcements->isNotEmpty())
        <x-site.section title="Duyurular">
            <div class="grid gap-4 md:grid-cols-3">
                @foreach ($announcements as $announcement)
                    <x-site.card :title="$announcement->title" :image="$announcement->image" :description="$announcement->content">
                        @if ($link = \App\Support\SiteTheme::safeLink($announcement->button_url))
                            <a href="{{ $link }}" class="site-link mt-4 text-sm">{{ $announcement->button_text ?: 'Ayrıntılar' }}</a>
                        @endif
                    </x-site.card>
                @endforeach
            </div>
        </x-site.section>
    @endif

    @foreach ($homeSections as $section)
        @continue(! $section['is_visible'])
        @switch($section['key'])
            @case('split_slider')
                @if ($slides->isNotEmpty())
                    <x-site.section title="Öne çıkanlar" id="one-cikanlar">
                        <div class="grid auto-cols-[84%] grid-flow-col gap-4 overflow-x-auto pb-3 snap-x snap-mandatory sm:auto-cols-[54%] lg:auto-cols-[35%]" tabindex="0" aria-label="Öne çıkan görseller">
                            @foreach ($slides as $slide)
                                @php
                                    $mainSlideLink = \App\Support\SitePresentation::link($slide['button_url'] ?? null, tenant());
                                    $otherSlideLink = \App\Support\SitePresentation::link($slide['secondary_button_url'] ?? null, tenant());
                                @endphp
                                <figure class="site-card snap-start">
                                    <div class="aspect-[16/10] bg-paper">
                                        <x-site.image :path="$slide['image']" :alt="$slide['title'] ?? ''" />
                                    </div>
                                    @if (filled($slide['title'] ?? null) || filled($slide['subtitle'] ?? null) || filled($slide['eyebrow'] ?? null) || $mainSlideLink || $otherSlideLink)
                                        <figcaption class="grid gap-2 p-4 text-sm">
                                            @if (filled($slide['eyebrow'] ?? null)) <span class="site-kicker">{{ $slide['eyebrow'] }}</span> @endif
                                            <strong>{{ $slide['title'] ?? '' }}</strong>
                                            <span class="text-muted">{{ $slide['subtitle'] ?? '' }}</span>
                                            @if ($mainSlideLink && filled($slide['button_text'] ?? null))
                                                <a href="{{ $mainSlideLink }}" class="site-link">{{ $slide['button_text'] }}</a>
                                            @endif
                                            @if ($otherSlideLink && filled($slide['secondary_button_text'] ?? null))
                                                <a href="{{ $otherSlideLink }}" class="site-link">{{ $slide['secondary_button_text'] }}</a>
                                            @endif
                                        </figcaption>
                                    @endif
                                </figure>
                            @endforeach
                        </div>
                    </x-site.section>
                @endif
                @break
            @case('services')
                @if ($services->isNotEmpty())
                    <x-site.section :title="$settings?->services_section_title ?: 'Hizmetler'" :description="$settings?->services_description" href="/hizmetler" action="Tüm hizmetler" id="hizmetler">
                        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($services->take(6) as $service)
                                <x-site.card :title="$service->title" :image="$service->image" :description="$service->short_description ?: $service->description" :href="url('/servis/'.$service->slug)" />
                            @endforeach
                        </div>
                    </x-site.section>
                @endif
                @break
            @case('references')
                @if ($references->isNotEmpty())
                    <x-site.section :title="$settings?->references_section_title ?: 'Projeler'" :description="$settings?->references_section_description" href="/projeler" action="Tüm projeler" id="referanslar">
                        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($references->take(3) as $project)
                                <x-site.card :title="$project->title" :image="$project->featured_image" :description="$project->description" :href="url('/projeler').'#'.$project->slug" />
                            @endforeach
                        </div>
                    </x-site.section>
                @endif
                @break
            @case('gallery')
                @if ($albumCards->isNotEmpty())
                    <x-site.section title="Galeri" :href="($settings?->show_home_gallery_button ?? true) ? '/foto-galeri' : null" action="Tüm albümler" id="galeri">
                        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($albumCards as $album)
                                <x-site.card :title="$album->title" :image="$album->cover_image" :href="route('photo-gallery.index', ['album' => $album->slug])" />
                            @endforeach
                        </div>
                    </x-site.section>
                @endif
                @break
            @case('posts')
                @if ($posts->isNotEmpty())
                    <x-site.section title="Son yazılar" href="/blog" action="Tüm yazılar" id="yazilar">
                        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($posts as $post)
                                <x-site.card :title="$post->title" :image="$post->featured_image" :description="$post->excerpt ?: $post->content" :href="url('/blog/'.$post->slug)" />
                            @endforeach
                        </div>
                    </x-site.section>
                @endif
                @break
            @case('cta')
                @if (tenant()->allowsPublicPath('/iletisim') && ($settings?->cta_title || $settings?->cta_description))
                    <section class="site-shell py-10" id="iletisim">
                        <div class="flex flex-wrap items-center justify-between gap-6 rounded-3xl bg-ink p-7 text-white md:p-11">
                            <div>
                                <h2 class="site-heading">{{ $settings->cta_title ?: 'İletişime geçin' }}</h2>
                                @if ($settings->cta_description)<p class="mt-3 max-w-xl text-emerald-50/85">{{ $settings->cta_description }}</p>@endif
                            </div>
                            <a href="/iletisim" class="site-button site-button-outline">İletişim formu <span aria-hidden="true">↗</span></a>
                        </div>
                    </section>
                @endif
                @break
        @endswitch
    @endforeach
@endsection
