
@php
    $scenes = [
        'berbergo-beauty' => ['#c0a5ff', 'Randevu ve salon yönetimi', 'salon-small', 'Bir saat seçin', ['10.00', '11.15', '14.30']],
        'berbergo-store' => ['#90e5ff', 'Profesyonel tedarik', 'pazaryeri', 'Paket adedini seçin', ['1 paket', '2 paket', '3 paket']],
        'moonpik-panel' => ['#8aead3', 'Çoklu site yönetimi', 'lunar-orbit-small', 'Düzenlenecek bölümü seçin', ['Ana sayfa', 'Projeler', 'İletişim']],
        'istanbul-erkek-berberleri-odasi' => ['#ffbf8e', 'Geliştirme aşamasında', 'mobil', 'Duyuru türünü seçin', ['Eğitim', 'Etkinlik', 'Toplantı']],
    ];
    $staged = $projects->filter(fn ($project) => isset($scenes[$project->slug]))->values();
    $first = $staged->first();
    $default = $scenes[$first->slug];
@endphp
<div class="studio-stage" data-project-stage style="--stage-accent: {{ $default[0] }}">
    <div class="studio-stage-viewport">
        <div class="studio-stage-photo" aria-hidden="true">
            @if ($settings?->hero_background)
                <x-site.image :path="$settings->hero_background" :priority="true"/>
            @else
                <img src="/studio/{{ $default[2] }}.webp" alt="" width="640" height="360" fetchpriority="high">
            @endif
        </div>
        <canvas class="studio-stage-canvas" aria-hidden="true"></canvas>
        <div class="studio-stage-inspector">
            <p class="studio-stage-kind">{{ $default[1] }}</p>
            <h2>{{ $first->title }}</h2>
            <p class="studio-stage-result" aria-live="polite"></p>
            <fieldset hidden>
                <legend>{{ $default[3] }}</legend>
                <div class="studio-stage-choices"></div>
            </fieldset>
            <a class="studio-stage-link" href="{{ route('studio.case', ['projectSlug' => $first->slug]) }}">Projeyi incele <x-heroicon-o-arrow-up-right/></a>
        </div>
    </div>
    <nav class="studio-stage-rail" aria-label="Örnek projeler">
        @foreach ($staged as $project)
            @php([$color, $kind, $image, $prompt, $choices] = $scenes[$project->slug])
            <a href="{{ route('studio.case', ['projectSlug' => $project->slug]) }}"
               data-scene="{{ $project->slug }}" data-accent="{{ $color }}"
               data-kind="{{ $kind }}" data-image="/studio/{{ $image }}.webp"
               data-prompt="{{ $prompt }}" data-choices="{{ json_encode($choices, JSON_UNESCAPED_UNICODE) }}"
               @if ($loop->first) aria-current="true" @endif>
                <span>{{ $project->title }}</span>
                <x-heroicon-o-arrow-up-right/>
            </a>
        @endforeach
    </nav>
</div>
