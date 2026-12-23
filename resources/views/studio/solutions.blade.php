@php
    $groups = $offers->map(fn ($item) => \App\Support\MoonPikStudio::group($item))->unique();
@endphp
<div class="orbit-catalog">
    @if ($groups->count() > 1)
        <div class="orbit-filters" role="group" aria-label="Hizmetleri filtrele" hidden>
            <button type="button" aria-pressed="true" data-filter="">Tümü</button>
            @foreach (array_keys(\App\Support\MoonPikStudio::GROUPS) as $group)
                @if ($groups->contains($group))<button type="button" aria-pressed="false" data-filter="{{ $group }}">{{ $group }}</button>@endif
            @endforeach
        </div>
    @endif
    <div class="orbit-solutions">
        @foreach ($offers as $item)
            @php([$symbol] = \App\Support\MoonPikStudio::VISUALS[$item->slug] ?? ['code-bracket'])
            <a href="{{ url('/servis/'.$item->slug) }}" class="orbit-tile" data-group="{{ \App\Support\MoonPikStudio::group($item) }}">
                <div class="orbit-thumbnail">
                    @include('studio.art', ['service' => $item])
                    <span class="orbit-glyph"><x-dynamic-component :component="'heroicon-o-'.$symbol"/></span>
                </div>
                <div class="orbit-tile-name">
                    <h3>{{ $item->title }}</h3><x-heroicon-o-arrow-up-right/>
                </div>
                <p>{{ \Illuminate\Support\Str::limit(strip_tags((string) $item->short_description), 122) }}</p>
            </a>
        @endforeach
    </div>
    <p role="status" class="sr-only"></p>
</div>
