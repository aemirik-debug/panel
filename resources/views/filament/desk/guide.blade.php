@php
    $steps = [
        'info'=>['İşletme bilgilerinizi açın.','Telefonu veya adresi düzeltin. WhatsApp için ayrıca numara girin.','Bilgileri kaydedin, Siteyi aç ile kontrol edin.'],
        'new'=>['Fotoğraf veya video seçin. Sadece metin de paylaşabilirsiniz.','Başlık yazın veya kısa notla taslak hazırlayın.','Yayın zamanını seçip önizleyin. Son düğme ile onaylayın.'],
        'inbox'=>['Yeni talebi açıp iletişim bilgilerini kontrol edin.','Görüşme durumunu seçin ve notunuzu ekleyin.','Takibi kaydedin. Randevu onayı için başvuru bağlantısını kullanın.'],
        'prices'=>['Fiyatlarım ekranında kategori seçin.','Ürünü veya hizmeti bulup Düzenle düğmesine dokunun.','Yeni fiyatı girin ve kaydedin. Yayında olan kayıt anında güncellenir.'],
        'plan'=>['Önce içerikleri taslak olarak kaydedin.','Takvimde taslakları sıraya ekleyip gün ve saat seçin.','Dağılımı önizleyin, uygunsa planı onaylayın.'],
        'news'=>['Haberlerim bölümünde yeni haber açın.','Yayın türünden Manşet, Son dakika veya Köşe yazısı seçin.','Görselinizi ekleyip yayın zamanını seçin ve kaydedin.'],
        'feed'=>['Paylaşımlarınızdan birini bulun.','Düzenle ile açıp Taslak seçerseniz siteden kalkar.','Önizleyip onaylayın. Yeni bir işlemden önce 15 dakika içinde geri alabilirsiniz.'],
    ];
@endphp
<p>Yapmak istediğiniz işi seçin. Adımları tek tek izleyip ilgili ekrana geçebilirsiniz.</p>
@foreach ($cards as $key=>$item)
    <details class="desk-box" x-data="{n:0}">
        <summary>{{ $item['label'] }}</summary>
        @if (isset($steps[$key]))
            @foreach ($steps[$key] as $i=>$step)
                <div x-show="n==={{ $i }}" x-transition.opacity><small>ADIM {{ $i+1 }} / 3</small><p>{{ $step }}</p></div>
            @endforeach
            <div class="desk-row">
                <button class="desk-link" x-show="n>0" x-on:click="n--">Geri</button>
                <button class="desk-secondary" x-show="n<2" x-on:click="n++">Sonraki adım</button>
            </div>
        @elseif(isset(\App\Support\SectorCatalog::MODULES[$key]))
            @php($meta = \App\Support\SectorCatalog::MODULES[$key])
            <p>Yeni kayıt için “{{ $meta['singular'] }} ekle” düğmesine, mevcut kayıt için Düzenle’ye dokunun.</p>
            @if($meta['fields'])<p>Ayrıntılarda {{ collect($meta['fields'])->pluck(0)->take(3)->join(', ') }} alanlarını kontrol edin.</p>@endif
            <p>Metni önizleyip yayın seçeneğini kaydedin.</p>
        @else
            <p>{{ $item['hint'] }}. İlgili ekranı açın, değiştireceğiniz kaydı seçin ve bilgileri kontrol edip kaydedin.</p>
        @endif
        <a class="desk-btn" href="{{ $item['url'] }}">{{ $item['label'] }} →</a>
    </details>
@endforeach
