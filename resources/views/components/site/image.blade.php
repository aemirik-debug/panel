@props(['path', 'alt' => '', 'priority' => false])
@if (filled($path))
    @php
        $source = \Illuminate\Support\Facades\Storage::disk('public')->url($path);
        $canResize = \App\Support\SiteTheme::canResizeImage($path);
    @endphp
    <picture {{ $attributes->class('block h-full w-full') }}>
        @if ($canResize)
            <source type="image/webp" media="(max-width: 640px)"
                srcset="{{ URL::signedRoute('site.image', ['width' => 480, 'file' => $path]) }} 1x, {{ URL::signedRoute('site.image', ['width' => 960, 'file' => $path]) }} 2x">
            <source type="image/webp"
                srcset="{{ URL::signedRoute('site.image', ['width' => $priority ? 960 : 480, 'file' => $path]) }} 1x, {{ URL::signedRoute('site.image', ['width' => $priority ? 1440 : 960, 'file' => $path]) }} 2x">
        @endif
        <img class="site-image" src="{{ $source }}" alt="{{ $alt }}" decoding="async"
            @if ($priority) fetchpriority="high" @else loading="lazy" @endif>
    </picture>
@endif
