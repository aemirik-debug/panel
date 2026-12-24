@extends('themes.sector.layout')

@section('content')
    @use('App\Support\SectorPortal')
    <div @class(['sector-wrap sector-inner', 'sector-stitch-application-grid' => $stitch])>
        <div class="sector-application-heading">
            @if ($stitch)<p class="sector-kicker"><a href="{{ SectorPortal::url('home') }}">{{ $siteName }}</a></p>@endif
            <h1>{{ ($presentation['contact_heading'] ?? null) ?: $title }}</h1>
            @if ($text = $presentation['contact_intro'] ?? null)<p>{{ $text }}</p>@endif
            @if ($stitch)
                @if ($settings?->address)<p>{{ $settings->address }}</p>@endif
                @if ($settings?->phone)<p><a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings->phone) }}">{{ $settings->phone }}</a></p>@endif
                @if ($settings?->email)<p><a href="mailto:{{ $settings->email }}">{{ $settings->email }}</a></p>@endif
                @if ($whatsapp)<p><a href="{{ $whatsapp }}" target="_blank" rel="noopener">{{ SectorPortal::text('whatsapp') }}</a></p>@endif
                @if ($hours = $presentation['hours'] ?? null)<p>{{ $hours }}</p>@endif
            @endif
        </div>
        @include('themes.sector.application-form', ['formTitle' => null, 'action' => ($demo ?? false) ? null : \App\Support\SectorPortal::url('apply.store'), 'available' => true])
    </div>
@endsection
