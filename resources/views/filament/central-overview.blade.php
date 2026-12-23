@use('App\Filament\Admin\Resources\TenantResource')
@use('App\Filament\Admin\Resources\SupportTicketCentralResource')
@use('App\Models\SupportTicket')

<div class="mp-pair">
    @if ($supportUrl)
        <section class="mp-block">
            <header><h2>Açık destek talepleri</h2><a href="{{ $supportUrl }}">Tümü <x-heroicon-o-arrow-right/></a></header>
            @forelse ($tickets as $ticket)
                <a class="mp-row" href="{{ SupportTicketCentralResource::getUrl('edit', ['record' => $ticket]) }}">
                    <span class="mp-icon"><x-heroicon-o-chat-bubble-left-right/></span>
                    <span class="mp-txt"><strong>{{ $ticket->title }}</strong><small>{{ $ticket->tenant_domain }} · {{ $ticket->updated_at?->format('d.m.Y') }}</small></span>
                    <span @class(['mp-tag', 'mp-attention' => ! $ticket->is_read])>{{ $ticket->is_read ? SupportTicket::getStatusLabel($ticket->status) : 'Okunmadı' }}</span>
                </a>
            @empty
                <div class="mp-empty"><x-heroicon-o-inbox/><strong>Açık talep yok</strong>Yeni müşteri talepleri burada görünecek.</div>
            @endforelse
        </section>
    @endif

    @if ($siteUrl)
        <section class="mp-block">
            <header><h2>Son eklenen siteler</h2><a href="{{ $siteUrl }}">Tümü <x-heroicon-o-arrow-right/></a></header>
            @forelse ($sites as $site)
                <a class="mp-row" href="{{ TenantResource::getUrl('edit', ['record' => $site]) }}">
                    <span class="mp-icon"><x-heroicon-o-globe-alt/></span>
                    <span class="mp-txt"><strong>{{ $site->domains->first()?->domain ?: 'Alan adı eksik' }}</strong><small>{{ $site->id }} · {{ $site->created_at?->format('d.m.Y') }}</small></span>
                    <span class="mp-tag">{{ match ($site->package) { 'baslangic' => 'Başlangıç', 'kurumsal' => 'Kurumsal', 'pro', 'profesyonel' => 'Pro', default => 'Diğer' } }}</span>
                </a>
            @empty
                <div class="mp-empty"><x-heroicon-o-globe-alt/><strong>İlk sitenizi ekleyin</strong>Müşteri kodunu, paketi ve alan adını girerek başlayın.</div>
            @endforelse
        </section>
    @endif
</div>
<section class="mp-block mp-help">
    <h2>Yeni bir site açarken</h2>
    <ol>
        <li><strong>Müşteri kodu</strong>Her siteye kalıcı ve benzersiz bir kod verin.</li>
        <li><strong>Paket ve tema</strong>Müşterinin kullanacağı modülleri ve görünümü seçin.</li>
        <li><strong>Alan adı</strong>DNS ve HTTPS bağlantısını kontrol edip siteyi ve /yonetim ekranını açın.</li>
    </ol>
</section>
