@use('App\Support\SectorPortal')
@if ($requestLabel ?? null)
    <details class="kit-record-request" id="mobil-kayit-talebi" @if ($errors->any() || session('sector_success')) open @endif>
        <summary>{{ $requestLabel }}</summary>
        @include('themes.sector.application-form', [
            'formTitle' => null,
            'formAnchor' => 'mobil-basvuru-formu',
            'action' => $demo ? null : SectorPortal::url('request', [$definition['path'], $record->slug]),
            'available' => $record->bookable(),
        ])
    </details>
@endif
