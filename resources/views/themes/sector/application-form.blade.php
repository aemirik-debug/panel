@use('App\Support\SectorPortal')
<section class="sector-application" id="{{ $formAnchor ?? 'basvuru' }}" aria-label="{{ SectorPortal::text('apply') }}">
    @if ($formTitle)<h2>{{ $formTitle }}</h2>@endif
    @if (session('sector_success'))<p class="sector-success" role="status">{{ session('sector_success') }}</p>@endif
    @if ($errors->any())
        <ul class="sector-errors" role="alert">
            @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    @endif
    @if ($demo ?? false)
        <p>Bu örnek form veri göndermez. Kurulan sitelerde başvurular doğrudan yönetim paneline düşer.</p>
    @elseif ($available)
        <form class="sector-form" method="post" action="{{ $action }}">
            @csrf
            @if ($arkonExample ?? false)<p class="sector-form-wide arkon-example-note">Örnek site. Formu denemek için temsili iletişim bilgileri kullanın.</p>@endif
            <label>{{ SectorPortal::text('name') }} <input name="name" autocomplete="name" value="{{ old('name') }}" required maxlength="120"></label>
            @if (($arkon ?? false) && ! isset($record))
                <label>Firma / kurum <input name="company" autocomplete="organization" value="{{ old('company') }}" maxlength="120"></label>
            @endif
            <label>{{ SectorPortal::text('email') }} <input name="email" type="email" autocomplete="email" value="{{ old('email') }}" required maxlength="254"></label>
            <label>{{ SectorPortal::text('phone') }} <input name="phone" type="tel" autocomplete="tel" value="{{ old('phone') }}" maxlength="40"></label>
            @if (($module ?? null) === 'supplies')
                <label>{{ SectorPortal::text('quantity') }} <input name="quantity" type="number" min="{{ max(1, $record->details['minimum'] ?? 1) }}" max="1000000" required value="{{ old('quantity', max(1, $record->details['minimum'] ?? 1)) }}"></label>
            @endif
            @if ($definition['reservation'] ?? false)
                <label>{{ SectorPortal::text('start') }} <input name="arrival" type="date" required min="{{ now()->toDateString() }}" value="{{ old('arrival') }}"></label>
                <label>{{ SectorPortal::text('end') }} <input name="departure" type="date" required min="{{ now()->addDay()->toDateString() }}" value="{{ old('departure') }}"></label>
            @endif
            @if ($definition['appointment'] ?? false)
                <label>Tercih edilen tarih <input name="preferred_date" type="date" required min="{{ now()->toDateString() }}" value="{{ old('preferred_date') }}"></label>
                <label>Tercih edilen saat <input name="preferred_time" type="time" required value="{{ old('preferred_time') }}"></label>
                @if (($module ?? null) === 'dining_bookings')
                    <label>Misafir sayısı <input name="guests" type="number" min="1" max="{{ max(1, $record->details['guests'] ?? 1000) }}" required value="{{ old('guests', 2) }}"></label>
                @endif
            @endif
            @if ($profile !== 'saglik')
                @if (($arkon ?? false) && ! isset($record))
                    <label class="sector-form-wide">İlgilendiğiniz hizmet
                        <select name="interest">
                            <option value="">Konu seçin</option>
                            @foreach (array_unique(array_filter([$interest ?? null, ...($inquiryTopics ?? []), isset($navigation['properties']) ? 'Satılık Portföy' : null, 'Diğer'])) as $purpose)
                                <option @selected(old('interest', $interest ?? null) === $purpose)>{{ $purpose }}</option>
                            @endforeach
                        </select>
                    </label>
                @endif
                <label class="sector-form-wide">{{ SectorPortal::text('message') }} <textarea name="message" rows="4" maxlength="3500">{{ old('message') }}</textarea></label>
            @endif
            <input type="text" name="website" hidden tabindex="-1" autocomplete="off">
            <div class="sector-form-wide sector-form-submit">
                @if ($arkon ?? false)
                    <label class="arkon-consent"><input type="checkbox" name="consent" value="1" required @checked(old('consent'))> Talebimi yanıtlamak için iletişim bilgilerimin kullanılmasını kabul ediyorum.</label>
                @else
                    <p>{{ SectorPortal::text($profile === 'saglik' ? 'clinical_privacy' : 'privacy') }}</p>
                @endif
                <button class="sector-action">{{ SectorPortal::text('submit') }} <span aria-hidden="true">↗</span></button>
            </div>
        </form>
    @else
        <p>{{ SectorPortal::text('closed') }}</p>
    @endif
</section>
