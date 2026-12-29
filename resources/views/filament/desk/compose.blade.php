@use('App\Support\DeskMenu')
@php
    $choices = ['now'=>'Hemen yayınla','later'=>'İleri bir tarihte yayınla','draft'=>'Taslak olarak kaydet'];
    $postKey = $rowId ? \App\Models\DeskPost::findOrFail($rowId)->slug : null;
@endphp
<div x-data="{uploading:false,progress:0}" x-on:livewire-upload-start="uploading=true;progress=0" x-on:livewire-upload-finish="uploading=false" x-on:livewire-upload-error="uploading=false" x-on:livewire-upload-cancel="uploading=false" x-on:livewire-upload-progress="progress=$event.detail.progress">
    @if (!$preview)
        <p>Yaptığınız bir işi, duyuruyu veya etkinliği paylaşın. Sitede görünmeden önce son halini kontrol edeceksiniz.</p>
        <div class="desk-box">
            <h2>Fotoğraflar ve kısa videolar</h2>
            <div @if (empty($existing)) data-mp-desk data-mp-frame="1600x1000" @endif>
                @if (empty($existing))
                    <label class="desk-line" style="min-height:44px;justify-content:flex-start">
                        <input type="checkbox"> İlk fotoğrafı kapak için düzenle
                    </label>
                @endif
            <label class="desk-file">Telefondan veya bilgisayardan seçin
                <input type="file" multiple accept="image/jpeg,image/png,image/webp,video/mp4,video/webm" wire:model="uploads">
                <small>En fazla 8 dosya. Her biri 12 MB’a kadar JPG, PNG, WebP, MP4 veya WebM. İlk dosya kapakta görünür.</small>
            </label>
            </div>
            <div x-show="uploading" role="status" x-cloak>Yükleniyor <span x-text="progress+'%'"></span></div>
        </div>
    @else
        <div class="desk-line"><h2>Önizleme</h2><button class="desk-link" type="button" wire:click="revise">Düzenlemeye dön</button></div>
        <div class="desk-box"><h2>{{ $headline }}</h2><p class="desk-article">{{ $body }}</p></div>
    @endif
    <div class="desk-media">
        @foreach ($existing as $i=>$medium)
            @php($url = \Illuminate\Support\Facades\URL::temporarySignedRoute('desk.media',now()->addMinutes(30),[$postKey,$i]))
            <div wire:key="kept-{{ $i }}">
                @if (str_starts_with($medium['type'],'video/'))<video playsinline controls src="{{ $url }}"></video>@else<img src="{{ $url }}" alt="{{ $medium['alt'] }}">@endif
                @if (!$preview)<button class="desk-link" type="button" wire:click="removeFile({{ $i }},true)">Listeden çıkar</button>@endif
            </div>
        @endforeach
        @foreach ($uploads as $i=>$file)
            @continue(!$file instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile)
            <div wire:key="new-{{ $i }}-{{ $file->getFilename() }}">
                @if (in_array($file->getMimeType(),['image/jpeg','image/png','image/webp','video/mp4','video/webm']) && $file->isPreviewable())
                    @if (str_starts_with($file->getMimeType(),'video/'))<video playsinline controls src="{{ $file->temporaryUrl() }}"></video>
                    @else<img src="{{ $file->temporaryUrl() }}" alt="{{ $alt }}">@endif
                @endif
                <small>{{ $file->getClientOriginalName() }}</small>
                @if (!$preview)<button class="desk-link" type="button" wire:click="removeFile({{ $i }},false)">Listeden çıkar</button>@endif
            </div>
        @endforeach
    </div>
    @if (!$preview)
        <details class="desk-box" wire:key="desk-notes">
            <summary>Yazarak veya konuşarak taslak hazırla</summary>
            <p>Ne yaptınız? Hangi bölgede, hangi malzemelerle? Kişisel bilgi eklemeyin.</p>
            <label>Kısa not<textarea id="desk-brief" wire:model="brief" maxlength="1500" rows="3" placeholder="Amasya’da beyaz lake mutfak dolabını teslim ettik."></textarea></label>
            <button type="button" class="desk-link" x-on:click="deskDictate($el)"><x-heroicon-o-microphone/>Konuşarak yaz</button>
            <p id="voice-result" role="status" wire:ignore></p>
            <small>Öneri aşağıdaki metinlerin yerini alır. Fotoğraf ve videolar yapay zekâya gönderilmez.</small>
            <div class="desk-row">
                <button type="button" class="desk-secondary" wire:click="suggest(false)" wire:loading.attr="disabled">Yerel taslak hazırla</button>
                @if (config('services.openai.key'))
                    <button type="button" class="desk-btn" wire:click="suggest(true)" wire:confirm="Sadece kısa notunuz metin önerisi için OpenAI hizmetine iletilecek. Devam edilsin mi?" wire:loading.attr="disabled">Yapay zekâ ile yaz</button>
                @else
                    <small>Yapay zekâ bağlantısı kapalı. Yerel taslak, yazdığınız notu başlığa ve açıklama alanlarına yerleştirir.</small>
                @endif
            </div>
            <span wire:loading wire:target="suggest" role="status">Öneri hazırlanıyor…</span>
        </details>
        <form wire:submit="reviewPost">
            <div class="desk-box">
                <label>Başlık<input wire:model="headline" maxlength="160" placeholder="Yaptığınız işin veya duyurunun adı" required></label>
                <label>Açıklama<textarea wire:model="body" rows="4" maxlength="5000" placeholder="İsterseniz ayrıntı ekleyin"></textarea></label>
                <details><summary>Arama açıklaması ve sosyal medya metni</summary>
                    <label>Arama sonucu açıklaması<textarea wire:model="description" rows="2" maxlength="165"></textarea></label>
                    <label>Kapak görseli açıklaması<input wire:model="alt" maxlength="180"><small>Fotoğrafta görünenleri kısaca anlatın.</small></label>
                    <label>Sosyal medya için öneri<textarea wire:model="social" rows="3" maxlength="700"></textarea><small>Yalnızca siz görürsünüz. Başka bir hesaba gönderilmez.</small></label>
                </details>
            </div>
            <fieldset class="desk-box"><h2>Ne zaman görünsün?</h2>
                @foreach($choices as $value=>$text)<label class="desk-option"><input type="radio" wire:model.live="mode" value="{{ $value }}">{{ $text }}</label>@endforeach
                @if($mode==='later')<label>Yayın zamanı · Türkiye saati<input type="datetime-local" wire:model="when" required></label>@endif
            </fieldset>
            <button type="submit" class="desk-btn desk-control" x-bind:disabled="uploading" wire:loading.attr="disabled">Önizle ve devam et →</button>
        </form>
    @else
        <div class="desk-box">
            <h2>{{ $choices[$mode] }}</h2>
            <p>{{ match($mode){'later'=>'Türkiye saatiyle '.str_replace('T',' ',$when),'draft'=>'Sitede görünmez. Daha sonra düzenleyebilirsiniz.',default=>'Onayınızdan sonra ana sayfadaki son paylaşımlar arasında yer alır.'} }}</p>
            @if($social)<details><summary>Sosyal medya önerisi</summary><p>{{ $social }}</p></details>@endif
            <button class="desk-btn desk-control" type="button" wire:click="savePost" wire:loading.attr="disabled">{{ $mode==='later' ? 'Yayın zamanını onayla' : $choices[$mode] }}</button>
            <button class="desk-link desk-control" type="button" wire:click="revise">Düzenlemeye dön</button>
        </div>
    @endif
</div>
