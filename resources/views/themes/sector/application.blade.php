@extends('themes.sector.layout')

@section('content')
    <div class="sector-wrap sector-inner">
        <h1>{{ $title }}</h1>
        @include('themes.sector.application-form', ['formTitle' => null, 'action' => ($demo ?? false) ? null : \App\Support\SectorPortal::url('apply.store'), 'available' => true])
    </div>
@endsection
