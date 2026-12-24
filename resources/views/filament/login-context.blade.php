@php($admin = filament()->getId() === 'admin')
<div class="mp-login-context" @if (! $admin && tenant()?->sector_style === 'arkon-mimarlik') data-mp-arkon @endif>
    <p>{{ request()->getHost() }}/{{ filament()->getCurrentPanel()->getPath() }}</p>
    <nav aria-label="Yönetim paneli seçimi">
        @if ($admin)
            @if (request()->getHost() === 'kurumsal.moonpik.com')
                <a href="https://moonpik.com/yonetim/login">Site Yönetimi</a>
            @endif
            <span aria-current="page">Süper Admin</span>
        @else
            @php($adminPanel = filament()->getPanel('admin'))
            <span aria-current="page">Site Yönetimi</span>
            <a href="{{ rtrim(config('app.url'), '/') }}/{{ $adminPanel->getPath() }}{{ $adminPanel->getLoginRouteSlug() }}">Süper Admin</a>
        @endif
    </nav>
</div>
