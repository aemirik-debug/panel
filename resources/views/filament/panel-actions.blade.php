@use('App\Filament\Admin\Resources\TenantResource')
@use('App\Filament\App\Resources\Settings\SettingResource')

<div class="mp-topbar-actions">
    @if (filament()->getId() === 'admin')
        @if (TenantResource::canCreate())
            <a href="{{ TenantResource::getUrl('create') }}" class="mp-button" aria-label="Yeni site oluştur"><x-heroicon-o-plus/><span>Yeni site oluştur</span></a>
        @endif
    @else
        <a href="{{ url('/yonetim') }}" class="mp-button mp-secondary desk-return" aria-label="Kolay yönetim"><x-heroicon-o-home/><span>Kolay yönetim</span></a>
        @if (SettingResource::canAccess())
            <a href="{{ SettingResource::getUrl('index', ['ayar-sekmesi' => 'anasayfa']) }}" class="mp-button mp-secondary mp-editor-action" aria-label="Ana sayfayı düzenle"><x-heroicon-o-pencil-square/><span>Ana sayfayı düzenle</span></a>
        @endif
        <a href="{{ url('/') }}" class="mp-button mp-secondary" target="_blank" rel="noopener" aria-label="Siteyi aç"><span>Siteyi aç</span><x-heroicon-o-arrow-top-right-on-square/></a>
    @endif
</div>
