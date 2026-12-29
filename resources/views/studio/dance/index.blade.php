@php
    use App\Support\DanceSchool;
    $courses = collect($school['programs'])->where('active', true)->values();
    $groups = array_intersect_key(DanceSchool::GROUPS, array_flip($courses->pluck('group')->all()));
    $activities = DanceSchool::activities($school);
    $banner = DanceSchool::image($school['hero'] ?? null) ?: '/studio/pekcan/sahne.webp';
    $tel = fn ($number) => preg_replace('/[^0-9+]/', '', $number);
@endphp
<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="robots" content="noindex,nofollow,noarchive">
    <meta name="theme-color" content="#23111a">
    <title>{{ $school['name'] }} {{ $school['school'] }} | MoonPik Tasarım Demosu</title>
    <meta name="description" content="{{ $school['intro'] }}">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="tr_TR">
    <meta property="og:title" content="{{ $school['name'] }} {{ $school['school'] }}">
    <meta property="og:description" content="{{ $school['intro'] }}">
    <meta property="og:image" content="{{ url($banner) }}">
    <meta property="og:url" content="{{ route('demo.dance') }}">
    <meta property="og:site_name" content="MoonPik Tasarım Demosu">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" href="/studio/pekcan/mark.svg" type="image/svg+xml">
    <link rel="preload" href="{{ $banner }}" as="image">
    <link rel="stylesheet" href="{{ \App\Support\SiteQuality::versionedAsset('studio/pekcan/dance.css') }}">
    <script defer src="{{ \App\Support\SiteQuality::versionedAsset('studio/pekcan/dance.js') }}"></script>
    @include('site.motion')
</head>
<body id="baslangic">
<svg aria-hidden="true" width="0" height="0" style="position:absolute" xmlns="http://www.w3.org/2000/svg">
    <symbol id="arrow" viewBox="0 0 24 24"><path d="M3 12h17m-7-7 7 7-7 7"/></symbol>
    <symbol id="slant" viewBox="0 0 24 24"><path d="M5 19 19 5M6 5h13v13"/></symbol>
    <symbol id="close" viewBox="0 0 24 24"><path d="m5 5 14 14M5 19 19 5"/></symbol>
    <symbol id="chevron" viewBox="0 0 24 24"><path d="m4 8 8 8 8-8"/></symbol>
    <symbol id="picture" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="9" cy="9" r="1.6"/><path d="m4 19 6-6 3 3 4-5 4 5"/></symbol>
    <symbol id="pin" viewBox="0 0 24 24"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></symbol>
    <symbol id="phone" viewBox="0 0 24 24"><path d="M4 3h4l2 5-2 2q1.7 4.2 6 6l2-2 5 2v4q0 2-3 1C10 20 4 14 3 6q0-3 1-3Z"/></symbol>
</svg>
<a class="skip" href="#egitimler">Eğitimlere geç</a>
<header class="top">
    <div class="wrap nav">
        <a class="identity" href="#baslangic">
            <img src="/studio/pekcan/mark.svg" alt="" width="48" height="58">
            <span>{{ $school['name'] }}<small>{{ $school['school'] }}</small></span>
        </a>
        <nav id="main-nav" aria-label="Ana menü">
            @foreach(DanceSchool::navigation($school) as $section=>$title)
            @if($section === 'okulumuz')
            <div class="navgroup">
                <button aria-expanded="false" aria-controls="school-nav">{{ $title }} <svg><use href="#chevron"/></svg></button>
                <div id="school-nav" hidden>
                    <a href="#okulumuz">Hakkımızda</a>
                    <button data-detail="bio">Gülüm Pekcan kimdir?</button>
                    @if($school['notices'])<a href="#haberler">Bizden haberler</a>@endif
                    @if($school['faq'])<a href="#sorular">Sık sorulanlar</a>@endif
                </div>
            </div>
            @elseif($section === 'egitimler')
            <div class="navgroup">
                <button aria-expanded="false" aria-controls="class-nav">{{ $title }} <svg><use href="#chevron"/></svg></button>
                <div id="class-nav" hidden>
                    <a href="#egitimler">Tüm eğitimler</a>
                    <button data-detail="training">Bale eğitimi · MEB ve RAD</button>
                    @foreach ($courses as $key=>$course)
                        <button data-open-course="{{ $key }}">{{ $course['title'] }}</button>
                    @endforeach
                    @if ($activities)<a href="#atolyeler">Dans ve pilates</a>@endif
                </div>
            </div>
            @else
                <a href="#{{ $section }}">{{ $title }}</a>
            @endif
            @endforeach
        </nav>
        <div class="tools">
            <button class="btn wine" data-request="info">Bilgi al <svg><use href="#slant"/></svg></button>
            <button id="toggle" class="circle" aria-expanded="false" aria-controls="main-nav" aria-label="Menüyü aç"><i></i><i></i></button>
        </div>
    </div>
</header>
<main>
    <section class="hero" aria-labelledby="headline">
        <img class="cover" src="{{ $banner }}" alt="" fetchpriority="high" width="1838" height="856">
        <div class="wrap hero-inner">
            <div class="intro">
                <div class="over"><span></span>{{ $school['season'] }} eğitim dönemi</div>
                <h1 id="headline">{{ $school['heading'] }}<em>{{ $school['emphasis'] }}</em></h1>
                <p>{{ $school['intro'] }}</p>
                <div class="buttons">
                    <a class="btn blush" href="#egitimler">Eğitimleri keşfet <svg><use href="#arrow"/></svg></a>
                    <button class="quiet" data-info>Sınıfımı bul <svg><use href="#slant"/></svg></button>
                </div>
            </div>
            <div class="hero-bottom">
                <span><svg><use href="#pin"/></svg>{{ $school['place'] }}</span>
                @if($school['gallery'])<button class="open-gallery" data-gallery="0"><svg><use href="#picture"/></svg>Galeriyi aç</button>@endif
            </div>
        </div>
    </section>
    <section class="wrap block classes" id="egitimler">
        <div class="section-title">
            <div><div class="over"><span></span>Yaşa ve seviyeye göre</div><h2>Eğitimlerimiz</h2></div>
            <div class="filters" role="group" aria-label="Eğitimleri filtrele">
                <button aria-pressed="true" data-filter="all">Tümü</button>
                @foreach ($groups as $key=>$label)
                    <button data-filter="{{ $key }}" aria-pressed="false">{{ $label }}</button>
                @endforeach
            </div>
        </div>
        <p class="sr" id="filter-status" aria-live="polite"></p>
        <div class="cards">
            @foreach($courses as $key=>$course)
                <article data-group="{{ $course['group'] }}">
                    <button class="card" data-course="{{ $key }}" aria-label="{{ $course['title'] }} ayrıntılarını aç">
                        <span class="crop">@include('studio.dance.photo',['item'=>$course])</span>
                        <span class="card-caption">
                            <span class="age">{{ $course['badge'] }}</span>
                            <span class="course-name">{{ $course['title'] }}</span>
                            <span class="summary">{{ $course['summary'] }}</span>
                            <span class="circle"><svg><use href="#slant"/></svg></span>
                        </span>
                    </button>
                    <template id="course-{{ $key }}">
                        @include('studio.dance.photo',['item'=>$course])
                        <div class="inside">
                            <div class="over">{{ $course['badge'] }}</div>
                            <h2>{{ $course['title'] }}</h2><p>{{ $course['details'] }}</p>
                            <div class="buttons">
                                <button class="btn wine" data-request="info" data-program="{{ $course['title'] }}">Bilgi al <svg><use href="#arrow"/></svg></button>
                                <button class="quiet" data-request="quote" data-program="{{ $course['title'] }}">Ücret teklifi iste</button>
                            </div>
                        </div>
                    </template>
                </article>
            @endforeach
        </div>
        <div class="more-buttons">
            <button class="quiet" data-detail="training">Bale eğitimi ve sertifikalar <svg><use href="#slant"/></svg></button>
            <button class="btn wine" data-request="quote">Ücret teklifi iste <svg><use href="#arrow"/></svg></button>
        </div>
        @if ($activities)
            <div id="atolyeler">
                <h3>Dans ve pilates atölyeleri</h3>
                <p>Bu atölyeler geçmiş dönemlerde düzenlendi. Yeni tarihleri sormak için ilgilendiğiniz atölyeyi seçin.</p>
                <div class="filters">
                    @foreach ($activities as $activity)
                        <button data-request="info" data-program="{{ $activity }}">{{ $activity }} <svg><use href="#slant"/></svg></button>
                    @endforeach
                </div>
            </div>
        @endif
    </section>
    <section class="about" id="okulumuz">
        <div class="wrap block two">
            <div class="about-art">
                @include('studio.dance.photo',['item'=>['photo'=>'shoes','image'=>$school['aboutImage'] ?? null,'caption'=>$school['name']]])
            </div>
            <div class="copy">
                <div class="over"><span></span>Okulumuz</div>
                <h2>{{ $school['historyTitle'] }}</h2>
                <p>{{ $school['history'] }}</p><p>{{ $school['approach'] }}</p>
                <button class="quiet" data-detail="bio">Gülüm Pekcan’ı tanıyın <svg><use href="#slant"/></svg></button>
            </div>
        </div>
    </section>
    @if($school['gallery'])
    <section id="galeri" class="block wrap">
        <div class="section-title">
            <div><div class="over"><span></span>Galeri</div><h2>Stüdyodan sahneye</h2></div>
            <div class="buttons"><button class="circle back" data-scroll="-1" aria-label="Önceki fotoğraflar"><svg><use href="#arrow"/></svg></button><button class="circle" data-scroll="1" aria-label="Sonraki fotoğraflar"><svg><use href="#arrow"/></svg></button></div>
        </div>
        <div class="gallery">
            @foreach ($school['gallery'] as $n=>$picture)
                <button data-gallery="{{ $n }}" aria-label="{{ $picture['caption'] }} fotoğrafını büyüt">
                    @include('studio.dance.photo',['item'=>$picture])
                    <span>{{ $picture['caption'] }}</span>
                </button>
            @endforeach
        </div>
        <small class="note">Tasarım demosundaki hazır görseller temsilidir.</small>
    </section>
    @endif
    @if ($school['notices'])
    <section id="haberler" class="wrap block news">
        <div class="over"><span></span>Okul gündemi</div>
        <h2>Bizden haberler</h2>
        <div class="notices">
            @foreach ($school['notices'] as $i=>$story)
                <button data-detail="notice-{{ $i }}">
                    <small>{{ str_pad($i+1, 2, '0', STR_PAD_LEFT) }}</small>
                    <strong>{{ $story['title'] }}</strong>
                    <span>{{ \Illuminate\Support\Str::words(preg_split('/(?<=[.!?])\s+/u', trim($story['text']), 2)[0], 25, '…') }}</span>
                    <svg><use href="#slant"/></svg>
                </button>
                <template id="notice-{{ $i }}">
                    <div class="inside story"><div class="over">Bizden haberler</div><h2>{{ $story['title'] }}</h2>
                        <p>{{ $story['text'] }}</p><button class="btn wine" data-request="info">Bilgi al <svg><use href="#arrow"/></svg></button>
                    </div>
                </template>
            @endforeach
        </div>
    </section>
    @endif
    @if($school['faq'])
    <section class="wrap block two faq" id="sorular">
        <div><div class="over"><span></span>Başlamadan önce</div><h2>Sık sorulanlar</h2></div>
        <div>@foreach($school['faq'] as $row)
            <details name="questions"><summary>{{ $row['question'] }}<svg><use href="#chevron"/></svg></summary><p>{{ $row['answer'] }}</p></details>
        @endforeach</div>
    </section>
    @endif
    <section class="requests" id="talepler">
        <div class="wrap">
            <div><div class="over"><span></span>{{ $school['season'] }}</div><h2>Sizi dinleyelim</h2></div>
            <div class="buttons">
                <button class="btn wine" data-request="visit">Ön kayıt <svg><use href="#arrow"/></svg></button>
                <button class="btn outline" data-request="quote">Ücret teklifi</button>
                <button class="btn outline" data-request="call">Sizi arayalım</button>
            </div>
        </div>
    </section>
</main>
<footer id="iletisim">
    <div class="wrap block">
        <div class="two">
            <div><div class="over"><span></span>İletişim</div><h2>{{ $school['name'] }}<em>{{ $school['school'] }}</em></h2></div>
            <div class="contact">
                <a href="https://www.google.com/maps/search/?api=1&amp;query={{ rawurlencode($school['address']) }}" target="_blank" rel="noopener noreferrer"><svg><use href="#pin"/></svg>{{ $school['address'] }} <svg><use href="#slant"/></svg></a>
                <div><svg><use href="#phone"/></svg><a href="tel:{{ $tel($school['phone']) }}">{{ $school['phone'] }}</a>@if(!empty($school['secondPhone']))<a href="tel:{{ $tel($school['secondPhone']) }}">{{ $school['secondPhone'] }}</a>@endif<a href="tel:{{ $tel($school['mobile']) }}">{{ $school['mobile'] }}</a></div>
                <a href="mailto:{{ $school['email'] }}">{{ $school['email'] }} <svg><use href="#slant"/></svg></a>
                @if(!empty($school['facebook']))<a target="_blank" rel="noopener noreferrer" href="https://www.facebook.com/{{ $school['facebook'] }}/">Facebook <svg><use href="#slant"/></svg></a>@endif
                @if(!empty($school['instagram']))<a target="_blank" rel="noopener noreferrer" href="https://www.instagram.com/{{ $school['instagram'] }}/">Instagram <svg><use href="#slant"/></svg></a>@endif
            </div>
        </div>
        <div class="footbuttons">
            <button class="btn blush" data-request="message">İletişim formu <svg><use href="#arrow"/></svg></button>
            <button class="quiet" data-request="call">Sizi arayalım</button>
            <button class="quiet" data-detail="map">Haritada göster</button>
        </div>
        <div class="credits"><span>MoonPik tasarım demosu · Görseller temsilidir. Resmî kayıt alınmaz.</span>
            <a href="#baslangic">Yukarı dön <svg><use href="#slant"/></svg></a>
        </div>
    </div>
</footer>
<template id="bio">
    <div class="inside story">
        <div class="over">Genel sanat yönetmeni</div>
        <h2>{{ $school['bioTitle'] }}</h2><p>{{ $school['bio'] }}</p>
        @if($school['awards'])
            <h3>Seçili ödüller</h3>
            <ul>@foreach(explode("\n",$school['awards']) as $award)<li>{{ $award }}</li>@endforeach</ul>
        @endif
    </div>
</template>
<template id="training">
    <div class="inside story">
        <div class="over">Bale eğitimi</div>
        <h2>MEB ve RAD programları</h2>
        <p>{{ $school['training'] }}</p>
        <button class="btn wine" data-request="info">Bilgi al <svg><use href="#arrow"/></svg></button>
    </div>
</template>
<template id="map">
    <div class="inside"><h2>Okulun konumu</h2><p>{{ $school['address'] }}</p>
        <iframe title="Okul konumu" loading="lazy" referrerpolicy="no-referrer" src="https://maps.google.com/maps?q={{ rawurlencode($school['address']) }}&amp;output=embed"></iframe>
    </div>
</template>
@include('studio.dance.request')
<dialog id="viewer" aria-label="Eğitim ayrıntıları"><button class="circle close" data-close aria-label="Kapat"><svg><use href="#close"/></svg></button><div id="view-content"></div></dialog>
<dialog id="info" aria-labelledby="info-title">
    <button class="circle close" data-close aria-label="Kapat"><svg><use href="#close"/></svg></button>
    <div class="inside">
        <div class="over"><span></span>Program rehberi</div>
        <h2 id="info-title">Sınıfınızı bulun</h2>
        <label for="level">Hangi grup size uygun?</label>
        <select id="level">@foreach ($groups as $key=>$label)<option value="{{ $key }}">{{ $label }}</option>@endforeach</select>
        <label for="choice">İlgilendiğiniz eğitim</label>
        <select id="choice">@foreach($courses as $key=>$course)<option value="{{ $key }}" data-match="{{ $course['group'] }}">{{ $course['title'] }}</option>@endforeach</select>
        <div class="answer" aria-live="polite"><strong></strong><p></p></div>
        <div class="buttons">
            <button class="btn wine" data-request="visit" data-selected>Ön kayıt formu <svg><use href="#arrow"/></svg></button>
            <button class="quiet" data-request="quote" data-selected>Ücret teklifi iste</button>
        </div>
    </div>
</dialog>
<dialog id="lightbox" aria-label="Fotoğraf galerisi">
    <button class="circle close" data-close aria-label="Kapat"><svg><use href="#close"/></svg></button>
    <div id="light-photo"></div>
    <div class="light-controls">
        <button class="circle back" data-move="-1" aria-label="Önceki fotoğraf"><svg><use href="#arrow"/></svg></button>
        <span aria-live="polite"></span>
        <button class="circle" data-move="1" aria-label="Sonraki fotoğraf"><svg><use href="#arrow"/></svg></button>
    </div>
</dialog>
</body></html>
