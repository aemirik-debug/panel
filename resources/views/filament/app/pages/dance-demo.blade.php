<x-filament-panels::page>
    <form wire:submit="save">
        {{ $this->form }}
        <div class="fi-sc-actions fi-sticky" style="position:sticky;bottom:0;z-index:9;display:flex;align-items:center;gap:12px;flex-wrap:wrap;padding:12px 8px;background:white;border-top:1px solid #e3e9f0">
            <x-filament::button type="submit" icon="heroicon-o-check" wire:loading.attr="disabled">Demoyu kaydet</x-filament::button>
            <x-filament::button tag="a" color="gray" href="{{ \App\Support\DanceSchool::PATH }}" target="_blank" rel="noopener">Siteyi gör</x-filament::button>
        </div>
    </form>
    <x-filament-actions::modals />
</x-filament-panels::page>
