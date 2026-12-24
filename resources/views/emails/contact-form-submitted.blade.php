<h2>{{ $kind === 'test' ? 'E-posta bağlantınız çalışıyor' : 'Web sitenize yeni bir form geldi' }}</h2>
<p><strong>Site:</strong> {{ $siteLabel ?: 'MoonPik' }}</p>
@if ($submission)
    <p><strong>Kayıt numarası:</strong> #{{ $submission->getKey() }}</p>
    @unless ($private)
        <p><strong>Form:</strong> {{ $submission->form_name ?? $submission->kind ?? 'İletişim formu' }}</p>
        <p><strong>Ad Soyad:</strong> {{ $submission->name }}</p>
        <p><strong>E-posta:</strong> {{ $submission->email }}</p>
        @if ($submission->phone)<p><strong>Telefon:</strong> {{ $submission->phone }}</p>@endif
        @if ($submission->subject ?? null)<p><strong>Konu:</strong> {{ $submission->subject }}</p>@endif
        @if ($submission->message)<p style="white-space:pre-line">{{ $submission->message }}</p>@endif
    @endunless
    <p>Kaydın tamamına sitenizin yönetim panelinden ulaşabilirsiniz.</p>
@else
    <p>Bu mesaj, form bildirimleri için kayıtlı gönderim ayarlarıyla gönderildi.</p>
@endif
