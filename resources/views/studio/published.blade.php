@php
    $mediaUrl = fn ($image) => \Illuminate\Support\Facades\Storage::disk('public')->url($image);
@endphp
@if ($block === 'showcase' && $extras['slides'])
    <section class="mp-feed" aria-label="Görsel vitrin">
        <div @class(['mp-split' => count($extras['side'])])>
        <div class="mp-reel" tabindex="0" role="region" aria-label="Vitrin görselleri">
            @foreach ($extras['slides'] as $slide)
                <figure id="vitrin-{{ $device }}-{{ $loop->iteration }}">
                    <img loading="lazy" src="{{ $mediaUrl($slide['image']) }}" alt="{{ $slide['title'] ?? '' }}">
                    <figcaption>
                        @if (filled($slide['eyebrow'] ?? null))<strong>{{ $slide['eyebrow'] }}</strong>@endif
                        @if (filled($slide['title'] ?? null))<h2>{{ $slide['title'] }}</h2>@endif
                        @if (filled($slide['subtitle'] ?? null))<p>{{ $slide['subtitle'] }}</p>@endif
                        @if (filled($slide['button_text'] ?? null) && ($target = \App\Support\SiteTheme::safeLink($slide['button_url'] ?? null)))
                            <a href="{{ $target }}">{{ $slide['button_text'] }} →</a>
                        @endif
                        @if (filled($slide['secondary_button_text'] ?? null) && ($second = \App\Support\SiteTheme::safeLink($slide['secondary_button_url'] ?? null)))
                            <a href="{{ $second }}">{{ $slide['secondary_button_text'] }} →</a>
                        @endif
                    </figcaption>
                </figure>
            @endforeach
        </div>
        @if ($extras['side'])
            <aside>
                @foreach ($extras['side'] as $image)
                    <figure>
                        <img loading="lazy" src="{{ $mediaUrl($image['image']) }}" alt="">
                        @if ($image['caption'])<figcaption>{{ $image['caption'] }}</figcaption>@endif
                    </figure>
                @endforeach
            </aside>
        @endif
        </div>
        @if (count($extras['slides']) > 1)
            <nav aria-label="Vitrin sırası">
                @foreach ($extras['slides'] as $slide)
                    <a href="#vitrin-{{ $device }}-{{ $loop->iteration }}" aria-label="{{ $loop->iteration }}. görsel {{ $slide['nav_label'] ?? '' }}">{{ ($slide['nav_label'] ?? null) ?: $loop->iteration }}</a>
                @endforeach
            </nav>
        @endif
    </section>
@endif
@if ($block === 'gallery' && $extras['albums'])
    <section class="mp-feed">
        <h2>Fotoğraf galerisi</h2>
        <div class="mp-shelf">
            @foreach ($extras['albums'] as $album)
                <a href="{{ route('photo-gallery.index', ['album' => $album->slug]) }}">
                    @if ($album->cover_image)<img loading="lazy" src="{{ $mediaUrl($album->cover_image) }}" alt="">@endif
                    <h3>{{ $album->title }}</h3>
                    <p>{{ count($album->images ?? []) }} fotoğraf</p>
                </a>
            @endforeach
        </div>
        @if ($screen === 'home' && ($settings?->show_home_gallery_button ?? true))
            <a href="{{ route('photo-gallery.index') }}">Tüm albümler →</a>
        @endif
    </section>
@endif
@if ($block === 'posts' && $extras['posts'])
    <section class="mp-feed">
        <h2>Son yazılar</h2>
        <div class="mp-shelf">
            @foreach ($extras['posts'] as $article)
                <a href="{{ route('blog.detail', ['slug' => $article->slug]) }}">
                    @if ($article->featured_image)<img src="{{ $mediaUrl($article->featured_image) }}" alt="" loading="lazy">@endif
                    <h3>{{ $article->title }}</h3>
                    <p>{{ \Illuminate\Support\Str::limit(strip_tags((string) $article->excerpt), 145) }}</p>
                </a>
            @endforeach
        </div>
        <a href="/blog">Tüm yazıları incele →</a>
    </section>
@endif
@if ($block === 'footer')
    @if ($screen !== 'home' && $extras['albums'] && ! isset($activeService))
        @include('studio.published', ['block' => 'gallery'])
    @endif
    @if ($extras['events'])
        <section class="mp-feed">
            <h2>Yaklaşan etkinlikler</h2>
            <div class="mp-shelf">
                @foreach ($extras['events'] as $event)
                    <article>
                        <strong>{{ \Illuminate\Support\Carbon::parse($event->start_date)->locale('tr')->translatedFormat('j F Y · H:i') }}@if ($event->end_date) – {{ \Illuminate\Support\Carbon::parse($event->end_date)->locale('tr')->translatedFormat('j F Y · H:i') }}@endif</strong>
                        <h3>{{ $event->title }}</h3>
                        @if ($event->location)<p>{{ $event->location }}</p>@endif
                        @if ($event->description)<p>{{ strip_tags($event->description) }}</p>@endif
                    </article>
                @endforeach
            </div>
        </section>
    @endif
    @if ($extras['logos'] && ! isset($activeProject))
        <section class="mp-feed">
            <h2>Birlikte çalıştığımız firmalar</h2>
            <div class="mp-shelf mp-logos">
                @foreach ($extras['logos'] as $logoEntry)
                    <article>
                        @if ($logoEntry->image)<img loading="lazy" src="{{ $mediaUrl($logoEntry->image) }}" alt="">@endif
                        <h3>{{ $logoEntry->name_surname }}</h3>
                        @if ($logoEntry->position)<p>{{ $logoEntry->position }}</p>@endif
                        @if ($logoEntry->comment)<p>{{ strip_tags($logoEntry->comment) }}</p>@endif
                    </article>
                @endforeach
            </div>
        </section>
    @endif
    @foreach ($extras['maps'] as $location)
        <section class="mp-feed">
            <h2>{{ $location['title'] ?: 'Konumumuz' }}</h2>
            {{-- Rebuilt by MapLocation from an allowlisted HTTPS address. --}}
            {!! $location['embed'] !!}
        </section>
    @endforeach
@endif
