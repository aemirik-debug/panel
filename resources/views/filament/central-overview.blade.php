@use('App\Filament\Admin\Resources\TenantResource')
@use('App\Filament\Admin\Resources\SupportTicketCentralResource')
@use('App\Models\SupportTicket')
@use('App\Support\MoonPikStudio')
@use('App\Support\SiteTheme')

@if ($siteUrl)
    <section class="mp-table-section">
        <header><h2>Müşteri Siteleri</h2><a href="{{ $siteUrl }}">Ara ve filtrele <x-heroicon-o-arrow-right/></a></header>
        @if ($sites->isNotEmpty())
            <div class="mp-table-wrap" tabindex="0" role="region" aria-label="Müşteri siteleri tablosu">
                <table class="mp-table">
                    <thead><tr><th scope="col">Site adı ve alan adı</th><th scope="col">Tema</th><th scope="col">Alan adı durumu</th><th scope="col">İşlemler</th></tr></thead>
                    <tbody>
                        @foreach ($sites as $site)
                            @php($management = TenantResource::websiteUrl($site, '/yonetim'))
                            <tr>
                                <th scope="row">
                                    {{ $site->site_label ?: $site->id }}
                                    @if ($site->domains->first())<small class="mp-code">{{ $site->domains->first()->domain }}</small>@endif
                                </th>
                                <td>{{ MoonPikStudio::active($site) ? 'MoonPik Teknoloji' : SiteTheme::options($site->theme)[$site->theme] ?? 'Kurumsal site' }}</td>
                                <td><span @class(['mp-tag', 'mp-teal-tag' => $management, 'mp-attention' => ! $management])>{{ $management ? 'Tanımlı' : 'Alan adı eksik' }}</span></td>
                                <td>
                                    @if ($management)
                                        <a href="{{ $management }}" target="_blank" rel="noopener">Yönetimi aç</a>
                                    @elseif (TenantResource::canEdit($site))
                                        <a href="{{ TenantResource::getUrl('edit', ['record' => $site]) }}">Alan adı ekle</a>
                                    @else
                                        —
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="mp-block mp-empty"><x-heroicon-o-globe-alt/><strong>Henüz müşteri sitesi yok</strong>Müşteri kodunu, paketi ve alan adını girerek başlayabilirsiniz.</div>
        @endif
    </section>

    @if ($sites->isNotEmpty())
    <section class="mp-table-section">
        <header><h2>Son eklenen siteler</h2><a href="{{ $siteUrl }}">Tüm siteler <x-heroicon-o-arrow-right/></a></header>
            <div class="mp-site-cards">
                @foreach ($sites->take(3) as $site)
                    @php($website = TenantResource::websiteUrl($site))
                    <article class="mp-block mp-site-card">
                        <header><span class="mp-code">{{ $site->id }}</span><span @class(['mp-tag', 'mp-attention' => ! $website])>{{ $website ? match ($site->package) { 'baslangic' => 'Başlangıç', 'kurumsal' => 'Kurumsal', 'pro', 'profesyonel' => 'Pro', default => 'Diğer' } : 'Alan adı eksik' }}</span></header>
                        <h3>{{ $site->domains->first()?->domain ?: $site->id }}</h3>
                        <p>{{ MoonPikStudio::active($site) ? 'MoonPik Teknoloji' : SiteTheme::options($site->theme)[$site->theme] ?? 'Kurumsal site' }}</p>
                        <div class="mp-site-links">
                            @if (TenantResource::canEdit($site))
                                <a href="{{ TenantResource::getUrl('edit', ['record' => $site]) }}">Site detayları</a>
                            @endif
                            @if ($website)
                                <a href="{{ $website }}" target="_blank" rel="noopener">Siteyi aç <x-heroicon-o-arrow-top-right-on-square/></a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
    </section>
    @endif
@endif

@if ($supportUrl)
    <section class="mp-block">
        <header><h2>Açık destek talepleri</h2><a href="{{ $supportUrl }}">Tüm talepler <x-heroicon-o-arrow-right/></a></header>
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
