@extends('themes.sector.layout')
@section('content')
    <div class="arkon-wrap arkon-section">
        <div class="arkon-contact-heading">
            <p class="arkon-kicker">İletişim &amp; Teklif</p>
            <h1>Projenizi Birlikte Planlayalım.</h1>
            <p class="arkon-lede">{{ $office?->excerpt ?: 'Yatırım, kentsel dönüşüm veya mimari tasarım ihtiyaçlarınızı paylaşın.' }}</p>
        </div>
        <div class="arkon-contact-layout">
            @include('themes.arkon.contact-info')
            @include('themes.sector.application-form', ['formTitle' => 'Proje & Teklif Başvuru Formu', 'action' => $demo ? null : route('sector.apply.store'), 'available' => true])
        </div>
    </div>
@endsection
