@use('App\Support\DeskMenu')
@use('App\Support\DeskUndo')
@use('App\Support\DeskInbox')
@use('App\Filament\App\Pages\SectorRequests')
<x-filament-panels::page>
    <div class="desk desk-detail" x-on:desk-top.window="window.scrollTo(0,0)" x-data>
        <div class="desk-line">
            <a class="desk-link" href="{{ url('/yonetim') }}"><x-heroicon-o-arrow-left/>Başlangıç</a>
            @if ($screen!=='rehber')<a class="desk-link" href="{{ DeskMenu::link('rehber') }}">Nasıl yapılır?</a>@endif
        </div>
        <h1>{{ ['fiyatlar'=>'Fiyatlarım','talepler'=>'Gelen talepler','isletme'=>'İşletme bilgilerim','paylas'=>$rowId?'Paylaşımı düzenle':'Yeni paylaşım','liste'=>'Paylaşımlarım','rehber'=>'Nasıl yapılır?'][$screen] }}</h1>
        @if ($errors->any())<div class="desk-alert" role="alert">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
        @if ($message || session('desk_notice'))<div class="desk-msg" role="status">{{ $message ?: session('desk_notice') }}</div>@endif
        @if (DeskUndo::available() && !$preview && !$rowId)
            <button class="desk-link" type="button" wire:click="undo" wire:confirm="Bu oturumdaki son kayıt işlemi geri alınacak. Yeni bir yayınsa taslağa dönecek. Devam edilsin mi?"><x-heroicon-o-arrow-uturn-left/>Geri al · {{ DeskUndo::label() }}</button>
        @endif
        @switch($screen)
            @case('fiyatlar')
                @include('filament.desk.prices')
                @break
            @case('talepler')
                @include('filament.desk.inbox')
                @break
            @case('isletme')
                <p>Müşterilerinize göstermek istediğiniz iletişim bilgilerini girin.</p>
                <form class="desk-box" wire:submit="saveInfo">
                    @if (tenant()->hasModule('settings'))
                        <label>İşletme adı<input type="text" wire:model="name" autocomplete="organization" required maxlength="255"></label>
                        <label>Telefon<input type="tel" wire:model="phone" autocomplete="tel" maxlength="30" placeholder="05XX XXX XX XX"></label>
                        <label>E-posta<input type="email" wire:model="email" autocomplete="email" maxlength="255"></label>
                        <label>Adres<textarea rows="3" wire:model="address" maxlength="255" autocomplete="street-address"></textarea></label>
                    @endif
                    @if (tenant()->hasModule('social_media'))
                        <label>WhatsApp numarası<input type="tel" wire:model="whatsapp" maxlength="30" placeholder="05XX XXX XX XX">
                            <small>Türkiye numaralarına 90 kodunu otomatik ekleriz. Yurt dışı için ülke kodunu yazın.</small></label>
                    @endif
                    <button class="desk-btn desk-control" type="submit" wire:loading.attr="disabled">Bilgileri kaydet</button>
                </form>
                @break
            @case('paylas')
                @include('filament.desk.compose')
                @break
            @case('liste')
                <div class="desk-row"><a class="desk-btn" href="{{ DeskMenu::link('paylas') }}">Yeni paylaşım</a>
                    <a class="desk-link" href="{{ \App\Filament\App\Pages\PublicationPlanner::getUrl() }}">Yayın takvimi</a></div>
                <p>Ana sayfada son üç yayın görünür. Taslakları yalnızca siz ve yöneticileriniz görür.</p>
                <div class="desk-list">
                @forelse($posts as $post)
                    <article class="desk-line-item" wire:key="post-{{ $post->id }}">
                        <div><b>{{ $post->title }}</b><small>{{ $post->label() }} {{ $post->published_at?->timezone('Europe/Istanbul')->format('d.m.Y H:i') }}</small></div>
                        <div class="desk-row">
                            @if ($post->label()==='Yayında')<a href="{{ route('desk.show',$post->slug) }}" target="_blank" rel="noopener" class="desk-link">Sitede gör</a>@endif
                            <a class="desk-secondary" href="{{ DeskMenu::link('paylas',['id'=>$post->id]) }}">Düzenle</a>
                        </div>
                    </article>
                @empty
                    <div class="desk-box">Henüz paylaşım yok. İlk işinizin fotoğrafını ekleyerek başlayın.</div>
                @endforelse
                {{ $posts->links() }}
                </div>
                @break
            @case('rehber')
                @include('filament.desk.guide')
                @break
        @endswitch
    </div>
</x-filament-panels::page>
