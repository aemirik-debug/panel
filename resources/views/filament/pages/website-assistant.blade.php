@use('App\Filament\Admin\Resources\TenantResource')

<x-filament-panels::page>
    <div class="flex flex-wrap items-center justify-between gap-3">
        <p class="font-semibold">{{ $site->site_label ?: $site->getKey() }}</p>
        @if ($website = TenantResource::websiteUrl($site))
            <x-filament::link :href="$website" target="_blank" rel="noopener">Siteyi aç</x-filament::link>
        @endif
    </div>
    <form wire:submit="prepare" class="space-y-4">
        {{ $this->form }}
        <div class="flex flex-wrap items-center gap-3">
            <x-filament::button type="submit" wire:loading.attr="disabled" color="gray">Şablondan taslak hazırla</x-filament::button>
            @if ($aiAvailable)
                <x-filament::button type="button" wire:click="prepare(true)" wire:loading.attr="disabled" icon="heroicon-o-sparkles">Yapay zekâyla taslak hazırla</x-filament::button>
                <span class="text-sm text-gray-600">Bu seçenek işletme tanıtımı ve hizmet bilgilerini OpenAI’ye gönderir.</span>
            @elseif ($this->isSuperAdminPanel())
                <span class="text-sm text-gray-600">Yapay zekâ bağlantısı bekleniyor.</span>
            @endif
        </div>
        <p wire:loading wire:target="prepare" role="status">Taslak hazırlanıyor…</p>
    </form>

    @if ($draft)
        <x-filament::section heading="İçerik taslağı">
            <form wire:submit="apply" class="space-y-4">
                @foreach (['hero_title' => 'Ana sayfa başlığı', 'hero_subtitle' => 'Ana sayfa tanıtımı', 'meta_description' => 'Arama sonucu açıklaması', 'about' => 'Hakkımızda taslağı'] as $field => $label)
                    <label class="block space-y-1" for="site-draft-{{ $field }}">
                        <span class="block text-sm font-medium">{{ $label }}</span>
                        <textarea id="site-draft-{{ $field }}" wire:model="edits.{{ $field }}" rows="{{ $field === 'about' ? 4 : 2 }}" class="w-full rounded-lg border border-gray-300 bg-white p-2 text-sm"></textarea>
                        @error('edits.'.$field)<span class="block text-sm text-danger-600">{{ $message }}</span>@enderror
                    </label>
                @endforeach
                <p class="text-sm text-gray-600">Yayında bir Hakkımızda sayfası varsa onu Sayfalar bölümünden düzenleyebilirsiniz.</p>
                @if ($draft['content']['entries'])
                    <ul class="grid gap-3 sm:grid-cols-2" aria-label="İçerik taslakları">
                        @foreach ($draft['content']['entries'] as $entry)
                            <li class="rounded-lg border border-gray-200 p-3">
                                <span class="block text-sm text-gray-600">{{ $moduleOptions[$entry['module']] }}</span>
                                <strong class="block">{{ $entry['title'] }}</strong>
                                @if ($entry['summary'])<p>{{ $entry['summary'] }}</p>@endif
                                @if ($entry['body'])<p class="mt-2 text-sm">{{ $entry['body'] }}</p>@endif
                            </li>
                        @endforeach
                    </ul>
                @endif
                <x-filament::button type="submit" wire:loading.attr="disabled">Ana sayfayı uygula ve taslakları kaydet</x-filament::button>
            </form>
        </x-filament::section>

        @if ($draft['content']['suggested_modules'])
            <x-filament::section heading="Önerilen modüller">
                <ul class="mb-4 space-y-2">
                    @foreach ($draft['content']['suggested_modules'] as $module)
                        <li>
                            @if ($this->isSuperAdminPanel() && ! $site->hasModule($module))
                                <label class="inline-flex items-center gap-2">
                                    <x-filament::input.checkbox wire:model="selectedModules" value="{{ $module }}"/>
                                    {{ $moduleOptions[$module] }}
                                    @if ($price = $site->modulePrices()[$module] ?? 0)
                                        <span class="text-sm text-gray-500">{{ number_format($price / 100, 2, ',', '.') }} TL</span>
                                    @endif
                                </label>
                            @else
                                {{ $moduleOptions[$module] }}
                                @if ($site->hasModule($module)) <span class="text-sm text-gray-500">Etkin</span>@endif
                            @endif
                        </li>
                    @endforeach
                </ul>
                @if ($this->isSuperAdminPanel() && array_diff($draft['content']['suggested_modules'], $site->activeModules()))
                    <x-filament::button wire:click="enableSuggestedModules" wire:loading.attr="disabled" color="gray">Seçilen modülleri etkinleştir</x-filament::button>
                @elseif (! $this->isSuperAdminPanel() && array_diff($draft['content']['suggested_modules'], $site->activeModules()))
                    <x-filament::link :href="\App\Filament\App\Resources\SupportTickets\SupportTicketResource::getUrl('create')">Modül talebi oluştur</x-filament::link>
                @endif
            </x-filament::section>
        @endif
    @endif
</x-filament-panels::page>
