@extends('themes.corporate_v2.layout')
@section('title', $selectedAlbum?->title ?: 'Galeri')

@section('content')
    <x-site.page-header title="Galeri" />
    <div class="site-shell pb-14">
        <nav aria-label="Albümler" class="mb-8 flex flex-wrap gap-2">
            @foreach ($albums as $album)
                <a href="{{ route('photo-gallery.index', ['album' => $album->slug]) }}" class="site-button {{ $selectedAlbum?->is($album) ? 'site-button-primary' : 'site-button-outline' }}"
                    @if($selectedAlbum?->is($album)) aria-current="page" @endif>{{ $album->title }}</a>
            @endforeach
        </nav>
        @if ($selectedAlbum)
            <h2 class="site-heading">{{ $selectedAlbum->title }}</h2>
            @if ($selectedAlbum->description)<p class="site-description">{{ $selectedAlbum->description }}</p>@endif
            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($selectedAlbum->images ?? [] as $image)
                    <a class="site-card block aspect-[4/3]" href="{{ Storage::disk('public')->url($image) }}" aria-label="{{ $selectedAlbum->title }} görsel {{ $loop->iteration }}, tam boyut">
                        <x-site.image :path="$image" :alt="$selectedAlbum->title" />
                    </a>
                @endforeach
            </div>
        @else
            <p class="text-muted">Yayında albüm bulunmuyor.</p>
        @endif
    </div>
@endsection
