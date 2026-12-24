<x-filament-panels::page>
    <div class="mp-module-workspace">
        <div class="mp-module-toolbar">
            <label>
                <span>İçerik veya modül ara</span>
                <input type="search" wire:model.live.debounce.250ms="search" placeholder="Örn. projeler, rezervasyon veya belgeler" maxlength="100">
            </label>
            <div class="mp-theme-actions">
                @foreach ($quickLinks as $label => $url)
                    <a class="mp-button mp-secondary" href="{{ $url }}">{{ $label }}</a>
                @endforeach
            </div>
        </div>
        @forelse ($groups as $group => $modules)
            <section class="mp-module-group" wire:key="group-{{ md5($group) }}">
                <h2>{{ $group }}</h2>
                <div class="mp-module-grid">
                    @foreach ($modules as $module)
                        <a class="mp-module-tile" href="{{ $module['url'] }}">
                            <x-dynamic-component :component="'heroicon-o-'.$module['icon']" />
                            <strong>{{ $module['label'] }}</strong>
                            <small>{{ $module['count'] }} kayıt</small>
                        </a>
                    @endforeach
                </div>
            </section>
        @empty
            <p role="status">Aramana uygun etkin modül bulunamadı.</p>
        @endforelse
    </div>
</x-filament-panels::page>
