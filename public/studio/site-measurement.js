(() => {
    const panel = document.querySelector('[data-site-measurement]');
    const settingsButton = document.querySelector('[data-consent-open]');
    if (!panel || !settingsButton) return;

    const {ga, pixel, lead} = panel.dataset;
    const key = 'moonpik-privacy-v1';
    const pageLocation = new URL(location.pathname, location.origin).href;
    let choice = null;
    let googleStarted = false;
    let metaStarted = false;

    const load = (url) => {
        const script = document.createElement('script');
        script.src = url;
        script.async = true;
        script.referrerPolicy = 'no-referrer';
        document.head.append(script);
    };

    const firstLead = (channel) => {
        const id = `${key}-${channel}-${lead}`;
        if (!lead) return false;
        try {
            if (sessionStorage.getItem(id)) return false;
            sessionStorage.setItem(id, '1');
            return true;
        } catch { return false; }
    };

    // Only count actions after the existing analytics opt-in. Never send the link or visitor details.
    let viewed = false;
    const count = event => {
        if (!ga || !choice?.analytics || !panel.dataset.count) return;
        const body = new URLSearchParams({_token:panel.dataset.token, event, analytics:'yes'});
        fetch(panel.dataset.count, {method:'POST', body, credentials:'same-origin', keepalive:true}).catch(()=>{});
    };
    const view = () => {
        if (!viewed && choice?.analytics) { count('views'); viewed=true; }
    };
    document.addEventListener('click', e => {
        const a = e.target.closest('a[href]');
        if (!a || !e.isTrusted) return;
        if (a.protocol === 'tel:') count('calls');
        else if (a.protocol === 'whatsapp:' || /^(wa\.me|(?:api\.|web\.|www\.)?whatsapp\.com)$/i.test(a.hostname)) count('whatsapp');
    }, true);

    const google = () => {
        if (!ga || !choice.analytics || googleStarted) return;
        googleStarted = true;
        window[`ga-disable-${ga}`] = false;
        window.dataLayer = window.dataLayer || [];
        function gtag() { window.dataLayer.push(arguments); }
        const denied = {ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied'};
        gtag('consent', 'default', {...denied, analytics_storage: 'denied'});
        gtag('consent', 'update', {...denied, analytics_storage: 'granted'});
        gtag('js', new Date());
        gtag('config', ga, {page_location: pageLocation, page_referrer: '', allow_google_signals: false, allow_ad_personalization_signals: false});
        if (firstLead('ga')) gtag('event', 'generate_lead', {page_location: pageLocation, page_referrer: ''});
        load(`https://www.googletagmanager.com/gtag/js?id=${encodeURIComponent(ga)}`);
    };

    const meta = () => {
        if (!pixel || !choice.marketing || metaStarted) return;
        metaStarted = true;
        const fbq = window.fbq = function () {
            if (fbq.callMethod) fbq.callMethod.apply(fbq, arguments);
            else fbq.queue.push(arguments);
        };
        window._fbq = fbq;
        fbq.push = fbq;
        fbq.loaded = true;
        fbq.version = '2.0';
        fbq.queue = [];
        fbq('set', 'autoConfig', false, pixel);
        fbq('init', pixel);
        fbq('track', 'PageView');
        if (firstLead('meta')) fbq('track', 'Lead');
        load('https://connect.facebook.net/en_US/fbevents.js');
    };

    const setVisible = (open) => {
        panel.hidden = !open;
        settingsButton.hidden = open;
        settingsButton.setAttribute('aria-expanded', String(open));
    };

    try { choice = JSON.parse(localStorage.getItem(key)); } catch { /* Storage may be unavailable. */ }
    if (choice) { google(); meta(); view(); }
    setVisible(!choice);
    settingsButton.addEventListener('click', () => {
        for (const input of panel.querySelectorAll('input')) input.checked = Boolean(choice?.[input.name]);
        setVisible(true);
        panel.querySelector('input')?.focus();
    });

    for (const button of panel.querySelectorAll('[data-consent-action]')) {
        button.addEventListener('click', () => {
            const mode = button.dataset.consentAction;
            choice = Object.fromEntries([...panel.querySelectorAll('input')].map(input => [input.name, mode === 'allow' || (mode === 'save' && input.checked)]));
            try { localStorage.setItem(key, JSON.stringify(choice)); } catch { /* Current page still honors the decision. */ }
            if (googleStarted && !choice.analytics) window[`ga-disable-${ga}`] = true;
            if (metaStarted) window.fbq('consent', choice.marketing ? 'grant' : 'revoke');
            google();
            meta();
            view();
            if (googleStarted && choice.analytics) window[`ga-disable-${ga}`] = false;
            setVisible(false);
            settingsButton.focus();
        });
    }
})();
