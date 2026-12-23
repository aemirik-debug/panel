
@php
    use App\Support\ProjectStory;
    $scenes = [
        'berbergo-beauty' => ['#c0a5ff', 'Randevu ve salon yönetimi', 'salon-small', 'Bir saat seçin', ['10.00', '11.15', '14.30']],
        'berbergo-store' => ['#ffc492', 'Profesyonel tedarik', 'berbergo-store-app', '', []],
        'moonpik-panel' => ['#8aead3', 'Çoklu site yönetimi', 'lunar-orbit-small', 'Düzenlenecek bölümü seçin', ['Ana sayfa', 'Projeler', 'İletişim']],
        'istanbul-erkek-berberleri-odasi' => ['#9dd8f7', 'Geliştirme aşamasında', 'mobil', 'Duyuru türünü seçin', ['Eğitim', 'Etkinlik', 'Toplantı']],
    ];
    $staged = $projects->filter(fn ($project) => isset($scenes[$project->slug]))->values();
    $icons = [
        'berbergo-beauty' => 'calendar-days',
        'berbergo-store' => 'shopping-bag',
        'moonpik-panel' => 'window',
        'istanbul-erkek-berberleri-odasi' => 'building-library',
    ];
    $first = $staged->first();
    $default = $scenes[$first->slug];
    $siteLabels = ['berbergo-beauty' => 'BerberGo’yu aç', 'berbergo-store' => 'Store’a git'];
    $firstUrl = ProjectStory::website($first->slug, $first->story());
@endphp
<div class="studio-stage" data-project-stage data-active-scene="{{ $first->slug }}" style="--stage-accent: {{ $default[0] }}">
    <div class="studio-stage-viewport">
        <div class="studio-stage-photo" aria-hidden="true">
            @if ($settings?->hero_background)
                <x-site.image :path="$settings->hero_background" :priority="true"/>
            @else
                <img src="/studio/{{ $default[2] }}.webp" alt="" width="640" height="360" fetchpriority="high">
            @endif
        </div>
        <div class="studio-stage-light" aria-hidden="true"></div>
        <canvas class="studio-stage-canvas" aria-hidden="true"></canvas>
        @if ($staged->contains('slug', 'berbergo-store'))
            <figure class="studio-stage-site" @if ($first->slug !== 'berbergo-store') hidden @endif>
                <div class="studio-stage-phone">
                    <img src="/studio/berbergo-store-app.webp" width="600" height="1221"
                         alt="BerberGo mobil uygulamasındaki Store ekranı" decoding="async">
                </div>
            </figure>
        @endif
        <div class="studio-stage-inspector">
            <div class="studio-stage-heading" aria-live="polite">
                <p class="studio-stage-kind">{{ $default[1] }}</p>
                <h2>{{ $first->title }}</h2>
            </div>
            <p class="studio-stage-result" aria-live="polite">@if ($first->slug === 'berbergo-store')Profesyonel ürünler, markalar ve kampanyalar tek mağazada.@endif</p>
            <fieldset hidden>
                <legend>{{ $default[3] }}</legend>
                <div class="studio-stage-choices"></div>
            </fieldset>
            <div class="studio-stage-actions">
                <a class="studio-stage-visit" @if ($firstUrl) href="{{ $firstUrl }}" @else hidden @endif
                   target="_blank" rel="noopener" referrerpolicy="origin">
                    <span>{{ $siteLabels[$first->slug] ?? 'Siteyi aç' }}</span><x-heroicon-o-arrow-up-right/>
                </a>
                <a class="studio-stage-link" href="{{ route('studio.case', ['projectSlug' => $first->slug]) }}">Proje detayı <x-heroicon-o-arrow-right/></a>
                @if ($staged->count() > 1)
                    <div class="studio-stage-arrows" aria-label="Projeler arasında geçiş" hidden>
                        <button type="button" data-slide="-1" aria-label="Önceki proje"><x-heroicon-o-arrow-left/></button>
                        <button type="button" data-slide="1" aria-label="Sonraki proje"><x-heroicon-o-arrow-right/></button>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <nav class="studio-stage-rail" aria-label="Örnek projeler">
        @foreach ($staged as $project)
            @php
                [$color, $kind, $image, $prompt, $choices] = $scenes[$project->slug];
                $site = ProjectStory::website($project->slug, $project->story());
            @endphp
            <a href="{{ route('studio.case', ['projectSlug' => $project->slug]) }}"
               data-scene="{{ $project->slug }}" data-accent="{{ $color }}" style="--project-accent: {{ $color }}"
               data-kind="{{ $kind }}" data-image="/studio/{{ $image }}.webp"
               @if ($site) data-site="{{ $site }}" data-site-label="{{ $siteLabels[$project->slug] ?? 'Siteyi aç' }}" @endif
               data-prompt="{{ $prompt }}" data-choices="{{ json_encode($choices, JSON_UNESCAPED_UNICODE) }}"
               @if ($loop->first) aria-current="true" @endif>
                <span class="studio-project-icon"><x-dynamic-component :component="'heroicon-o-'.$icons[$project->slug]"/></span>
                <span class="studio-project-name">{{ $project->title }}</span>
            </a>
        @endforeach
    </nav>
</div>
