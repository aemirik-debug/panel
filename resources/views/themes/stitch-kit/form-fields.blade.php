@unless ($hasEmail)
    <label class="kit-field">E-posta <input type="email" name="email" autocomplete="email" value="{{ old('email') }}" maxlength="254" required></label>
@endunless
@if (($definition['reservation'] ?? false) || (!isset($record) && $profile === 'turizm'))
    <div class="kit-field-pair">
        <label class="kit-field">Giriş tarihi <input type="date" name="arrival" min="{{ now()->toDateString() }}" value="{{ old('arrival') }}" required></label>
        <label class="kit-field">Çıkış tarihi <input type="date" name="departure" min="{{ now()->addDay()->toDateString() }}" value="{{ old('departure') }}" required></label>
    </div>
@endif
@if (($module ?? null) === 'supplies')
    @php($minimum = max(1, $record->details['minimum'] ?? 1))
    <label class="kit-field">Adet <input type="number" name="quantity" min="{{ $minimum }}" max="1000000" value="{{ old('quantity', $minimum) }}" required></label>
@endif
@unless ($hasConsent)
    <label class="kit-consent"><input type="checkbox" name="consent" value="1" required> Talebimi yanıtlamak için iletişim bilgilerimin kullanılmasını kabul ediyorum.</label>
@endunless
