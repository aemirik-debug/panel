@extends('themes.corporate_v2.layout')
@section('title', 'Yazılar')

@section('content')
    <x-site.page-header title="Yazılar" />
    <div class="site-shell pb-14">
        <form method="get" action="/blog" class="mb-7 flex max-w-lg flex-wrap items-end gap-2" role="search">
            <label class="grow text-sm font-medium">Yazılarda ara <input type="search" name="q" value="{{ request('q') }}" class="site-field mt-2" maxlength="100"></label>
            <button type="submit" class="site-button site-button-primary">Ara</button>
        </form>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($posts as $post)
                <x-site.card :title="$post->title" :image="$post->featured_image" :description="$post->excerpt ?: $post->content" :href="url('/blog/'.$post->slug)" :label="$post->published_at?->copy()->timezone('Europe/Istanbul')->format('d.m.Y')" />
            @empty
                <p class="text-muted">Gösterilecek yazı bulunamadı.</p>
            @endforelse
        </div>
        <div class="mt-7">{{ $posts->withQueryString()->links() }}</div>
    </div>
@endsection
