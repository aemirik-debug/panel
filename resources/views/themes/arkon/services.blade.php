@extends('themes.sector.layout')
@use('Illuminate\Support\Str')
@use('App\Support\SectorPortal')
@section('content')
    <div class="arkon-wrap arkon-section">
        <p class="arkon-kicker"><a href="{{ SectorPortal::url('home') }}">Ana Sayfa</a> / <a href="{{ route('services.index') }}">Hizmetler</a></p>
        <h1>{{ $service?->title ?: 'Uzmanlık Alanlarımız' }}</h1>
        <p class="arkon-lede">{{ $service?->short_description ?: $settings?->services_description ?: 'Konseptten uygulamaya, her aşamayı birlikte planlayın.' }}</p>
        @if ($service)
            <article class="arkon-contact-layout arkon-service-detail">
                <div>
                    @if ($service->image)<img class="sector-detail-image" src="{{ SectorPortal::image($service->image, 960) }}" alt="" width="960" height="600">@endif
                    <div class="sector-prose">{!! Str::sanitizeHtml((string) $service->description) !!}</div>
                </div>
                @if ($requestsEnabled)
                    @include('themes.sector.application-form', ['formTitle' => 'Hizmet İçin Teklif Al', 'action' => route('sector.apply.store'), 'available' => true, 'interest' => $service->title])
                @endif
            </article>
            <h2>Diğer Hizmetler</h2>
        @endif
        @include('themes.arkon.service-cards', ['offers' => $service ? $services->where('id', '!=', $service->id) : $services])
    </div>
@endsection
