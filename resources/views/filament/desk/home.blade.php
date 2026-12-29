@use('App\Support\DeskMenu')
@use('App\Support\SectorCatalog')
@php
    $cards = DeskMenu::cards();
    $new = DeskMenu::count();
    $report = DeskMenu::measures();
    $today = now('Europe/Istanbul')->toDateString();
    $counts = $report ? \Illuminate\Support\Facades\DB::connection('tenant')->table('desk_metrics')->where('day',$today)->first() : null;
    $group = tenant()->hasModule('repair_services') && !tenant()->hasModule('fleet') ? 'Teknik servis' : (SectorCatalog::PROFILES[tenant()->sectorProfile()]['label'] ?? 'İşletme');
    $guideUrl = DeskMenu::link('rehber');
    $preference = 'desk-intro-'.tenant('id').'-'.auth()->id();
@endphp
<section class="desk desk-home" x-data="moonDesk" data-intro="{{ $preference }}" x-on:desk-speech="q = $event.detail">
    <div class="desk-title">
        <div><div class="desk-kicker">{{ $group }} · Kolay yönetim</div>
            <h1>{{ \App\Filament\PanelIdentity::siteName() }}</h1></div>
        <a class="desk-link" href="{{ url('/yonetim') }}?gorunum=gelismis"><x-heroicon-o-adjustments-horizontal/>Gelişmiş yönetim</a>
    </div>
    <div class="desk-tour" x-show="intro" x-cloak>
        <button class="desk-icon" type="button" x-on:click="done" aria-label="Tanıtımı kapat"><x-heroicon-o-x-mark/></button>
        <small x-text="'İLK ADIMLAR · '+(step+1)+' / 3'"></small>
        <div x-show="step===0"><b>Önce iletişim bilgilerinizi kontrol edin</b>
            <p>Müşterilerinizin size ulaşabilmesi için telefon ve adresinizi doğrulayın.</p>
            @if(isset($cards['info']))<a href="{{ $cards['info']['url'] }}">Bilgilerime git →</a>@else<a href="{{ url('/') }}" target="_blank" rel="noopener">Siteme bak →</a>@endif
        </div>
        <div x-show="step===1"><b>Bir içerik hazırlayın</b>
            <p>Yazınızı önce taslak olarak saklayabilirsiniz. Yayın saatleri Türkiye saatidir.</p>
            @if(isset($cards['new']))<a href="{{ $cards['new']['url'] }}">İlk paylaşımı hazırla →</a>@else<a href="{{ $guideUrl }}">İçerik rehberi →</a>@endif
        </div>
        <div x-show="step===2"><b>{{ isset($cards['inbox']) ? 'Müşterilerinizi takip edin' : 'Aradığınız işlemi bulun' }}</b>
            <p>{{ isset($cards['inbox']) ? 'Formlardan gelen talepleri açın, görüşme durumunu seçin ve kaydedin.' : 'Bir işlem yazın veya sesle arayın. Tüm araçlara gelişmiş yönetimden de ulaşabilirsiniz.' }}</p>
            @if(isset($cards['inbox']))<a href="{{ $cards['inbox']['url'] }}">Taleplere git →</a>@endif
        </div>
        <div class="desk-row"><button class="desk-btn" type="button" x-on:click="step<2 ? step++ : done()" x-text="step===2?'Başlayalım':'Sonraki'"></button>
            <button class="desk-link" type="button" x-on:click="done">Turu geç</button></div>
    </div>
    <div class="desk-search">
        <x-heroicon-o-magnifying-glass/>
        <input x-model="q" type="search" aria-label="İşlem ara" placeholder="Ne yapmak istiyorsunuz?" maxlength="140" x-on:keydown.enter.prevent="firstResult()">
        <button class="desk-icon" type="button" x-on:click="listen($el)" title="Sesle ara" aria-label="Sesle ara"><x-heroicon-o-microphone/></button>
    </div>
    <div role="status" x-text="notice" x-show="notice" class="desk-tip"></div>
    <div class="desk-line"><h2 x-text="q ? 'Arama sonuçları' : 'Sık kullanılanlar'">Sık kullanılanlar</h2>
        <a href="{{ $guideUrl }}" class="desk-link"><x-heroicon-o-question-mark-circle/>Nasıl yapılır?</a>
    </div>
    <div class="desk-grid" x-ref="results">
        @foreach ($cards as $key=>$card)
            <a class="desk-card" href="{{ $card['url'] }}" data-terms="{{ $card['label'].' '.$card['hint'].' '.$card['terms'] }}" data-key="{{ $key }}"
               x-show="q.trim() ? matches($el) : (more || {{ $loop->index < 6 ? 'true':'false' }})">
                <span class="desk-symbol"><x-dynamic-component :component="'heroicon-o-'.$card['icon']"/></span>
                <span><b>{{ $card['label'] }}</b><small>{{ $card['hint'] }}</small></span>
                @if ($key === 'inbox' && $new)<em>{{ $new }} yeni</em>@else<x-heroicon-o-chevron-right/>@endif
            </a>
        @endforeach
    </div>
    <p x-show="q.trim() && !hasResult()" class="desk-tip" x-cloak>Bu işlem bulunamadı. “Telefon”, “fotoğraf” veya “destek” diye arayın.</p>
    @if(count($cards)>6)
        <button class="desk-more" type="button" x-show="!q.trim()" x-on:click="more=!more" x-text="more?'Daha az göster':'Tüm işlemleri göster ({{ count($cards) }})'"></button>
    @endif
    <div class="desk-overview">
        <div class="desk-line"><h2>İşletme özeti</h2><small>{{ now('Europe/Istanbul')->format('d.m.Y') }}</small></div>
        <div class="desk-stats">
            @if(isset($cards['inbox']))<a href="{{ $cards['inbox']['url'] }}?durum=new"><b>{{ $new }}</b>Yeni talepler<small>Tüm tarihler</small></a>@endif
            @if($report)
                <div><b>{{ $counts?->views ?? 0 }}</b>Sayfa görüntüleme<small>Bugün</small></div>
                <div><b>{{ $counts?->calls ?? 0 }}</b>Telefon tıklaması<small>Bugün</small></div>
                <div><b>{{ $counts?->whatsapp ?? 0 }}</b>WhatsApp tıklaması<small>Bugün</small></div>
            @endif
        </div>
        <small>{{ $report ? 'Ziyaret ölçümüne izin verenlerin etkileşimleridir. Tıklama, bir görüşme yapıldığını göstermez.' : 'Bu sitede ziyaret ve tıklama ölçümü kapalı.' }}</small>
    </div>
    <div class="desk-row">
        <button type="button" class="desk-link" x-on:click="step=0; intro=true; window.scrollTo(0,0)">İlk adımları göster</button>
        <a class="desk-link" href="{{ url('/yonetim') }}?gorunum=gelismis">Kurulum listesi ve diğer ayarlar →</a>
    </div>
    <div class="desk-row desk-account">
        <a href="{{ filament()->getProfileUrl() }}" class="desk-link">Hesabım</a>
        <form action="{{ filament()->getLogoutUrl() }}" method="post">@csrf<button type="submit" class="desk-link">Çıkış yap</button></form>
    </div>
    <nav class="desk-dock" aria-label="Hızlı erişim">
        <a href="{{ url('/yonetim') }}"><x-heroicon-o-home/>Başlangıç</a>
        @if(isset($cards['new']))<a href="{{ $cards['new']['url'] }}"><x-heroicon-o-plus-circle/>Paylaş</a>@endif
        @if(isset($cards['inbox']))<a href="{{ $cards['inbox']['url'] }}"><x-heroicon-o-inbox/>Talepler {{ $new ?: '' }}</a>@endif
        <a href="{{ $guideUrl }}"><x-heroicon-o-lifebuoy/>Yardım</a>
    </nav>
</section>
