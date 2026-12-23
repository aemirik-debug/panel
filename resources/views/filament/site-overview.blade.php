@if ($steps || $actions)
    <div class="mp-dashboard-columns">
        @if ($steps)
            @php($done = count(array_filter($steps, fn ($step) => $step[1])))
            <section class="mp-block">
                <header><h2>Site kontrol listesi</h2><span class="mp-tag">{{ $done }} / {{ count($steps) }} tamamlandı</span></header>
                <progress aria-label="Tamamlanan kurulum adımları" value="{{ $done }}" max="{{ count($steps) }}"></progress>
                @foreach ($steps as [$label, $complete, $url])
                    <a class="mp-row mp-checklist-row" href="{{ $url }}">
                        @if ($complete)
                            <x-heroicon-s-check-circle class="mp-check"/><span class="sr-only">Tamamlandı</span>
                        @else
                            <span class="mp-incomplete" aria-hidden="true"></span><span class="sr-only">Bekliyor</span>
                        @endif
                        <strong>{{ $label }}</strong> <span class="mp-row-action">{{ $complete ? 'Düzenle' : 'Tamamla' }}</span>
                    </a>
                @endforeach
            </section>
        @endif

        @if ($actions)
            <section class="mp-block">
                <header><h2>Hızlı işlemler</h2></header>
                <div class="mp-shortcuts">
                    @foreach ($actions as [$label, $icon, $url])
                        <a href="{{ $url }}"><x-dynamic-component :component="'heroicon-o-'.$icon"/><span>{{ $label }}</span><x-heroicon-o-chevron-right class="mp-arrow"/></a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endif

<section class="mp-table-section" id="son-duzenlenenler">
    <h2>Son düzenlenenler</h2>
    @if ($recent->isNotEmpty())
        <div class="mp-table-wrap" tabindex="0" role="region" aria-label="Son düzenlenen içerikler tablosu">
            <table class="mp-table">
                <thead><tr><th scope="col">İçerik adı</th><th scope="col">Türü</th><th scope="col">Son düzenleme</th><th scope="col">Yayın durumu</th></tr></thead>
                <tbody>
                    @foreach ($recent as $item)
                        <tr>
                            <th scope="row"><a href="{{ $item['url'] }}">{{ $item['title'] }}</a></th>
                            <td>{{ $item['type'] }}</td>
                            <td>{{ $item['date']?->format('d.m.Y') }}</td>
                            <td><span @class(['mp-tag', 'mp-published' => $item['live']])>{{ $item['status'] ?? ($item['live'] ? 'Yayında' : 'Taslak') }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="mp-block mp-empty"><x-heroicon-o-document-plus/>
            @if ($studio)
                <strong>Henüz düzenleme yapılmadı</strong>Yayındaki başlangıç içeriklerini Hizmetler veya Referanslar bölümünden panele aktarabilirsiniz.
            @else
                <strong>Henüz içerik yok</strong>Eklediğiniz içerikleri buradan düzenleyebilirsiniz.
            @endif
        </div>
    @endif
</section>
