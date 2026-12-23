<section class="sector-application" id="basvuru" aria-label="Başvuru">
    @if ($formTitle)<h2>{{ $formTitle }}</h2>@endif
    @if (session('sector_success'))<p class="sector-success" role="status">{{ session('sector_success') }}</p>@endif
    @if ($errors->any())
        <ul class="sector-errors" role="alert">
            @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    @endif
    @if ($available)
        <form class="sector-form" method="post" action="{{ $action }}">
            @csrf
            <label>Ad soyad <input name="name" autocomplete="name" value="{{ old('name') }}" required maxlength="120"></label>
            <label>E-posta <input name="email" type="email" autocomplete="email" value="{{ old('email') }}" required maxlength="254"></label>
            <label>Telefon <input name="phone" type="tel" autocomplete="tel" value="{{ old('phone') }}" maxlength="40"></label>
            @if (($module ?? null) === 'supplies')
                <label>Adet <input name="quantity" type="number" min="{{ max(1, $record->details['minimum'] ?? 1) }}" max="1000000" required value="{{ old('quantity', max(1, $record->details['minimum'] ?? 1)) }}"></label>
            @endif
            <label class="sector-form-wide">Mesaj <textarea name="message" rows="4" maxlength="4000">{{ old('message') }}</textarea></label>
            <input type="text" name="website" hidden tabindex="-1" autocomplete="off">
            <div class="sector-form-wide sector-form-submit">
                <p>İletişim bilgileriniz başvurunuzu değerlendirmek için kullanılır.</p>
                <button class="sector-action">Talebi gönder <span aria-hidden="true">↗</span></button>
            </div>
        </form>
    @else
        <p>Bu kayıt şu anda başvuruya açık değil.</p>
    @endif
</section>
