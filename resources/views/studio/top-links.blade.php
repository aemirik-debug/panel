@if(!empty($extras['links']))
    @if($drawer)
        <div data-mp-mobile-list>@include('studio.panel-links')</div>
    @else
        <details data-mp-dropdown>
            <summary>Diğer</summary>
            <div>@include('studio.panel-links')</div>
        </details>
    @endif
@endif
