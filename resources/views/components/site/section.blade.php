@props(['title', 'description' => null, 'href' => null, 'action' => null])
<section {{ $attributes->class('site-section') }}>
    <div class="site-shell">
        <div class="mb-7 flex flex-wrap items-end justify-between gap-4 md:mb-10">
            <div>
                <h2 class="site-heading">{{ $title }}</h2>
                @if ($description)<p class="site-description">{{ $description }}</p>@endif
            </div>
            @if ($href && $action)<a href="{{ $href }}" class="site-button site-button-outline">{{ $action }} <span aria-hidden="true">↗</span></a>@endif
        </div>
        {{ $slot }}
    </div>
</section>
