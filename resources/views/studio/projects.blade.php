@extends('themes.corporate_v2.layout')
@section('title', 'Projeler')
@section('content')
    <div class="orbit-home">
        <section class="orbit-wrap orbit-section">
            <a href="/" class="orbit-down"><x-heroicon-o-arrow-left/>Ana sayfa</a>
            <h1 class="orbit-huge">{{ $settings?->portfolio_section_title ?: \App\Support\MoonPikStudio::COPY['portfolio_section_title'] }}</h1>
            @if ($projects->isNotEmpty())
                @include('studio.showcase')
            @else
                <p>Şu an yayında proje bulunmuyor.</p>
            @endif
        </section>
        @include('studio.invite')
    </div>
@endsection
