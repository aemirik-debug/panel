@extends('themes.corporate_v2.layout')
@section('title', $post->meta_title ?: $post->title)
@section('meta_description', (string) ($post->meta_description ?: ($post->excerpt ?: $post->content)))
@section('schema_type', 'Article')
@section('schema_date', (string) $post->published_at?->toAtomString())

@section('content')
    <x-site.page-header :title="$post->title" :description="$post->excerpt" back="/blog" backLabel="Yazılar" />
    <div class="site-shell grid gap-8 pb-14 lg:grid-cols-[minmax(0,3fr)_minmax(0,1fr)]">
        <article class="grid min-w-0 content-start gap-6">
            @if ($post->published_at)
                <time class="text-sm text-muted" datetime="{{ $post->published_at->toAtomString() }}">{{ $post->published_at->copy()->timezone('Europe/Istanbul')->format('d.m.Y') }}</time>
            @endif
            @if ($post->featured_image)
                <div class="aspect-[16/9] overflow-hidden rounded-3xl"><x-site.image :path="$post->featured_image" :alt="$post->title" :priority="true" /></div>
            @endif
            <div class="site-prose">{!! \Illuminate\Support\Str::sanitizeHtml((string) $post->content) !!}</div>
        </article>
        @if ($recentPosts->isNotEmpty())
            <aside class="site-card self-start p-5" aria-label="Diğer yazılar">
                <h2 class="mb-3 font-semibold">Diğer yazılar</h2>
                <ul class="grid gap-2 text-sm">
                    @foreach ($recentPosts as $item)
                        <li><a href="{{ url('/blog/'.$item->slug) }}" class="site-nav-link">{{ $item->title }}</a></li>
                    @endforeach
                </ul>
            </aside>
        @endif
    </div>
@endsection
