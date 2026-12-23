@props(['title', 'description' => null, 'back' => null, 'backLabel' => null])
<header class="site-shell pt-10 pb-8 md:pt-17 md:pb-12">
    @if ($back && $backLabel)<a class="site-link mb-5 inline-flex text-sm" href="{{ $back }}">← {{ $backLabel }}</a>@endif
    <h1 class="site-title">{{ $title }}</h1>
    @if ($description)<p class="site-description">{{ $description }}</p>@endif
</header>
