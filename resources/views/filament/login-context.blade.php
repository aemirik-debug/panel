@php($admin = filament()->getId() === 'admin')
<div class="mp-login-context">
    <p>{{ request()->getHost() }}/{{ filament()->getCurrentPanel()->getPath() }}</p>
    <nav aria-label="Yönetim paneli seçimi">
        @if ($admin)
            @if (request()->getHost() === 'kurumsal.moonpik.com')
                <a href="https://moonpik.com/yonetim/login">Site Yönetimi</a>
            @endif
            <span aria-current="page">Süper Admin</span>
        @else
            <span aria-current="page">Site Yönetimi</span>
            <a href="{{ filament()->getPanel('admin')->getLoginUrl() }}">Süper Admin</a>
        @endif
    </nav>
</div>
