<section class="orbit-lab" id="yapay-zeka">
    <div class="orbit-wrap orbit-lab-inner">
        <div class="orbit-core" aria-hidden="true"><canvas width="640" height="640"></canvas></div>
        <div>
            <p class="orbit-label"><span></span>Uygulamalı yapay zekâ</p>
            <h2>Tekrarlayan işleri azaltın.</h2>
            <p class="orbit-desc">{{ $intelligence->short_description }}</p>
            <div class="orbit-scenes">
                @foreach ([
                    'Destek' => '“Siparişim nerede?” sorusunu ilgili kargo kaydıyla eşleştirir, temsilcinin kontrolüne bir yanıt taslağı sunar.',
                    'Satış' => 'Görüşme notlarından ürünleri ve teslim beklentisini çıkarır. Eksik bilgileri işaretleyip satış ekibine takip listesi hazırlar.',
                    'Bilgi arama' => 'Ekibin izinli belgelerinde arama yapar. Yanıtın dayandığı bölümü gösterir, kaynak bulamadığı soruları uzmana aktarır.',
                ] as $title => $example)
                    <details name="examples" @if ($loop->first) open @endif>
                        <summary>{{ $title }} <x-heroicon-o-plus class="orbit-toggle"/></summary>
                        <p>{{ $example }}</p>
                    </details>
                @endforeach
            </div>
            <a href="{{ url('/servis/'.$intelligence->slug) }}" class="orbit-open">Yapay zekâ çözümlerini inceleyin <x-heroicon-o-arrow-up-right/></a>
        </div>
    </div>
</section>
