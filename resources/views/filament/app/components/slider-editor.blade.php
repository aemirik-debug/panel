@php
    $items = $getItems();
    $itemKeys = array_map('strval', array_keys($items));
    $statePath = $getStatePath();
    $add = $getAction($getAddActionName());
    $moveUp = $getAction($getMoveUpActionName());
    $moveDown = $getAction($getMoveDownActionName());
    $remove = $getAction($getDeleteActionName());
    $drag = $getAction($getReorderActionName());
    $images = [];

    foreach ($items as $key => $item) {
        $file = collect($item->getRawState()['image'] ?? [])->first();
        $images[$key] = match (true) {
            $file instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile && $file->isPreviewable() => $file->temporaryUrl(),
            is_string($file) && \App\Support\SiteTheme::canResizeImage($file) => \Illuminate\Support\Facades\Storage::disk('public')->url($file),
            default => null,
        };
    }
@endphp

<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    <div class="mp-slider-editor"
         x-data="{
             selected: @js($itemKeys[0] ?? null),
             get slides() { return $wire.$get(@js($statePath)) ?? {} },
             get current() { return this.slides[this.selected] ?? {} },
             sync() {
                 const keys = Object.keys(this.slides)
                 if (!keys.includes(this.selected)) this.selected = keys[0] ?? null
             },
         }"
         x-on:moonpik-slide-added.window="selected = $event.detail.key"
         x-effect="sync()">
        <section class="mp-editor-card mp-slider-order" aria-label="Slayt sırası">
            <div class="mp-editor-card-heading">
                <h3><x-heroicon-o-queue-list /> Slayt sırası</h3>
                @if ($add->isVisible()) {{ $add }} @endif
            </div>
            <p class="mp-slider-order-status" aria-live="polite"
               x-text="Object.values(slides).filter(slide => slide?.is_active !== false).length + ' yayında'"></p>
            <ol x-sortable
                x-on:end.stop="$wire.mountAction(@js($getReorderActionName()), { items: $event.target.sortable.toArray() }, { schemaComponent: @js($getKey()) })">
                @foreach ($items as $key => $item)
                    @php
                        $row = $item->getRawState();
                        $id = (string) $key;
                        $up = $moveUp(['item' => $key])->disabled($loop->first);
                        $down = $moveDown(['item' => $key])->disabled($loop->last);
                    @endphp
                    <li wire:key="{{ $getKey() }}.queue.{{ $id }}" x-sortable-item="{{ $id }}"
                        x-bind:class="{ 'mp-slide-selected': selected === @js($id) }">
                        @if ($drag->isVisible()) {{ $drag }} @endif
                        <button type="button" class="mp-slide-choose" x-on:click="selected = @js($id)"
                                x-bind:aria-pressed="(selected === @js($id)).toString()">
                            @if ($images[$key])
                                <img src="{{ $images[$key] }}" width="84" height="56" alt="">
                            @else
                                <span class="mp-slide-placeholder"><x-heroicon-o-photo /></span>
                            @endif
                            <span class="mp-slide-summary">
                                <small>Slayt {{ $loop->iteration }} <span class="mp-slide-status"
                                    x-bind:class="{ 'mp-slide-draft': slides[@js($id)]?.is_active === false }"
                                    x-text="slides[@js($id)]?.is_active === false ? 'Taslak' : 'Yayında'"></span></small>
                                <strong x-text="slides[@js($id)]?.title || 'Başlıksız slayt'">{{ $row['title'] ?? 'Başlıksız slayt' }}</strong>
                            </span>
                        </button>
                        <div class="mp-slide-move">{{ $up }} {{ $down }}</div>
                    </li>
                @endforeach
            </ol>
        </section>

        <section class="mp-editor-card mp-slide-stage" aria-label="Canlı slayt önizlemesi">
            <div class="mp-editor-card-heading">
                <h3><x-heroicon-o-eye /> Canlı slayt önizlemesi</h3>
                <span class="mp-slide-status" x-show="selected"
                      x-bind:class="{ 'mp-slide-draft': current.is_active === false }"
                      x-text="current.is_active === false ? 'Taslak' : 'Yayında'"></span>
            </div>
            <div class="mp-slide-art">
                @foreach ($images as $id => $image)
                    @if ($image)
                        <img src="{{ $image }}" alt="" loading="lazy"
                             x-cloak x-show="selected === @js((string) $id)">
                    @endif
                @endforeach
                <div class="mp-slide-copy">
                    <span class="mp-slide-eyebrow" x-cloak x-show="current.eyebrow || current.nav_label"
                          x-text="current.eyebrow || current.nav_label"></span>
                    <h3 x-text="current.title || 'Slayt başlığı'"></h3>
                    <p x-show="current.subtitle" x-text="current.subtitle"></p>
                    <div class="mp-slide-buttons">
                        <span x-cloak x-show="current.button_text" x-text="current.button_text"></span>
                        <span x-cloak x-show="current.secondary_button_text" x-text="current.secondary_button_text"></span>
                    </div>
                </div>
            </div>
        </section>

        @foreach ($items as $key => $item)
            @php
                $id = (string) $key;
                $delete = $remove(['item' => $key])->disabled(count($items) <= 1);
                $hasErrors = collect($errors->keys())->contains(fn (string $path): bool => str_starts_with($path, "$statePath.$key."));
            @endphp
            <section wire:key="{{ $getKey() }}.fields.{{ $id }}" class="mp-editor-card mp-slide-fields"
                     @unless ($hasErrors) x-show="selected === @js($id)" x-cloak @endunless>
                <div class="mp-editor-card-heading">
                    <h3><x-heroicon-o-pencil-square /> Slayt içeriği ve görsel</h3>
                    @if ($delete->isVisible()) {{ $delete }} @endif
                </div>
                {{ $item }}
            </section>
        @endforeach
    </div>
</x-dynamic-component>
