/*
 * Nova Theme – JavaScript-Einstiegspunkt
 * ---------------------------------------------------------------
 * Alle Plugins werden per dynamischem Import registriert. Der Code
 * wird dadurch nur geladen, wenn das passende Element existiert
 * (Code-Splitting → kleineres Haupt-Bundle, schnellerer Seitenaufbau).
 */
const PluginManager = window.PluginManager;

PluginManager.register(
    'NovaCompactHeader',
    () => import('./plugin/nova-compact-header.plugin'),
    'body.nova-compact-header'
);

PluginManager.register(
    'NovaLoaderBar',
    () => import('./plugin/nova-loader-bar.plugin'),
    'body.nova-loader-bar'
);

PluginManager.register(
    'NovaReveal',
    () => import('./plugin/nova-reveal.plugin'),
    'body.nova-animations'
);

PluginManager.register(
    'NovaConfetti',
    () => import('./plugin/nova-confetti.plugin'),
    'body.nova-confetti'
);

PluginManager.register(
    'NovaRecentlyViewed',
    () => import('./plugin/nova-recently-viewed.plugin'),
    '[data-nova-recently-viewed]'
);

/*
 * Leere Absätze in Nova-Bausteinen der Erlebniswelten entfernen.
 * Aus anderen Programmen kopierte Texte enthalten oft <p> ohne Inhalt; deren Abstände
 * summieren sich in Karten und Bändern zu großen Lücken. Absätze mit Bild, Video oder
 * Formularfeld bleiben unangetastet.
 */
document.querySelectorAll('.cms-block[class*="nova-"] .cms-element-text p').forEach((p) => {
    const text = p.textContent.replace(/[\s ]/g, '');
    if (text === '' && !p.querySelector('img, picture, video, iframe, svg, input, button')) {
        p.remove();
    }
});

/*
 * Lieferland merken: Die Wahl wird ein Jahr im Cookie „nova-country“ gespeichert
 * (vom Kunden selbst gewählte Einstellung, technisch erforderlich). Beginnt später eine
 * neue Sitzung mit dem Standardland, wird das gemerkte Land einmal still eingestellt.
 */
const novaCountry = document.querySelector('[data-nova-country]');
if (novaCountry) {
    const form = novaCountry.querySelector('form');
    form.addEventListener('submit', (e) => {
        const id = e.submitter && e.submitter.name === 'countryId' ? e.submitter.value : '';
        if (id) {
            document.cookie = `nova-country=${id}; max-age=31536000; path=/; SameSite=Lax`;
        }
    });

    const saved = (document.cookie.match(/(?:^|; )nova-country=([0-9a-f]{32})/) || [])[1];
    if (saved && saved !== novaCountry.dataset.novaCountry
        && form.querySelector(`button[name="countryId"][value="${saved}"]`)
        && !sessionStorage.getItem('nova-country-tried')) {
        sessionStorage.setItem('nova-country-tried', '1');
        const body = new FormData();
        body.append('countryId', saved);
        fetch(form.action, { method: 'POST', body, credentials: 'same-origin' })
            .then(() => window.location.reload());
    }
}

/*
 * „Angemeldet bleiben“: Liegt das Merk-Cookie vor, fragt die Seite höchstens einmal
 * pro Stunde und Tab beim Server nach, ob der Kunde wieder angemeldet werden kann.
 */
const novaRemember = document.querySelector('[data-nova-remember-url]');
if (novaRemember && /(?:^|; )nova-remember-hint=1/.test(document.cookie)) {
    const last = Number(sessionStorage.getItem('nova-remember-tried') || 0);
    if (Date.now() - last > 3600000) {
        sessionStorage.setItem('nova-remember-tried', String(Date.now()));
        fetch(novaRemember.dataset.novaRememberUrl, { method: 'POST', credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then((r) => (r.ok ? r.json() : {}))
            .then((d) => d.reload && window.location.reload());
    }
}

/*
 * Wunschtag (Kurier o. Ä.): nie vorbelegen und nur Montag bis Freitag zulassen.
 * Shopwares Formular-Speicher (localStorage) würde sonst einen Wunschtag aus einem früheren Besuch eintragen.
 */
const novaDate = document.getElementById('novaDeliveryDate');
if (novaDate) {
    const clear = () => {
        Object.keys(localStorage).filter((k) => k.endsWith('novaDeliveryDate')).forEach((k) => localStorage.removeItem(k));
        novaDate.value = '';
    };
    clear();
    window.addEventListener('load', clear);
    novaDate.addEventListener('change', () => {
        const day = novaDate.valueAsDate ? novaDate.valueAsDate.getUTCDay() : 1;
        novaDate.setCustomValidity(day === 0 || day === 6 ? (novaDate.dataset.weekendMessage || 'Mo–Fr') : '');
        novaDate.reportValidity();
    });
}

/*
 * Lieferland: „Weitere Länder anzeigen“ klappt die übrigen Länder samt Suchfeld auf.
 * Über das Dokument verdrahtet, weil Shopware das Handy-Menü beim Öffnen als Kopie einfügt.
 */
const novaNorm = (t) => t.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();
const novaItems = (list) => [...list.querySelectorAll('li.top-bar-list-item')];
document.addEventListener('click', (e) => {
    const btn = e.target.closest('.nova-country-more');
    if (!btn) {
        return;
    }
    const list = btn.closest('ul');
    list.querySelectorAll('.nova-country-extra').forEach((li) => li.classList.remove('d-none'));
    btn.parentElement.classList.add('d-none');
    list.querySelector('.nova-country-search')?.focus();
});
// Suche ohne Rücksicht auf Groß-/Kleinschreibung und Akzente („oster“ findet „Österreich“)
document.addEventListener('input', (e) => {
    if (!e.target.matches('.nova-country-search')) {
        return;
    }
    const q = novaNorm(e.target.value);
    novaItems(e.target.closest('ul')).forEach((li) => li.classList.toggle('d-none', q !== '' && !novaNorm(li.textContent).includes(q)));
});
// Enter wählt das Land nur bei genau einem Treffer – sonst würde das Formular mit dem ersten Land abgeschickt
document.addEventListener('keydown', (e) => {
    if (e.key !== 'Enter' || !e.target.matches('.nova-country-search')) {
        return;
    }
    e.preventDefault();
    const hits = novaItems(e.target.closest('ul')).filter((li) => !li.classList.contains('d-none'));
    if (hits.length === 1) {
        hits[0].querySelector('button').click();
    }
});
