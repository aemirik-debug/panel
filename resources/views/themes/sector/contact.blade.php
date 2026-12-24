@extends('themes.sector.layout')

@section('content')
    <div class="sector-wrap sector-inner sector-stitch-application-grid">
        <div class="sector-application-heading">
            <h1>{{ ($presentation['contact_heading'] ?? null) ?: $title }}</h1>
            @if ($text = $presentation['contact_intro'] ?? null)<p>{{ $text }}</p>@endif
            @if ($settings?->address)<p>{{ $settings->address }}</p>@endif
            @if ($settings?->phone)<p><a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings->phone) }}">{{ $settings->phone }}</a></p>@endif
            @if ($settings?->email)<p><a href="mailto:{{ $settings->email }}">{{ $settings->email }}</a></p>@endif
            @if ($whatsapp)<p><a href="{{ $whatsapp }}" rel="noopener">WhatsApp</a></p>@endif
            @if ($hours = $presentation['hours'] ?? null)<p>{{ $hours }}</p>@endif
        </div>
        <section class="sector-application" id="basvuru" aria-label="İletişim formu">
            @if (session('success'))<p class="sector-success" role="status">{{ session('success') }}</p>@endif
            @if ($errors->any())<ul class="sector-errors" role="alert">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
            <form class="sector-form" method="post" action="{{ route('contact.store') }}">
                @csrf
                <label>Ad soyad <input name="name" autocomplete="name" value="{{ old('name') }}" required maxlength="255"></label>
                <label>E-posta <input type="email" name="email" autocomplete="email" value="{{ old('email') }}" required maxlength="254"></label>
                <label>Telefon <input type="tel" name="phone" autocomplete="tel" value="{{ old('phone') }}" maxlength="50"></label>
                @if ($profile === 'saglik')
                    <input type="hidden" name="subject" value="İletişim talebi">
                    <p class="sector-form-wide">Klinik ekibi size ulaşacaktır. Sağlık bilgilerinizi bu formda paylaşmayın.</p>
                @else
                    <label>Konu <input name="subject" value="{{ old('subject') }}" required maxlength="255"></label>
                    <label class="sector-form-wide">Mesaj <textarea name="message" rows="5" maxlength="5000" required>{{ old('message') }}</textarea></label>
                @endif
                <input type="text" name="website" hidden tabindex="-1" autocomplete="off">
                <div class="sector-form-wide sector-form-submit"><button class="sector-action">Mesaj gönder</button></div>
            </form>
        </section>
    </div>
@endsection
