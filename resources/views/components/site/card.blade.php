@props(['title', 'description' => null, 'image' => null, 'href' => null, 'label' => null])
<article {{ $attributes->merge(['class' => 'site-card flex h-full flex-col']) }}>
    @if ($image)
        <div class="aspect-[4/3] overflow-hidden bg-paper">
            <x-site.image :path="$image" :alt="$title" />
        </div>
    @endif
    <div class="flex flex-1 flex-col p-6">
        @if ($label)<p class="site-kicker">{{ $label }}</p>@endif
        <h3 class="text-xl font-semibold tracking-tight break-words">
            @if ($href)<a class="site-link" href="{{ $href }}">{{ $title }}</a>@else{{ $title }}@endif
        </h3>
        @if ($description)
            <p class="mt-3 text-sm leading-relaxed break-words text-muted">{{ \Illuminate\Support\Str::limit(trim(strip_tags($description)), 170) }}</p>
        @endif
        {{ $slot }}
    </div>
</article>
