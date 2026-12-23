@use('App\Support\SectorPortal')
<section class="sector-application" id="basvuru" aria-label="{{ SectorPortal::text('apply') }}">
    @if ($formTitle)<h2>{{ $formTitle }}</h2>@endif
    @if (session('sector_success'))<p class="sector-success" role="status">{{ session('sector_success') }}</p>@endif
    @if ($errors->any())
        <ul class="sector-errors" role="alert">
            @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    @endif
    @if ($demo ?? false)
        <p>Bu örnek form veri göndermez. Kurulan sitelerde başvurular doğrudan yönetim paneline düşer.</p>
        <a class="sector-action" href="{{ route('contact.index', ['konu' => $preset['label'].' sitesi']) }}">Bu site için teklif iste ↗</a>
    @elseif ($available)
        <form class="sector-form" method="post" action="{{ $action }}">
            @csrf
            <label>{{ SectorPortal::text('name') }} <input name="name" autocomplete="name" value="{{ old('name') }}" required maxlength="120"></label>
            <label>{{ SectorPortal::text('email') }} <input name="email" type="email" autocomplete="email" value="{{ old('email') }}" required maxlength="254"></label>
            <label>{{ SectorPortal::text('phone') }} <input name="phone" type="tel" autocomplete="tel" value="{{ old('phone') }}" maxlength="40"></label>
            @if (($module ?? null) === 'supplies')
                <label>{{ SectorPortal::text('quantity') }} <input name="quantity" type="number" min="{{ max(1, $record->details['minimum'] ?? 1) }}" max="1000000" required value="{{ old('quantity', max(1, $record->details['minimum'] ?? 1)) }}"></label>
            @endif
            @if ($definition['reservation'] ?? false)
                <label>{{ SectorPortal::text('start') }} <input name="arrival" type="date" required min="{{ now()->toDateString() }}" value="{{ old('arrival') }}"></label>
                <label>{{ SectorPortal::text('end') }} <input name="departure" type="date" required min="{{ now()->addDay()->toDateString() }}" value="{{ old('departure') }}"></label>
            @endif
            @if ($profile !== 'saglik')
                <label class="sector-form-wide">{{ SectorPortal::text('message') }} <textarea name="message" rows="4" maxlength="3500">{{ old('message') }}</textarea></label>
            @endif
            <input type="text" name="website" hidden tabindex="-1" autocomplete="off">
            <div class="sector-form-wide sector-form-submit">
                <p>{{ SectorPortal::text($profile === 'saglik' ? 'clinical_privacy' : 'privacy') }}</p>
                <button class="sector-action">{{ SectorPortal::text('submit') }} <span aria-hidden="true">↗</span></button>
            </div>
        </form>
    @else
        <p>{{ SectorPortal::text('closed') }}</p>
    @endif
</section>
