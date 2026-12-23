<section class="orbit-process" id="surec">
    <div class="orbit-wrap orbit-split">
        <div>
            <p class="orbit-label"><span></span>Çalışma şeklimiz</p>
            <h2>{{ $copy('references_section_title') }}</h2>
            <p>{{ $copy('references_section_description') }}</p>
        </div>
        <div>
            @foreach ([
                'İhtiyacı anlıyoruz' => 'İşinizi dinliyor, kullanıcıların en çok zorlandığı adımı buluyoruz. İlk sürümün kapsamını ve teslim planını birlikte netleştiriyoruz.',
                'Prototipi birlikte deniyoruz' => 'Önce en önemli ekranları tıklanabilir bir prototipte birleştiriyoruz. Sizin ve ekibinizin görüşleriyle akışı sadeleştiriyoruz.',
                'Geliştiriyor ve test ediyoruz' => 'Arayüzü, verileri ve entegrasyonları bir araya getiriyoruz. Telefon ve masaüstünde gerçek kullanım senaryolarını deniyoruz.',
                'Yayına alıp destek veriyoruz' => 'Sitenizi veya uygulamanızı yayımlıyor, ekibinize yönetim panelini gösteriyoruz. Sonraki taleplerinizi panel üzerinden takip ediyoruz.',
            ] as $title => $body)
                <details name="steps" @if ($loop->first) open @endif>
                    <summary><span>0{{ $loop->iteration }}</span>{{ $title }} <x-heroicon-o-plus class="orbit-toggle"/></summary>
                    <p>{{ $body }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>
