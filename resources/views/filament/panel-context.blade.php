@php($panelAdmin = filament()->getId() === 'admin')
<span class="mp-panel-context">
    @unless ($panelAdmin)<span class="mp-context-tag">Site Yönetimi</span>@endunless
    <strong>{{ $panelAdmin ? 'MoonPik Süper Admin' : \App\Filament\PanelIdentity::siteName() }}</strong>
    <small>{{ request()->getHost() }}/{{ filament()->getCurrentPanel()->getPath() }}</small>
</span>
