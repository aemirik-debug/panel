@extends('themes.corporate_v2.layout')
@section('title', $service->meta_title ?: $service->title)
@section('meta_description', (string) ($service->meta_description ?: ($service->short_description ?: $service->description)))

@section('content')
    <x-site.page-header :title="$service->title" :description="$service->short_description" back="/hizmetler" backLabel="Hizmetler" />
    <div class="site-shell grid gap-8 pb-14 lg:grid-cols-[minmax(0,3fr)_minmax(0,1fr)]">
        <article class="grid min-w-0 content-start gap-6">
            @if ($service->image)
                <div class="aspect-[16/9] overflow-hidden rounded-3xl"><x-site.image :path="$service->image" :alt="$service->title" :priority="true" /></div>
            @endif
            <div class="site-prose">{!! \Illuminate\Support\Str::sanitizeHtml((string) $service->description) !!}</div>
        </article>
        <aside class="site-card self-start p-5" aria-label="Diğer hizmetler">
            <h2 class="mb-3 font-semibold">Hizmetlerimiz</h2>
            <ul class="grid gap-2 text-sm">
                @foreach ($services as $item)
                    <li><a class="site-nav-link" href="{{ url('/servis/'.$item->slug) }}" @if($item->is($service)) aria-current="page" @endif>{{ $item->title }}</a></li>
                @endforeach
            </ul>
        </aside>
    </div>
@endsection
