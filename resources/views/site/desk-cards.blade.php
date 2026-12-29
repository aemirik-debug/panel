<div class="mp-story-grid">
    @foreach ($list as $item)
        <a href="{{ route('desk.show',$item->slug) }}">
            @if (isset($item->media[0]))
                @if (str_starts_with($item->media[0]['type'],'video/'))
                    <video muted playsinline preload="metadata" src="{{ route('desk.media',[$item->slug,0]) }}#t=0.1" aria-label="Video"></video>
                @else
                    <img loading="lazy" alt="{{ $item->media[0]['alt'] }}" src="{{ route('desk.media',[$item->slug,0]) }}">
                @endif
            @endif
            <time>{{ $item->published_at->timezone('Europe/Istanbul')->format('d.m.Y') }}</time>
            <strong>{{ $item->title }}</strong>
            <span>{{ \Illuminate\Support\Str::limit($item->body,100) }}</span>
        </a>
    @endforeach
</div>
