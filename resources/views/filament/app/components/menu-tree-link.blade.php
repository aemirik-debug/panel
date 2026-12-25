@if ($menuResource::canEdit($menu))
    <a href="{{ $menuResource::getUrl('edit', ['record' => $menu]) }}">{{ $menu->title }}
        @unless ($menu->is_active) <small>Gizli</small> @endunless
    </a>
@else
    <span>{{ $menu->title }} @unless ($menu->is_active) <small>Gizli</small> @endunless</span>
@endif
