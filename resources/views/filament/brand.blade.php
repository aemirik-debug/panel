@php
    $panelAdmin = filament()->getId() === 'admin';
    $siteName = \App\Filament\PanelIdentity::siteName();
@endphp
<span class="mp-brand">
    <img class="mp-brand-logo" src="/studio/moonpik-ink.svg" alt="MoonPik" width="139" height="28">
    <span class="mp-sidebar-identity">
        @if ($panelAdmin)
            <img src="/studio/mark.svg" alt="" width="36" height="36">
        @else
            <span class="mp-brand-mark" aria-hidden="true">{{ \App\Filament\PanelIdentity::initials($siteName) }}</span>
        @endif
        <span class="mp-brand-label">
            <strong>{{ $panelAdmin ? 'MoonPik Süper Admin' : $siteName }}</strong>
            <small>{{ request()->getHost() }}</small>
        </span>
    </span>
</span>
