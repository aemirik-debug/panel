<article class="desk desk-section">
    <small>Metin önizlemesi · Kaydetmeden önce kontrol edin</small>
    <h2>{{ $get('title') ?: 'Başlığınız burada görünecek' }}</h2>
    <p>{{ $get('summary') }}</p>
    <p class="desk-article">{{ $get('body') }}</p>
    <small>{{ match ($get('publication_choice')) {'now'=>'Kaydedince yayınlanır.', 'later'=>'Seçtiğiniz saatte yayınlanır.', 'keep'=>'Önceki yayın zamanı korunur.', default=>'Taslak olarak saklanır.'} }}</small>
</article>
