<dialog id="request-dialog" aria-labelledby="request-title">
    <button type="button" class="circle close" data-close aria-label="Kapat"><svg><use href="#close"/></svg></button>
    <div class="inside">
        <div class="over"><span></span>Gülüm Pekcan Dans Okulu</div>
        <h2 id="request-title">Bilgi talebi</h2>
        <form action="{{ route('demo.dance.request') }}" method="post" id="inquiry">
            @csrf
            <input type="hidden" name="ticket" value="{{ \Illuminate\Support\Str::uuid() }}">
            <input type="text" name="website" autocomplete="off" tabindex="-1" hidden aria-hidden="true">
            <div class="fields">
                <label>Talebiniz
                    <select name="kind" required>
                        @foreach(\App\Support\DanceSchool::REQUESTS as $value=>$label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Eğitim
                    <select name="program" required>
                        <option>Genel bilgi</option>
                        @foreach ($courses as $course)<option>{{ $course['title'] }}</option>@endforeach
                        @foreach ($activities as $activity)<option>{{ $activity }}</option>@endforeach
                    </select>
                </label>
                <label>Ad soyad
                    <input name="name" required minlength="2" maxlength="100" autocomplete="name" placeholder="Yetişkin veya veli">
                </label>
                <label>Telefon
                    <input name="phone" type="tel" required autocomplete="tel" maxlength="28" placeholder="05XX XXX XX XX">
                </label>
                <label>E-posta (isteğe bağlı)
                    <input name="email" type="email" maxlength="150" autocomplete="email" placeholder="ornek@eposta.com">
                </label>
                <label>Uygun zaman
                    <select name="time"><option>Fark etmez</option><option>Sabah</option><option>Öğleden sonra</option><option>Akşam</option></select>
                </label>
            </div>
            <label>Notunuz (isteğe bağlı)
                <textarea name="message" maxlength="1200" rows="2" placeholder="Çocuklara ait kişisel bilgileri yazmayın."></textarea>
            </label>
            <label class="consent">
                <input type="checkbox" name="consent" value="1" required>
                <span>Talebimin yalnızca MoonPik demo panelinde saklanmasını kabul ediyorum. Okula bildirim gitmez ve kesin kayıt yapılmaz. Deneme için örnek bilgiler kullanabilirsiniz.</span>
            </label>
            <p role="alert" id="request-error" hidden></p>
            <button type="submit" class="btn wine"><span>Talebi gönder</span><svg><use href="#arrow"/></svg></button>
        </form>
        <div id="received" hidden role="status" tabindex="-1">
            <p>Talebiniz MoonPik demo paneline kaydedildi. Okula bildirim gönderilmedi.</p>
            <button type="button" class="btn wine" data-close>Tamam</button>
        </div>
    </div>
</dialog>
