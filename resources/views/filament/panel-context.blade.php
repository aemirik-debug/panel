@php($panelAdmin = filament()->getId() === 'admin')
@php($arkonPanel = ! $panelAdmin && tenant()?->sector_style === 'arkon-mimarlik')
<span class="mp-panel-context" @if ($arkonPanel) data-mp-arkon @endif>
    @unless ($panelAdmin)<span class="mp-context-tag">Site Yönetimi</span>@endunless
    <strong>{{ $panelAdmin ? 'MoonPik Süper Admin' : \App\Filament\PanelIdentity::siteName() }}</strong>
    <small>{{ request()->getHost() }}/{{ filament()->getCurrentPanel()->getPath() }}</small>
</span>
