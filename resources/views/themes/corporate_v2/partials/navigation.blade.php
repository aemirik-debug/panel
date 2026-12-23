<ul class="site-nav-list">
    @forelse ($menus as $menu)
        @php($url = \App\Support\SiteTheme::menuLink($menu))
        @continue($url && ! tenant()->allowsPublicPath($url) && $menu->children->isEmpty())
        <li class="relative">
            @if ($menu->children->isNotEmpty())
                <details>
                    <summary class="site-nav-link cursor-pointer">{{ $menu->title }}</summary>
                    <ul class="site-menu-children">
                        @if ($url && $url !== '#' && tenant()->allowsPublicPath($url))
                            <li><a class="site-nav-link" href="{{ $url }}">{{ $menu->title }}</a></li>
                        @endif
                        @foreach ($menu->children as $child)
                            @if (($childUrl = \App\Support\SiteTheme::menuLink($child)) && tenant()->allowsPublicPath($childUrl))
                                <li><a class="site-nav-link" href="{{ $childUrl }}">{{ $child->title }}</a></li>
                            @endif
                        @endforeach
                    </ul>
                </details>
            @elseif ($url)
                <a href="{{ $url }}" class="site-nav-link" @if('/'.request()->path() === $url || (request()->is('/') && $url === '/')) aria-current="page" @endif>{{ $menu->title }}</a>
            @endif
        </li>
    @empty
        <li><a href="/" class="site-nav-link" @if(request()->is('/')) aria-current="page" @endif>Ana Sayfa</a></li>
        @if (tenant()->allowsPublicPath('/hizmetler'))
            <li><a href="/hizmetler" class="site-nav-link" @if(request()->is('hizmetler')) aria-current="page" @endif>Hizmetler</a></li>
        @endif
        @if (tenant()->allowsPublicPath('/iletisim'))
            <li><a href="/iletisim" class="site-nav-link" @if(request()->is('iletisim')) aria-current="page" @endif>İletişim</a></li>
        @endif
    @endforelse
</ul>
