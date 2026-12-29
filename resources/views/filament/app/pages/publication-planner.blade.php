<x-filament-panels::page>
    <style>
        .pc{--border:#dde3ed;--muted:#556379;--surface:#fff;--accent:#4338ca;--tint:#eef2ff;font-size:14px}
        .dark .pc{--border:#374151;--muted:#b9c3d5;--surface:#18181b;--accent:#b5bafe;--tint:#2b284b;color:#f3f4f6;color-scheme:dark}
        .pc .row,.pc .bar{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
        .pc .bar{justify-content:space-between}
        .pc .split{display:grid;grid-template-columns:minmax(0,1.2fr) minmax(310px,1fr);gap:20px;align-items:start;margin-top:18px}
        .pc section{background:var(--surface);padding:20px;border:1px solid var(--border);border-radius:16px;min-width:0}
        .pc button,.pc input,.pc select{border:1px solid var(--border);border-radius:9px;font:inherit;background:var(--surface);color:inherit;padding:9px 12px;min-width:0;max-width:100%}
        .pc button{cursor:pointer;font-weight:600}
        .pc button:hover,.pc button[aria-pressed=true]{background:var(--tint);color:var(--accent);border-color:var(--accent)}
        .pc button.primary{color:white;background:#4338ca;border-color:#4338ca}
        .pc button:disabled{opacity:.5;cursor:default}
        .pc .line{padding:14px 0;border-bottom:1px solid var(--border);overflow-wrap:anywhere}
        .pc .grow{flex:1 1 155px;min-width:0}
        .pc .sub,.pc small{color:var(--muted);line-height:1.6;font-size:13px}
        .pc small{display:block}
        .pc label{display:grid;gap:6px;font-weight:550;margin-top:14px}
        .pc h2{font-size:18px;font-weight:650}
        .pc time,.pc .count{color:var(--accent);font-weight:650;font-variant-numeric:tabular-nums}
        .pc .stack{margin-top:16px}
        .pc .note{background:var(--tint);border-radius:12px;padding:14px}
        .pc .err{margin:12px 0;color:#b91c1c;background:#fef2f2;padding:12px;border-radius:8px}
        .pc .mini button{padding:5px 9px}
        @media(max-width:1020px){.pc .split{grid-template-columns:1fr}.pc section{padding:14px}}
        @media(max-width:740px){.pc button,.pc select,.pc input{min-height:44px;font-size:16px}.pc .split{grid-template-columns:minmax(0,1fr)}.pc section{padding:14px}.pc .grow{min-width:0}.pc .bar{align-items:stretch}}
    </style>
    <div class="pc">
        <div class="bar">
            <div class="row" aria-label="Yayın durumu">
                @foreach (['draft'=>'Taslaklar','scheduled'=>'Planlananlar','live'=>'Yayında'] as $value => $label)
                    <button type="button" wire:click="$set('state','{{ $value }}')" aria-pressed="{{ $state === $value ? 'true' : 'false' }}">{{ $label }}</button>
                @endforeach
            </div>
            <span class="sub">Türkiye saati · Bu sitenin yayınları</span>
        </div>
        @if ($errors->any())<div class="err" role="alert">{{ $errors->first() }}</div>@endif
        <div @class(['split' => $state === 'draft', 'stack' => $state !== 'draft'])>
            <section>
                <div class="row">
                    <input type="search" aria-label="Başlık ara" placeholder="Başlık ara" class="grow" wire:model.live.debounce.350ms="searchTerm">
                    <select class="grow" wire:model.live="kind" aria-label="İçerik türü">
                        <option value="">Tüm içerikler</option>
                        @foreach ($types as $id => $type)<option value="{{ $id }}">{{ $type[2] }}</option>@endforeach
                    </select>
                </div>
                <div class="bar stack"><strong>{{ $records->total() }} içerik</strong>
                    <button type="button" wire:click="$refresh">Yenile</button>
                </div>
                @forelse ($records as $record)
                    @php
                        $key = $record->kind.':'.$record->id;
                        $date = $record->published_at ? \Carbon\CarbonImmutable::parse($record->published_at, 'UTC')->timezone('Europe/Istanbul') : null;
                    @endphp
                    <div wire:key="pc-{{ $state }}-{{ $key }}" class="line">
                        <div class="bar">
                            <div class="grow">
                                <small>{{ $types[$record->kind][2] }}</small>
                                <strong>{{ $record->heading }}</strong>
                            </div>
                            @if ($state === 'draft')
                                <button type="button" wire:click="selectItem('{{ $key }}')" aria-pressed="{{ isset($queue[$key]) ? 'true' : 'false' }}">{{ isset($queue[$key]) ? '✓ Sırada' : '+ Ekle' }}</button>
                            @else
                                <time>{{ $date?->format('d.m.Y · H:i') ?? 'Yayında' }}</time>
                                @if ($state === 'scheduled')<button type="button" wire:click="editTime('{{ $key }}')">Düzenle</button>@endif
                            @endif
                        </div>
                        @if ($state === 'scheduled' && ($editing[0] ?? null) === $key)
                            <div class="row note stack">
                                <input type="datetime-local" aria-label="Yeni yayın zamanı" wire:model="moveTo">
                                <button class="primary" type="button" wire:click="changeTime">Saati kaydet</button>
                                <button type="button" wire:click="changeTime(true)" wire:confirm="Plan iptal edilsin ve içerik taslağa dönsün mü?">Taslağa al</button>
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="sub stack">{{ $state === 'draft' ? 'Taslak bulunamadı. İlgili içerik ekranında yazıyı taslak olarak kaydedin.' : 'Bu görünümde içerik bulunamadı.' }}</p>
                @endforelse
                @if ($records->hasPages())
                    <div class="bar stack">
                        <button type="button" wire:click="previousPage" @disabled($records->onFirstPage())>Önceki</button>
                        {{ $records->currentPage() }} / {{ $records->lastPage() }}
                        <button type="button" wire:click="nextPage" @disabled(! $records->hasMorePages())>Sonraki</button>
                    </div>
                @endif
            </section>
            @if ($state === 'draft')
                <section>
                    <div class="bar">
                        <h2>Yayın sırası <span class="count">· {{ count($queue) }}</span></h2>
                        @if ($queue)<button type="button" wire:click="clearQueue">Temizle</button>@endif
                    </div>
                    <p class="sub">Taslakları istediğiniz sırayla ekleyin. Her içerik bir kez yayımlanır.</p>
                    <label>İlk gün<input type="date" wire:model.live="startDate" min="{{ now('Europe/Istanbul')->toDateString() }}"></label>
                    <label>Her gün hangi saatlerde?<input wire:model.live.debounce.300ms="times" placeholder="09:00, 15:00"></label>
                    <div class="row mini stack">
                        @foreach (['09:00', '09:00, 15:00', '09:00, 13:00, 18:00'] as $value)
                            <button type="button" wire:click="$set('times','{{ $value }}')">Günde {{ $loop->iteration }}</button>
                        @endforeach
                    </div>
                    <p class="sub stack">İstediğiniz kadar saati virgülle ayırın. Geçmiş ve dolu saatler atlanır. Sıra bitince yayınlar durur.</p>
                    @foreach ($queue as $key => $heading)
                        <div class="bar line mini" wire:key="order-{{ $key }}">
                            <div class="grow">
                                @if (isset($plan[$loop->index]))<time>{{ \Carbon\CarbonImmutable::parse($plan[$loop->index]['time'])->format('d.m.Y · H:i') }}</time><br>@endif
                                {{ $loop->iteration }}. {{ $heading }}
                            </div>
                            <div class="row">
                                <button type="button" aria-label="Yukarı taşı" wire:click="shiftItem('{{ $key }}',-1)" @disabled($loop->first)>↑</button>
                                <button type="button" aria-label="Aşağı taşı" wire:click="shiftItem('{{ $key }}',1)" @disabled($loop->last)>↓</button>
                                <button type="button" aria-label="Sıradan çıkar" wire:click="selectItem('{{ $key }}')">×</button>
                            </div>
                        </div>
                    @endforeach
                    <div class="stack row">
                        <button type="button" wire:click="previewPlan" @disabled(! $queue)>Dağılımı önizle</button>
                        @if ($plan)<button type="button" class="primary" wire:click="savePlan" wire:loading.attr="disabled">{{ count($plan) }} içeriği planla</button>@endif
                    </div>
                </section>
            @endif
        </div>
    </div>
</x-filament-panels::page>
