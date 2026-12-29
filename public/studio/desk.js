(() => {
    const normalize = str => str.toLocaleLowerCase('tr-TR').replace(/ı/g,'i').normalize('NFD').replace(/[\u0300-\u036f]/g,'').replace(/[^a-z0-9 ]/g,' ');
    const speech = (parent, apply, feedback) => {
        const Engine = window.SpeechRecognition || window.webkitSpeechRecognition;
        if (!Engine || !window.isSecureContext) {
            feedback('Ses tanıma burada kullanılamıyor. Klavyenizdeki mikrofonu kullanabilir veya yazabilirsiniz.');
            return;
        }
        if (!window.confirm('Türkçe konuşma tanınacak. Tarayıcınız sesi kendi konuşma hizmetine gönderebilir. Yalnızca metin alanı doldurulur. Devam edilsin mi?')) return;
        const rec = new Engine();
        rec.lang = 'tr-TR'; rec.interimResults = false; rec.continuous = false;
        let heard = false;
        const fail = () => feedback('Ses alınamadı. Mikrofon iznini kontrol edin veya yazın.');
        rec.onresult = event => {
            heard = true;
            if (parent.isConnected) apply(event.results[0][0].transcript);
            feedback('');
        };
        rec.onerror = fail;
        rec.onend = () => {parent.disabled=false;if(!heard)fail();};
        feedback('Dinliyorum…');
        try { rec.start(); parent.disabled=true; } catch { fail(); parent.disabled=false; }
    };
    window.moonDesk = () => ({
        q:'', more:false, step:0, intro:false, notice:'',
        init() { try {this.intro = localStorage.getItem(this.$root.dataset.intro)!=='done';} catch {} },
        done() { this.intro=false; try {localStorage.setItem(this.$root.dataset.intro,'done');} catch {} },
        listen(el) { speech(el, val=>{this.q=val}, note=>{this.notice=note}); },
        matches(el) {
            const text=normalize(el.dataset.terms);
            const input = normalize(this.q);
            if (/telefon|numara|whatsapp|adresim/.test(input) && /duzelt|degis|guncel|numara|adresim/.test(input) && this.$refs.results?.querySelector('[data-key="info"]')) return el.dataset.key === 'info';
            if (/yaptigim|fotograf|resim|video/.test(input) && /paylas|ekle|yukle/.test(input) && this.$refs.results?.querySelector('[data-key="new"]')) return el.dataset.key === 'new';
            if (/fiyat|ucret|tutar/.test(input) && this.$refs.results?.querySelector('[data-key="prices"]')) return el.dataset.key==='prices';
            const words=normalize(this.q).split(/\s+/).filter(w=>w.length>1 && !/^(ist|ben|bir|nas|ner|degis|ekle|yap|guncel|gore|duzenl|lutfen)/.test(w));
            if (!words.length) return text.includes(normalize(this.q).trim());
            return words.some(w=>text.includes(w.slice(0,Math.min(w.length,5))));
        },
        hasResult(){ return Array.from(this.$refs.results?.children || []).some(el=>this.matches(el)); },
        firstResult() {
            const hits = Array.from(this.$refs.results.children).filter(el=>this.matches(el));
            if (this.q.trim() && hits.length===1) hits[0].click();
            else if (hits.length) hits[0].focus();
        }
    });
    window.deskDictate = el => {
        const input=document.getElementById('desk-brief');
        speech(el,val=>{input.value=(input.value+' '+val).trim().substring(0,1500);input.dispatchEvent(new Event('input',{bubbles:true}));},
            note=>{document.getElementById('voice-result').textContent=note;});
    };
})();
