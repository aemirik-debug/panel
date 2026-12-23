<span class="mp-panel-context">
    <strong>{{ filament()->getId() === 'admin' ? 'MoonPik Süper Admin' : 'Site Yönetimi' }}</strong>
    <small>{{ request()->getHost() }}/{{ filament()->getCurrentPanel()->getPath() }}</small>
</span>
