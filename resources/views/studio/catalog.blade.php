@extends('themes.corporate_v2.layout')
@section('title', 'Hizmetler')
@section('content')
    <div class="orbit-home">
        <section class="orbit-wrap orbit-section">
            <a class="orbit-down" href="/"><x-heroicon-o-arrow-left/>Ana sayfa</a>
            <h1 class="orbit-huge">Hizmetlerimiz</h1>
            @if ($offers->isNotEmpty())
                @include('studio.solutions')
            @else
                <p>Hizmetlerimizle ilgili bilgi almak için bize ulaşabilirsiniz.</p>
            @endif
        </section>
        @include('studio.invite')
    </div>
@endsection
