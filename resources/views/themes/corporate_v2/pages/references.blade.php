@extends('themes.corporate_v2.layout')
@section('title', $settings?->references_section_title ?: 'Referanslar')

@section('content')
    <x-site.page-header :title="$settings?->references_section_title ?: 'Referanslar'" :description="$settings?->references_section_description" />
    @if ($clients->isNotEmpty())
        <div class="site-shell grid grid-cols-2 gap-4 pb-10 sm:grid-cols-3 lg:grid-cols-5">
            @foreach ($clients as $client)
                <x-site.card :title="$client->title" :image="$client->image" />
            @endforeach
        </div>
    @endif
    @if ($testimonials->isNotEmpty())
        <x-site.section title="Müşteri görüşleri">
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($testimonials as $entry)
                    <figure class="site-card p-6">
                        <blockquote class="leading-relaxed">{{ $entry->comment }}</blockquote>
                        <figcaption class="mt-5 text-sm font-semibold">{{ $entry->name_surname }} @if($entry->position)<span class="font-normal text-muted">· {{ $entry->position }}</span>@endif</figcaption>
                    </figure>
                @endforeach
            </div>
        </x-site.section>
    @endif
@endsection
