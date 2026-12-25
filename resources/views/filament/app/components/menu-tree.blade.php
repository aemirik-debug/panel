<section class="mp-editor-card" aria-label="Üst menü önizlemesi">
    <div class="mp-editor-card-heading"><h3><x-heroicon-o-bars-3 /> Üst menü yapısı</h3></div>
    @if (($menus[''] ?? collect())->isEmpty())
        <p>Henüz özel menü bağlantısı eklenmedi.</p>
    @else
        <ul class="mp-menu-tree">
            @foreach ($menus[''] as $menu)
                <li>
                    @include('filament.app.components.menu-tree-link', ['menu' => $menu])
                    @if (isset($menus[$menu->id]))
                        <ul>
                            @foreach ($menus[$menu->id] as $child)
                                <li>@include('filament.app.components.menu-tree-link', ['menu' => $child])</li>
                            @endforeach
                        </ul>
                    @endif
                </li>
            @endforeach
        </ul>
    @endif
</section>
