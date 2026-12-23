@extends('themes.corporate_v2.layout')
@section('title', $service->meta_title ?: $service->title)
@section('meta_description', $service->meta_description ?: strip_tags((string) $service->short_description))
@section('content')
    @php
        $topic = $service->title.' için teklif';
        $link = route('contact.index', ['konu' => $topic]);
        $art = \App\Support\MoonPikStudio::VISUALS[$service->slug][1] ?? null;
        $shareImage = $service->image ? url(Storage::disk('public')->url($service->image)) : ($art ? url('/studio/'.$art.'.webp') : null);
    @endphp
    <div class="orbit-home">
        <div class="orbit-wrap orbit-service-head">
            <div>
                <a class="orbit-down" href="/hizmetler"><x-heroicon-o-arrow-left/>Tüm hizmetler</a>
                <h1 class="orbit-huge">{{ $service->title }}</h1>
                <p class="orbit-desc">{{ strip_tags((string) $service->short_description) }}</p>
                <a class="orbit-pill orbit-primary" href="{{ $link }}">Teklif isteyin <x-heroicon-o-arrow-up-right/></a>
            </div>
            <div class="orbit-thumbnail">@include('studio.art', ['priority' => true])</div>
        </div>
        <div class="orbit-document">
            <div class="orbit-wrap orbit-reading">
                <nav aria-label="İlgili hizmetler">
                    <p class="orbit-label"><span></span>Diğer hizmetler</p>
                    @foreach ($services->reject(fn ($row) => $row->slug === $service->slug)->sortByDesc(fn ($row) => \App\Support\MoonPikStudio::group($row) === \App\Support\MoonPikStudio::group($service))->take(4) as $row)
                        <a href="{{ url('/servis/'.$row->slug) }}">{{ $row->title }}</a>
                    @endforeach
                    <a href="/hizmetler">Tümünü incele →</a>
                </nav>
                <article class="orbit-body site-prose">
                    {!! \Illuminate\Support\Str::sanitizeHtml((string) $service->description) !!}
                </article>
            </div>
        </div>
        @include('studio.invite')
    </div>
@endsection
