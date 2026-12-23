@extends('themes.corporate_v2.layout')
@section('title', 'İletişim')

@section('content')
    @php
        $isStudio = \App\Support\MoonPikStudio::active();
        $subject = $isStudio && is_string(request('konu')) ? mb_substr(request('konu'), 0, 255) : '';
        $hint = match (true) {
            str_starts_with($subject, 'CRM') => 'Kaç kişi satış yapıyor? Talepleri bugün nerede takip ediyorsunuz?',
            str_starts_with($subject, 'Mobil oyun') => 'Nasıl bir oyun hayal ediyorsunuz? Oyuncu bir turda ne yapacak?',
            str_starts_with($subject, 'Pazaryeri') => 'Tek mağaza mı, çok satıcı mı? Hangi ürünleri satacaksınız?',
            str_starts_with($subject, 'Yapay zekâ') => 'Hangi tekrarlayan işi azaltmak istiyorsunuz? Veriniz nerede tutuluyor?',
            default => 'Projenizi kim kullanacak? Bugün en çok hangi iş zaman alıyor? İlk sürümde neyi çözmek istersiniz?',
        };
        $phoneLink = preg_replace('/[^0-9+]/', '', (string) $settings?->phone);
        $mapLinks = $maps->map(function ($map) {
            if (! preg_match('/\bsrc=["\x27]([^"\x27]+)["\x27]/i', (string) $map->iframe_code, $match)) {
                return null;
            }

            $url = html_entity_decode($match[1]);
            $host = parse_url($url, PHP_URL_HOST);

            if ($url === 'https://maps.google.com/maps?q=Istanbul&output=embed'
                || parse_url($url, PHP_URL_SCHEME) !== 'https'
                || ! in_array($host, ['www.google.com', 'maps.google.com', 'maps.google.com.tr', 'www.openstreetmap.org'], true)) {
                return null;
            }

            return ['title' => $map->title, 'url' => $url];
        })->filter();
    @endphp
    <x-site.page-header :title="$isStudio ? 'Projenizi anlatın' : 'İletişim'" />
    <div class="site-shell grid gap-5 pb-14 md:grid-cols-[minmax(0,2fr)_minmax(0,1fr)]">
        <form action="/iletisim" method="post" class="site-card grid gap-5 p-6 md:p-9">
            @csrf
            <h2 class="site-heading">{{ $isStudio ? 'Teklif isteyin' : 'Bize yazın' }}</h2>
            @if (session('success'))<p class="rounded-xl bg-emerald-50 p-3 text-sm" role="status">{{ session('success') }}</p>@endif
            @if ($errors->any())
                <div class="rounded-xl bg-red-50 p-3 text-sm text-red-900" role="alert">
                    <p class="font-semibold">Lütfen form alanlarını kontrol edin.</p>
                    <ul class="mt-2 list-disc ps-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            <div class="grid gap-4 sm:grid-cols-2">
                <label class="grid gap-2 text-sm font-medium">Adınız <input class="site-field" name="name" autocomplete="name" maxlength="255" value="{{ old('name') }}" required></label>
                <label class="grid gap-2 text-sm font-medium">E-posta <input class="site-field" name="email" type="email" autocomplete="email" maxlength="255" value="{{ old('email') }}" required></label>
                <label class="grid gap-2 text-sm font-medium">Telefon (isteğe bağlı) <input class="site-field" name="phone" type="tel" autocomplete="tel" maxlength="50" value="{{ old('phone') }}"></label>
                <label class="grid gap-2 text-sm font-medium">Konu <input class="site-field" name="subject" maxlength="255" value="{{ old('subject', $subject) }}" required></label>
            </div>
            <label class="grid gap-2 text-sm font-medium">Mesajınız <textarea class="site-field" name="message" rows="6" required>{{ old('message') }}</textarea></label>
            <div><button class="site-button site-button-primary" type="submit">{{ $isStudio ? 'Talebimi gönder' : 'Mesaj gönder' }}</button></div>
        </form>
        @if ($settings?->address || $phoneLink || $settings?->email || $mapLinks->isNotEmpty())
            <aside class="site-card grid content-start gap-5 self-start p-6">
                <h2 class="text-xl font-semibold">İletişim bilgileri</h2>
                <address class="grid gap-2 text-sm leading-relaxed not-italic text-muted">
                    @if ($settings?->address)<p>{{ $settings->address }}</p>@endif
                    @if ($phoneLink)<a class="site-link" href="tel:{{ $phoneLink }}">{{ $settings->phone }}</a>@endif
                    @if ($settings?->email)<a class="site-link break-words" href="mailto:{{ $settings->email }}">{{ $settings->email }}</a>@endif
                </address>
                @foreach ($mapLinks as $map)
                    <iframe class="aspect-[4/3] w-full rounded-xl" title="{{ $map['title'] ?: 'Konum haritası' }}"
                        src="{{ $map['url'] }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                @endforeach
            </aside>
        @elseif ($isStudio)
            <aside class="orbit-brief">
                <img src="/studio/lunar-orbit-small.webp" alt="">
                <div><h2>Nereden başlayalım?</h2>
                <p>{{ $hint }}</p>
                <p>Teknik bir dosya hazırlamanız gerekmiyor. Birkaç cümleyle başlayabiliriz.</p></div>
            </aside>
        @endif
    </div>
@endsection
