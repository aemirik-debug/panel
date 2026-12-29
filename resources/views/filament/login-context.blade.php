@php($admin = filament()->getId() === 'admin')
@php($kitTheme = $admin ? null : tenant()?->sector_style)
<div class="mp-login-context" @if ($kitTheme === 'arkon-mimarlik') data-mp-arkon @endif @if (\App\Support\StitchSectorKit::available($kitTheme)) data-mp-kit="{{ $kitTheme }}" @endif>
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
            <details><summary>Platform ekibi</summary><a href="{{ rtrim(config('app.url'), '/') }}/{{ $adminPanel->getPath() }}{{ $adminPanel->getLoginRouteSlug() }}">Süper Admin</a></details>
        @endif
    </nav>
</div>
