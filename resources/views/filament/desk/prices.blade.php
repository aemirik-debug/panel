@use('App\Support\DeskPrices')
<p>Fiyatı düzenlemek için kaydı seçin. Kayıt yayındaysa yeni fiyat hemen görünür. Diğer bilgiler değişmez.</p>
@if ($rowId)
    <form class="desk-box" wire:submit="savePrice">
        <h2>{{ $priceRow->name ?? $priceRow->title }}</h2>
        <p>Mevcut fiyat · {{ DeskPrices::price($priceRow) ?? 'Belirtilmedi' }}</p>
        <label>Yeni fiyat (TL)<input type="text" inputmode="decimal" wire:model="amount" maxlength="14" required placeholder="Örneğin 1250,50"></label>
        <div class="desk-row"><button type="submit" class="desk-btn" wire:loading.attr="disabled">Fiyatı kaydet</button>
            <button class="desk-link" type="button" wire:click="cancelPrice">Vazgeç</button></div>
    </form>
@else
    <div class="desk-split">
        <label>Kategori<select wire:model.live="group">@foreach (DeskPrices::groups() as $value=>$label)<option value="{{ $value }}">{{ $label }}</option>@endforeach</select></label>
        <label>Ara<input type="search" wire:model.live.debounce.300ms="queryText" maxlength="100" placeholder="Adıyla arayın"></label>
    </div>
    <div class="desk-list">
    @forelse ($rows as $r)
        <button type="button" class="desk-line-item" wire:key="price-{{ $group }}-{{ $r->id }}" wire:click="editPrice({{ $r->id }})">
            <span><b>{{ $r->name ?? $r->title }}</b><small>{{ DeskPrices::price($r) === null ? 'Fiyat yok' : DeskPrices::price($r).' TL' }}</small></span>
            <span class="desk-pill">Düzenle</span>
        </button>
    @empty
        <div class="desk-box">Bu kategoride uygun kayıt yok. Önce ilgili bölümden bir kayıt ekleyin.</div>
    @endforelse
    {{ $rows->links() }}
    </div>
@endif
