@extends('themes.corporate_v2.layout')
@section('title', $settings?->portfolio_section_title ?: 'Projeler')

@section('content')
    <x-site.page-header :title="$settings?->portfolio_section_title ?: 'Projeler'" :description="$settings?->portfolio_section_description" />
    <div class="site-shell grid gap-4 pb-14 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($portfolios as $project)
            <x-site.card :title="$project->title" :image="$project->featured_image" :description="$project->description" :id="$project->slug">
                @if (filled($project->description) || filled($project->images))
                    <details class="mt-4 text-sm">
                        <summary class="site-link cursor-pointer">Proje ayrıntıları</summary>
                        @if($project->description)<p class="mt-3 leading-relaxed">{{ strip_tags($project->description) }}</p>@endif
                        <div class="mt-3 grid grid-cols-2 gap-2">
                            @foreach ($project->images ?? [] as $image)
                                <a href="{{ Storage::disk('public')->url($image) }}" class="site-card block aspect-[4/3]" aria-label="{{ $project->title }} görsel {{ $loop->iteration }}, tam boyut">
                                    <x-site.image :path="$image" :alt="$project->title" />
                                </a>
                            @endforeach
                        </div>
                    </details>
                @endif
            </x-site.card>
        @empty
            <p class="text-muted">Yayında proje bulunmuyor.</p>
        @endforelse
    </div>
@endsection
