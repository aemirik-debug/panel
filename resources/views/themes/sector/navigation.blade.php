@use('App\Support\SectorPortal')
<nav class="{{ $navClass }}" aria-label="{{ SectorPortal::text('menu') }}">
    @foreach (($presentation['custom_menu'] ?? false) && $links->isNotEmpty() ? [] : $navigation as $link)
        @php($path = strtok($link['url'], '?'))
        @php($selectedLink = $links->first(fn ($custom) => url($custom['url']) === $link['url']))
        <a href="{{ $link['url'] }}" @if (request()->url() === $path || str_starts_with(request()->url(), $path.'/')) aria-current="page" @endif>{{ $selectedLink['label'] ?? $link['label'] }}</a>
    @endforeach
    @foreach ($links as $link)
        @continue(!($presentation['custom_menu'] ?? false) && collect($navigation)->contains(fn ($item) => $item['url'] === url($link['url'])))
        <a href="{{ $link['url'] }}">{{ $link['label'] }}</a>
    @endforeach
    @if (! $links->contains(fn ($entry) => $entry['url'] === '/portal/kurumsal') && ($stitch || (($profile ?? null) && (($demo ?? false) || tenant()?->hasModule('pages')))))
        <a href="{{ SectorPortal::url('about') }}" @if (request()->routeIs('sector.about', 'filament.admin.*sector-preview.about')) aria-current="page" @endif>{{ SectorPortal::text('about') }}</a>
        @if ($mobile ?? false)
            @if ($requestsEnabled)
                <a href="{{ SectorPortal::url('apply') }}">{{ $applicationLabel }}</a>
            @elseif ($contactEnabled)
                <a href="{{ route('contact.index') }}">{{ SectorPortal::text('contact') }}</a>
            @endif
        @endif
    @endif
</nav>
