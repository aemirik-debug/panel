@extends('themes.corporate_v2.layout')
@section('content')
    @php
        use App\Support\MoonPikStudio;
        use App\Support\SiteTheme;
        $sections = collect(MoonPikStudio::sections($settings?->home_sections))->where('is_visible', true)->pluck('key');
        $copy = fn ($key) => filled($settings?->{$key}) ? $settings->{$key} : MoonPikStudio::COPY[$key];
        $projects = MoonPikStudio::items($references, \App\Models\Portfolio::class);
        $offers = MoonPikStudio::items($services, \App\Models\Service::class);
        $clients = $sections->contains('references') ? \App\Models\Comment::due()->where('is_active', true)->get() : collect();
        $showProjects = $sections->contains('references') && ($projects->isNotEmpty() || $clients->isNotEmpty());
        $hasScene = $showProjects && $projects->whereIn('slug', ['berbergo-beauty', 'berbergo-store', 'moonpik-panel', 'istanbul-erkek-berberleri-odasi'])->isNotEmpty();
    @endphp
    <div class="orbit-home">
        <section class="orbit-hero {{ $hasScene ? 'has-project-stage' : '' }}">
            @unless ($hasScene)
            <div class="orbit-scene" aria-hidden="true">
                @if ($settings?->hero_background)
                    <x-site.image :path="$settings->hero_background" :priority="true"/>
                @else
                    <picture>
                        <source media="(max-width: 680px)" srcset="/studio/lunar-orbit-small.webp">
                        <img src="/studio/lunar-orbit.webp" width="1881" height="836" fetchpriority="high" alt="">
                    </picture>
                    <div class="orbit-stars"></div>
                @endif
            </div>
            @endunless
            <div class="orbit-wrap orbit-hero-inner">
                <div class="orbit-text">
                    <p class="orbit-label"><span></span>Yazılım ve ürün geliştirme</p>
                    <h1>
                        @if ($copy('hero_title') === MoonPikStudio::TITLE)
                            Fikirden ürüne,<br> <em>size özel yazılım.</em>
                        @else
                            {{ $copy('hero_title') }}
                        @endif
                    </h1>
                    <p class="orbit-summary">{{ $copy('hero_subtitle') }}</p>
                    <div class="orbit-actions">
                        <a class="orbit-pill orbit-primary" href="{{ SiteTheme::safeLink($copy('hero_button_link')) ?: '/iletisim' }}">{{ $copy('hero_button_text') }} <x-heroicon-o-arrow-up-right/></a>
                        @if ($sections->contains('services') && $offers->isNotEmpty())
                            <a class="orbit-down" href="#hizmetler">Çözümleri keşfedin <x-heroicon-o-arrow-down/></a>
                        @endif
                    </div>
                </div>
                @if ($hasScene)
                    @include('studio.project-stage')
                @endif
            </div>
        </section>
        @foreach ($sections as $section)
            @switch($section)
                @case('services')
                    @if ($offers->isNotEmpty())
                        <section class="orbit-wrap orbit-section" id="hizmetler">
                            <p class="orbit-label"><span></span>Hizmetler</p>
                            <h2>{{ $copy('services_section_title') }}</h2>
                            @if ($settings?->services_description)<p class="orbit-desc">{{ $settings->services_description }}</p>@endif
                            @include('studio.solutions')
                        </section>
                        @if ($intelligence = $offers->firstWhere('slug', 'yapay-zeka'))
                            @include('studio.intelligence')
                        @endif
                    @endif
                    @break
                @case('references')
                    @if ($showProjects)
                        <section class="orbit-wrap orbit-section" id="projeler">
                            <p class="orbit-label"><span></span>Referanslar</p>
                            <h2>{{ $copy('portfolio_section_title') }}</h2>
                            @if ($settings?->portfolio_section_description)<p class="orbit-desc">{{ $settings->portfolio_section_description }}</p>@endif
                            @include('studio.showcase')
                            @if ($clients->isNotEmpty())
                                <div class="orbit-clients">
                                    @foreach ($clients as $client)
                                        <article>
                                            @if ($client->image)<x-site.image :path="$client->image"/>@endif
                                            <h3>{{ $client->name_surname }}</h3>
                                            <p>{{ $client->position }}</p><p>{{ strip_tags($client->comment) }}</p>
                                        </article>
                                    @endforeach
                                </div>
                            @endif
                        </section>
                    @endif
                    @break
                @case('split_slider')
                    @include('studio.process')
                    @break
                @case('posts')
                    @if ($posts->isNotEmpty())
                        <section class="orbit-wrap orbit-section" id="yazilar">
                            <p class="orbit-label"><span></span>Blog</p>
                            <h2>Son yazılar</h2>
                            @foreach ($posts as $post)
                                <a class="orbit-post" href="{{ url('/blog/'.$post->slug) }}">{{ $post->title }} <x-heroicon-o-arrow-up-right/></a>
                            @endforeach
                        </section>
                    @endif
                    @break
                @case('gallery')
                    @if ($homeAlbums->isNotEmpty())
                        <section class="orbit-wrap orbit-section" id="galeri">
                            <h2>Galeri</h2>
                            <div class="orbit-projects">
                                @foreach ($homeAlbums as $album)
                                    <a href="{{ route('photo-gallery.index',['album' => $album->slug]) }}">
                                        @if ($album->cover_image)<div class="orbit-cover"><x-site.image :path="$album->cover_image"/></div>@endif
                                        <h3>{{ $album->title }}</h3>
                                    </a>
                                @endforeach
                            </div>
                            @if ($settings?->show_home_gallery_button)
                                <a class="orbit-down" href="{{ route('photo-gallery.index') }}">Tüm galeriyi inceleyin <x-heroicon-o-arrow-up-right/></a>
                            @endif
                        </section>
                    @endif
                    @break
                @case('cta')
                    @include('studio.invite')
                    @break
            @endswitch
        @endforeach
    </div>
@endsection
