@extends('themes.corporate_v2.layout')
@section('title', $page->meta_title ?: $page->title)
@section('meta_description', (string) ($page->meta_description ?: $page->excerpt))

@section('content')
    <x-site.page-header :title="$page->title" :description="$page->excerpt" />
    <article class="site-shell grid gap-7 pb-14">
        @if ($page->featured_image)
            <div class="aspect-[16/9] max-w-4xl overflow-hidden rounded-3xl"><x-site.image :path="$page->featured_image" :alt="$page->title" :priority="true" /></div>
        @endif
        <div class="site-prose">{!! \Illuminate\Support\Str::sanitizeHtml((string) $page->content) !!}</div>
    </article>
    @foreach ($aboutAlbums as $album)
        <x-site.section :title="$album->title" :description="$album->description">
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($album->images ?? [] as $image)
                    <figure class="site-card aspect-[4/3]"><x-site.image :path="$image" :alt="$album->title" /></figure>
                @endforeach
            </div>
        </x-site.section>
    @endforeach
@endsection
