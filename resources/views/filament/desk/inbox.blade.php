@use('App\Support\DeskInbox')
@use('App\Filament\App\Pages\SectorRequests')
@if(isset($lead))
    <button type="button" wire:click="closeLead" class="desk-link">← Tüm taleplere dön</button>
    <article class="desk-box">
        <small>{{ $lead->kind ?? $lead->subject ?? 'İletişim formu' }} · {{ $lead->created_at->timezone('Europe/Istanbul')->format('d.m.Y H:i') }}</small>
        <h2>{{ $lead->name }}</h2>
        @if ($source==='request')
            <p>{{ $lead->entry?->title }} {{ $lead->quantity ? ' · Adet '.$lead->quantity : '' }}</p>
            <small>Başvuru durumu · {{ \App\Models\SectorRequest::STATUSES[$lead->status] ?? '' }}</small>
        @endif
        <p class="desk-article">{{ $lead->message ?: 'Mesaj bırakılmamış.' }}</p>
        <div class="desk-row">
            @if (preg_match('/\d/',(string)$lead->phone))<a class="desk-secondary" href="tel:{{ preg_replace('/[^\d+]/','',$lead->phone) }}"><x-heroicon-o-phone/>{{ $lead->phone }}</a>@endif
            @if(filter_var($lead->email,FILTER_VALIDATE_EMAIL))<a class="desk-link" href="mailto:{{ $lead->email }}">{{ $lead->email }}</a>@endif
        </div>
        <form wire:submit="saveLead">
            <label>Takip durumu<select wire:model="stage">@foreach (DeskInbox::STAGES as $value=>$name)<option value="{{ $value }}">{{ $name }}</option>@endforeach</select></label>
            @if ($source==='request')
                <small>Bu seçim randevu veya kontenjan onayını değiştirmez.</small>
                <a href="{{ SectorRequests::getUrl(['tableSearch'=>$lead->name]) }}" class="desk-link">Başvuruyu incele veya onayla →</a>
            @endif
            <label>Ekip notu<textarea wire:model="note" rows="4" maxlength="3000" placeholder="Örneğin yarın fiyat verilecek"></textarea><small>Müşteriye gönderilmez.</small></label>
            <button type="submit" class="desk-btn desk-control" wire:loading.attr="disabled">Takibi kaydet</button>
        </form>
    </article>
@else
    <p>Etkin formlarınızdan gelen talepleri burada takip edin. Bir talebin durumunu değiştirmek için açıp kaydedin.</p>
    <div class="desk-split"><label>Ara<input type="search" wire:model.live.debounce.350ms="queryText" maxlength="100" placeholder="İsim veya telefon"></label>
        <label>Durum<select wire:model.live="filterStage"><option value="">Tüm durumlar</option>@foreach (DeskInbox::STAGES as $value=>$name)<option value="{{ $value }}">{{ $name }}</option>@endforeach</select></label></div>
    <div class="desk-list">
        @forelse($rows as $r)
            <button type="button" class="desk-line-item" wire:key="{{ $r->source }}-{{ $r->id }}" wire:click="readLead('{{ $r->source }}',{{ $r->id }})">
                <span><small>{{ $r->source==='contact' ? 'İletişim' : 'Başvuru' }} · {{ \Carbon\Carbon::parse($r->created_at)->timezone('Europe/Istanbul')->format('d.m.Y H:i') }}</small>
                    <b>{{ $r->name }}</b><small>{{ $r->subject }}</small></span><span class="desk-pill">{{ DeskInbox::STAGES[$r->stage] }}</span>
            </button>
        @empty
            <div class="desk-box">{{ $filterStage || $queryText ? 'Bu aramaya uygun kayıt yok.' : 'Henüz talep gelmedi. Ziyaretçiler form gönderdiğinde burada görünecek.' }}</div>
        @endforelse
        {{ $rows->links() }}
    </div>
@endif
