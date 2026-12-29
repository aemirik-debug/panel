<x-filament-panels::page>
    @if ($this instanceof \App\Filament\App\Pages\SectorModule)
        <div class="desk desk-section">
            @php
                $meta = \App\Support\SectorCatalog::MODULES[$this->module];
                $required = collect($meta['fields'])->filter(fn ($field) => $field[2] ?? false)->pluck(0);
            @endphp
            <details>
                <summary>Bu bölümü nasıl kullanırım?</summary>
                <p>“{{ $meta['singular'] }} ekle” ile başlayın. Başlığı yazın. Mevcut bir kayıt için Düzenle’ye dokunun.</p>
                @if($required->count())<p>Ayrıntılar ve dosyalar bölümünde zorunlu bilgiler · {{ $required->join(', ') }}</p>@endif
                @if($this->module==='news')<p>Yayın türünü Manşet, Son dakika, Haber veya Köşe yazısı olarak seçin.</p>@endif
                @if($meta['publicationConsent'] ?? false)<p>Yayın izni doğrulanmayan içeriği taslakta bırakın.</p>@endif
                <p>Kapak ve sıra bölümünü kontrol edin. Önizleme ile metni okuyup yayın seçeneğini kaydedin.</p>
            </details>
            @if(\App\Support\DeskUndo::available())
                <button class="desk-link" type="button" wire:click="undoLast" wire:confirm="Son değişiklik geri alınacak. Yeni bir yayınsa taslağa dönecek. Devam edilsin mi?">Geri al · {{ \App\Support\DeskUndo::label() }}</button>
            @endif
        </div>
    @endif
    <div class="desk-table">{{ $this->table }}</div>
</x-filament-panels::page>
