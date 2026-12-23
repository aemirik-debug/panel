@php($art = \App\Support\MoonPikStudio::VISUALS[$service->slug][1] ?? null)
@if ($service->image)
    <x-site.image :path="$service->image" :priority="$priority ?? false"/>
@elseif ($art)
    <img src="/studio/{{ $art }}.webp" alt="" decoding="async" loading="{{ ($priority ?? false) ? 'eager' : 'lazy' }}">
@else
    <div class="orbit-generated {{ $service->slug === 'yapay-zeka' ? 'orbit-aurora' : 'orbit-matrix' }}" aria-hidden="true">
        @for ($i = 0; $i < 23; $i++)
            <i style="--i:{{ $i }}"></i>
        @endfor
    </div>
@endif
