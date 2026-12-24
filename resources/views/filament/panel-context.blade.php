@php($panelAdmin = filament()->getId() === 'admin')
@php($arkonPanel = ! $panelAdmin && tenant()?->sector_style === 'arkon-mimarlik')
@php($kitTheme = $panelAdmin ? null : tenant()?->sector_style)
<span class="mp-panel-context" @if ($arkonPanel) data-mp-arkon @endif @if (\App\Support\StitchSectorKit::available($kitTheme)) data-mp-kit="{{ $kitTheme }}" @endif>
    @unless ($panelAdmin)<span class="mp-context-tag">Site Yönetimi</span>@endunless
    <strong>{{ $panelAdmin ? 'MoonPik Süper Admin' : \App\Filament\PanelIdentity::siteName() }}</strong>
    <small>{{ request()->getHost() }}/{{ filament()->getCurrentPanel()->getPath() }}</small>
</span>
