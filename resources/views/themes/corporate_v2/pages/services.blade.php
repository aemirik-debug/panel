@extends('themes.corporate_v2.layout')
@section('title', $settings?->services_section_title ?: 'Hizmetler')

@section('content')
    <x-site.page-header :title="$settings?->services_section_title ?: 'Hizmetler'" :description="$settings?->services_description" />
    <div class="site-shell grid gap-4 pb-12 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($services as $service)
            <x-site.card :title="$service->title" :image="$service->image" :description="$service->short_description ?: $service->description" :href="url('/servis/'.$service->slug)" />
        @empty
            <p class="text-muted">Yayında hizmet bulunmuyor.</p>
        @endforelse
    </div>
    @if ($serviceAlbums->isNotEmpty())
        <x-site.section title="Hizmet görselleri">
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($serviceAlbums as $album)
                    <x-site.card :title="$album->title" :image="$album->cover_image" :description="$album->description" :href="route('photo-gallery.index', ['album' => $album->slug])" />
                @endforeach
            </div>
        </x-site.section>
    @endif
@endsection
