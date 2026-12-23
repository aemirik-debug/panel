@if ($actions)
    <section class="mp-block">
        <h2>Hızlı işlemler</h2>
        <div class="mp-shortcuts">
            @foreach ($actions as [$label, $icon, $url])
                <a href="{{ $url }}"><x-dynamic-component :component="'heroicon-o-'.$icon"/>{{ $label }}</a>
            @endforeach
        </div>
    </section>
@endif

<div class="mp-pair">
    <section class="mp-block">
        <header><h2>Son düzenlenen içerikler</h2></header>
        @forelse ($recent as $item)
            <a class="mp-row" href="{{ $item['url'] }}">
                <span class="mp-icon"><x-dynamic-component :component="'heroicon-o-'.$item['icon']"/></span>
                <span class="mp-txt"><strong>{{ $item['title'] }}</strong><small>{{ $item['type'] }} · {{ $item['date']?->format('d.m.Y') }}</small></span>
                <span @class(['mp-tag', 'mp-published' => $item['live']])>{{ $item['live'] ? 'Yayında' : 'Taslak' }}</span>
            </a>
        @empty
            <div class="mp-empty"><x-heroicon-o-document-plus/>@if ($studio)<strong>Henüz düzenleme yapılmadı</strong>Yayındaki başlangıç içeriklerini düzenlemek için Hizmetler veya Referanslar bölümünden panele aktarın.@else<strong>Henüz içerik yok</strong>İlk içeriğinizi eklediğinizde buradan tekrar düzenleyebilirsiniz.@endif</div>
        @endforelse
    </section>

    @if ($steps)
        @php($done = count(array_filter($steps, fn ($step) => $step[1])))
        <section class="mp-block">
            <header><h2>Site kontrol listesi</h2><span class="mp-tag">{{ $done }} / {{ count($steps) }}</span></header>
            <progress aria-label="Tamamlanan adım sayısı" value="{{ $done }}" max="{{ count($steps) }}"></progress>
            @foreach ($steps as [$label, $complete, $url])
                <a class="mp-step" href="{{ $url }}">
                    @if ($complete)
                        <x-heroicon-s-check-circle class="mp-check"/><span class="sr-only">Tamamlandı</span>
                    @else
                        <span class="mp-incomplete" aria-hidden="true"></span><span class="sr-only">Bekliyor</span>
                    @endif
                    {{ $label }} <x-heroicon-o-chevron-right class="mp-arrow"/>
                </a>
            @endforeach
        </section>
    @endif
</div>
@if ($supportUrl)
    <a class="mp-assist" href="{{ $supportUrl }}"><x-heroicon-o-lifebuoy/><strong>Yardıma mı ihtiyacınız var?</strong> <span>Destek taleplerini aç <x-heroicon-o-arrow-right/></span></a>
@endif
