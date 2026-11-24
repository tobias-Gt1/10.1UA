/**
 * End-to-end tests voor de webapplicatie en het CMS.
 *
 * Gebruik (de applicatie moet draaien, met een verse database):
 *   cd src && php bin/install.php --fresh
 *   php -S 127.0.0.1:8080 -t public dev-router.php
 *   cd ../tests && npm install && npm test
 *
 * Optioneel: BASE_URL=http://... npm test
 * Resultaten: tests/results/results.json en screenshots in tests/results/.
 */
import { createRequire } from 'node:module';
import { mkdirSync, writeFileSync, readFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import path from 'node:path';

const require = createRequire(import.meta.url);
const { chromium, devices } = require('playwright');
const here = path.dirname(fileURLToPath(import.meta.url));
const axeSource = readFileSync(require.resolve('axe-core/axe.min.js'), 'utf8');

const BASE = (process.env.BASE_URL || 'http://127.0.0.1:8080').replace(/\/$/, '');
const OUT = path.join(here, 'results');
mkdirSync(OUT, { recursive: true });

const ADMIN_USER = 'beheerder';
const START_PASSWORD = 'Oudegracht1929!';
const NEW_PASSWORD = 'Grachtwerf2027veilig';

const results = [];
let current = '';

async function test(id, name, fn) {
    current = id;
    const started = Date.now();
    try {
        const note = await fn();
        results.push({ id, name, status: 'geslaagd', note: note || '', ms: Date.now() - started });
        console.log(`✔ ${id} ${name}${note ? ` – ${note}` : ''}`);
    } catch (error) {
        results.push({ id, name, status: 'mislukt', note: String(error.message || error).split('\n')[0], ms: Date.now() - started });
        console.log(`✘ ${id} ${name} – ${error.message}`);
    }
}

function assert(condition, message) {
    if (!condition) throw new Error(message);
}

async function axe(page, label, { exclude = [] } = {}) {
    await page.evaluate(axeSource);
    const result = await page.evaluate(async (excludeList) => {
        const context = excludeList.length ? { exclude: excludeList.map((s) => [s]) } : document;
        const r = await window.axe.run(context, { runOnly: { type: 'tag', values: ['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa'] } });
        return r.violations.map((v) => ({ id: v.id, impact: v.impact, help: v.help, nodes: v.nodes.length, target: v.nodes[0]?.target?.join(' ') }));
    }, exclude);
    writeFileSync(path.join(OUT, `axe-${label}.json`), JSON.stringify(result, null, 2));
    return result;
}

const browser = await chromium.launch({ args: ['--autoplay-policy=no-user-gesture-required'] });

/* ===================================================================== */
/* Webapplicatie                                                          */
/* ===================================================================== */

const app = await browser.newContext({ viewport: { width: 1920, height: 1080 } });
app.setDefaultTimeout(10000);
const page = await app.newPage();
const consoleErrors = [];
page.on('pageerror', (e) => consoleErrors.push(e.message));
page.on('console', (m) => { if (m.type() === 'error') consoleErrors.push(m.text()); });
const dialogs = [];
page.on('dialog', async (d) => { dialogs.push(d.message()); await d.dismiss(); });

await test('A01', 'Applicatie laadt binnen 4 seconden', async () => {
    const start = Date.now();
    await page.goto(`${BASE}/`, { waitUntil: 'domcontentloaded' });
    const ms = Date.now() - start;
    await page.waitForFunction(() => !document.body.classList.contains('is-loading'));
    assert(ms < 4000, `laadtijd ${ms} ms`);
    return `DOMContentLoaded na ${ms} ms (lokaal)`;
});

await test('A02', 'Introductie (pop-up) verschijnt bij het opstarten', async () => {
    assert(await page.isVisible('#intro-dialog'), 'intro niet zichtbaar');
    const title = await page.textContent('#intro-title');
    assert(title.includes('1929'), `titel: ${title}`);
    await page.screenshot({ path: path.join(OUT, 'app-intro-1920x1080.png') });
});

await test('A03', 'Film speelt automatisch af op de achtergrond (wachtscherm)', async () => {
    await page.waitForTimeout(1500);
    const playing = await page.evaluate(() => !document.querySelector('#video').paused && document.querySelector('#video').currentTime > 0);
    assert(playing, 'video speelt niet');
});

await test('A04', 'Toegankelijkheid wachtscherm (axe, WCAG 2.1 AA)', async () => {
    const v = await axe(page, 'intro');
    assert(v.length === 0, v.map((x) => `${x.id} (${x.nodes})`).join(', '));
    return '0 overtredingen';
});

await test('A05', 'Startknop sluit de introductie', async () => {
    await page.click('#btn-start');
    await page.waitForTimeout(400);
    assert(!(await page.isVisible('#intro-dialog')), 'intro nog open');
});

await test('A06', 'Kaart toont route, boot en een marker per punt', async () => {
    const markers = await page.locator('.map-marker').count();
    const boat = await page.locator('.boat').count();
    const route = await page.locator('#map path.leaflet-interactive, #map svg path').count();
    assert(markers === 9, `markers: ${markers}`);
    assert(boat === 1, 'geen boot');
    assert(route >= 2, 'geen routelijn');
    return `${markers} markers`;
});

await test('A07', 'Boot loopt live mee met de film', async () => {
    const before = await page.evaluate(() => document.querySelector('.boat-icon').style.transform);
    await page.evaluate(() => { document.querySelector('#video').currentTime = 60; });
    await page.waitForTimeout(800);
    const after = await page.evaluate(() => document.querySelector('.boat-icon').style.transform);
    assert(before !== after, 'boot verplaatst niet');
});

await test('A08', 'Info verandert op basis van de plek in de film', async () => {
    await page.evaluate(() => { document.querySelector('#video').currentTime = 90; });
    await page.waitForFunction(() => document.querySelector('#info-name').textContent.includes('Maartensbrug'), null, { timeout: 5000 });
    return await page.textContent('#info-name');
});

await test('A09', 'Tik op marker op de kaart → vaart vooruit naar dat punt (ffwd)', async () => {
    await page.evaluate(() => { document.querySelector('#video').currentTime = 10; });
    await page.waitForTimeout(500);
    await page.locator('.map-marker', { hasText: /^5$/ }).click();
    await page.waitForFunction(() => document.querySelector('#sail-overlay').hidden && document.querySelector('#video').currentTime > 133, null, { timeout: 8000 });
    const t = await page.evaluate(() => document.querySelector('#video').currentTime);
    assert(t >= 133, `tijd ${t}`);
    return `aangekomen op ${t.toFixed(1)} s`;
});

await test('A10', 'Hoofdstukknop → vaart achteruit naar een eerder punt', async () => {
    await page.locator('.chapter', { hasText: 'De Gaardbrug' }).click();
    await page.waitForFunction(() => document.querySelector('#sail-overlay').hidden && document.querySelector('#video').currentTime < 20, null, { timeout: 8000 });
    assert((await page.textContent('#info-name')).includes('Gaardbrug'), 'info niet bijgewerkt');
    const t = await page.evaluate(() => document.querySelector('#video').currentTime);
    assert(t >= 7.5 && t < 20, `tijd ${t}`);
    return `aangekomen op ${t.toFixed(1)} s`;
});

await test('A11', 'Slepen over de film spoelt de film', async () => {
    const box = await page.locator('#video-frame').boundingBox();
    const before = await page.evaluate(() => document.querySelector('#video').currentTime);
    await page.mouse.move(box.x + box.width * 0.3, box.y + box.height * 0.5);
    await page.mouse.down();
    await page.mouse.move(box.x + box.width * 0.8, box.y + box.height * 0.5, { steps: 12 });
    await page.mouse.up();
    await page.waitForTimeout(400);
    const after = await page.evaluate(() => document.querySelector('#video').currentTime);
    assert(after - before > 15, `van ${before} naar ${after}`);
    return `${before.toFixed(1)} s → ${after.toFixed(1)} s`;
});

await test('A12', 'Afspelen/pauzeren met de knop', async () => {
    const isPaused = () => page.evaluate(() => document.querySelector('#video').paused);
    const start = await isPaused();
    await page.click('#btn-play');
    const middle = await isPaused();
    const label = await page.getAttribute('#btn-play', 'aria-label');
    await page.click('#btn-play');
    const end = await isPaused();
    assert(middle !== start && end === start, `${start} → ${middle} → ${end}`);
    return `label in pauze: “${label}”`;
});

await test('A13', 'Tijdlijn (schuifje) is met het toetsenbord te bedienen', async () => {
    await page.focus('#scrub');
    const before = await page.evaluate(() => document.querySelector('#video').currentTime);
    await page.keyboard.press('PageUp');
    await page.waitForTimeout(300);
    const after = await page.evaluate(() => document.querySelector('#video').currentTime);
    const text = await page.getAttribute('#scrub', 'aria-valuetext');
    assert(after !== before, 'tijd verandert niet');
    return `aria-valuetext: “${text}”`;
});

await test('A14', 'Afbeelding vergroten en inzoomen (lightbox)', async () => {
    await page.locator('#gallery .thumb').first().click();
    await page.waitForSelector('#lightbox[open]');
    await page.waitForTimeout(600);
    await page.click('#zoom-in');
    const transform = await page.evaluate(() => document.querySelector('#lightbox-image').style.transform);
    assert(/scale\(1\.5\)/.test(transform), transform);
    await page.screenshot({ path: path.join(OUT, 'app-lightbox.png') });
    const v = await axe(page, 'lightbox');
    await page.keyboard.press('Escape');
    await page.waitForTimeout(300);
    assert(!(await page.isVisible('#lightbox')), 'lightbox niet gesloten');
    assert(v.length === 0, v.map((x) => x.id).join(', '));
});

await test('A15', 'Taal wisselen naar Engels en terug', async () => {
    await page.click('#btn-lang');
    const lang = await page.getAttribute('html', 'lang');
    const title = await page.textContent('.brand__title');
    const kicker = await page.textContent('.info-kicker');
    await page.screenshot({ path: path.join(OUT, 'app-english.png') });
    await page.click('#btn-lang');
    assert(lang === 'en' && title === 'Meet the Oudegracht' && kicker.includes('passing'), `${lang} ${title} ${kicker}`);
    assert((await page.getAttribute('html', 'lang')) === 'nl', 'niet terug naar nl');
});

await test('A16', 'Geluid aan/uit', async () => {
    const before = await page.getAttribute('#btn-sound', 'aria-pressed');
    await page.click('#btn-sound');
    const after = await page.getAttribute('#btn-sound', 'aria-pressed');
    await page.click('#btn-sound');
    assert(before === 'true' && after === 'false', `${before} → ${after}`);
});

await test('A17', 'Colofon met logo en makers', async () => {
    await page.click('#btn-colofon');
    await page.waitForSelector('#colofon-dialog[open]');
    const text = await page.textContent('#colofon-text');
    assert(text.includes('Tobias') && text.includes('Valerio') && text.includes('Het Utrechts Archief'), text.slice(0, 80));
    assert(await page.isVisible('#colofon-dialog .colofon__logo'), 'geen logo');
    await page.screenshot({ path: path.join(OUT, 'app-colofon.png') });
    await page.click('#colofon-dialog [data-close]');
});

await test('A18', 'Quiz helemaal doorlopen', async () => {
    await page.click('#btn-quiz');
    await page.waitForSelector('#quiz-dialog[open]');
    await page.waitForTimeout(600); // inschuif-animatie afwachten (anders meet axe halve transparantie)
    const v = await axe(page, 'quiz');
    let count = 0;
    for (let i = 0; i < 20; i += 1) {
        const answer = page.locator('#quiz-answers .answer').first();
        if (!(await answer.count())) break;
        await answer.click();
        count += 1;
        const feedback = await page.textContent('#quiz-feedback');
        assert(feedback.length > 5, 'geen feedback');
        await page.locator('#quiz-actions button').first().click();
    }
    const score = await page.textContent('#quiz-title');
    await page.screenshot({ path: path.join(OUT, 'app-quiz-score.png') });
    await page.locator('#quiz-actions button', { hasText: 'Terug' }).click();
    assert(count === 8 && /van de 8/.test(score), `${count} vragen, ${score}`);
    assert(v.length === 0, v.map((x) => x.id).join(', '));
    return score;
});

await test('A19', 'Toegankelijkheid hoofdscherm (axe, WCAG 2.1 AA)', async () => {
    await page.waitForTimeout(300);
    const v = await axe(page, 'main', { exclude: ['.leaflet-tile-pane'] });
    await page.screenshot({ path: path.join(OUT, 'app-main-1920x1080.png') });
    assert(v.length === 0, v.map((x) => `${x.id}: ${x.help} (${x.target})`).join(' | '));
    return '0 overtredingen';
});

await test('A20', 'Alle knoppen zijn groot genoeg voor touch (≥ 44×44 px)', async () => {
    const small = await page.evaluate(() => [...document.querySelectorAll('button, [role=button], input[type=range], a')]
        .filter((el) => el.offsetParent !== null && !el.closest('dialog:not([open])') && !el.closest('.leaflet-control-attribution') && !el.classList.contains('skip-link'))
        .map((el) => ({ el: el.id || el.className || el.tagName, r: el.getBoundingClientRect() }))
        .filter(({ r }) => r.width < 44 || r.height < 44)
        .map(({ el, r }) => `${el} ${Math.round(r.width)}×${Math.round(r.height)}`));
    assert(small.length === 0, small.join(', '));
});

await test('A21', 'Geen fouten in de console', async () => {
    const relevant = consoleErrors.filter((e) => !/tile\.openstreetmap|ERR_|Failed to load resource/.test(e));
    assert(relevant.length === 0, relevant.join(' | '));
});

/* Responsiveness op verschillende schermen */
const screens = [
    ['digibord-1920x1080', { viewport: { width: 1920, height: 1080 } }],
    ['digibord-4k-3840x2160', { viewport: { width: 1920, height: 1080 }, deviceScaleFactor: 2 }],
    ['ipad-liggend', devices['iPad (gen 7) landscape']],
    ['ipad-staand', devices['iPad (gen 7)']],
    ['telefoon', devices['iPhone 13']],
    ['laptop-1366x768', { viewport: { width: 1366, height: 768 } }],
];
for (const [name, options] of screens) {
    await test(`R-${name}`, `Responsive: ${name}`, async () => {
        const ctx = await browser.newContext(options);
        const p = await ctx.newPage();
        await p.goto(`${BASE}/`, { waitUntil: 'load' });
        await p.click('#btn-start');
        await p.waitForTimeout(1200);
        const overflow = await p.evaluate(() => document.documentElement.scrollWidth - window.innerWidth);
        const mapVisible = await p.isVisible('#map');
        await p.screenshot({ path: path.join(OUT, `responsive-${name}.png`) });
        await ctx.close();
        assert(overflow <= 1, `horizontaal scrollen: ${overflow}px`);
        assert(mapVisible, 'kaart niet zichtbaar');
    });
}

/* 200% zoom / smalle weergave (WCAG 1.4.4 en 1.4.10) */
await test('A22', 'Werkt bij 400% zoom (320 px breed) zonder horizontaal scrollen', async () => {
    const ctx = await browser.newContext({ viewport: { width: 320, height: 640 } });
    const p = await ctx.newPage();
    await p.goto(`${BASE}/`, { waitUntil: 'load' });
    await p.click('#btn-start');
    const overflow = await p.evaluate(() => document.documentElement.scrollWidth - window.innerWidth);
    await p.screenshot({ path: path.join(OUT, 'responsive-320.png'), fullPage: true });
    await ctx.close();
    assert(overflow <= 1, `horizontaal scrollen: ${overflow}px`);
});

await test('A23', 'Bewegingen uit bij “verminderde beweging” (prefers-reduced-motion)', async () => {
    const ctx = await browser.newContext({ viewport: { width: 1920, height: 1080 }, reducedMotion: 'reduce' });
    const p = await ctx.newPage();
    await p.goto(`${BASE}/`, { waitUntil: 'load' });
    await p.click('#btn-start');
    await p.locator('.chapter', { hasText: 'Kalisbrug' }).click();
    await p.waitForTimeout(300);
    const t = await p.evaluate(() => document.querySelector('#video').currentTime);
    await ctx.close();
    assert(t >= 111 && t < 113, `springt niet direct: ${t}`);
    return 'direct gesprongen, geen animatie';
});

await app.close();

/* ===================================================================== */
/* CMS                                                                    */
/* ===================================================================== */

const cms = await browser.newContext({ viewport: { width: 1440, height: 900 } });
cms.setDefaultTimeout(10000);
const c = await cms.newPage();
c.on('dialog', (d) => d.accept());
const cmsErrors = [];
c.on('pageerror', (e) => cmsErrors.push(e.message));

await test('C01', 'CMS is afgeschermd: niet ingelogd → inlogpagina', async () => {
    for (const url of ['/admin/', '/admin/locations.php', '/admin/settings.php', '/admin/users.php']) {
        await c.goto(BASE + url);
        assert(c.url().endsWith('/admin/login.php'), `${url} → ${c.url()}`);
    }
});

await test('C02', 'Toegankelijkheid inlogpagina (axe)', async () => {
    const v = await axe(c, 'cms-login');
    assert(v.length === 0, v.map((x) => x.id).join(', '));
});

await test('C03', 'Verkeerd wachtwoord → duidelijke foutmelding', async () => {
    await c.fill('#username', ADMIN_USER);
    await c.fill('#password', 'fout-wachtwoord');
    await c.click('button[type=submit]');
    const text = await c.textContent('.notice--error');
    assert(text.includes('klopt niet'), text);
});

await test('C04', 'Inloggen met startwachtwoord → verplicht eigen wachtwoord kiezen', async () => {
    await c.fill('#username', ADMIN_USER);
    await c.fill('#password', START_PASSWORD);
    await c.click('button[type=submit]');
    assert(c.url().endsWith('/admin/account.php'), c.url());
    await c.goto(`${BASE}/admin/locations.php`);
    assert(c.url().endsWith('/admin/account.php'), 'kan zonder nieuw wachtwoord verder');
});

await test('C05', 'Wachtwoord wijzigen: validatie (zwak / niet gelijk)', async () => {
    await c.fill('#current_password', START_PASSWORD);
    await c.fill('#new_password', 'kort');
    await c.fill('#repeat_password', 'anders');
    await c.click('form.form button[type=submit]');
    const errors = await c.locator('.field-error').allTextContents();
    assert(errors.length === 2, errors.join(' | '));
    return errors.join(' | ');
});

await test('C06', 'Wachtwoord wijzigen lukt → overzicht', async () => {
    await c.fill('#current_password', START_PASSWORD);
    await c.fill('#new_password', NEW_PASSWORD);
    await c.fill('#repeat_password', NEW_PASSWORD);
    await c.click('form.form button[type=submit]');
    assert(c.url().endsWith('/admin/index.php'), c.url());
    const missing = await c.textContent('.card--attention');
    assert(missing.includes('22 archiefbeelden'), missing.slice(0, 120));
    await c.screenshot({ path: path.join(OUT, 'cms-dashboard.png'), fullPage: true });
});

await test('C07', 'Punt bewerken: Engelse titel wijzigen → zichtbaar in de app-API', async () => {
    await c.goto(`${BASE}/admin/location-edit.php?id=6`);
    await c.fill('#title_en', 'The Maartensbrug (oldest bridge)');
    await c.click('form.form button[type=submit]');
    const flash = await c.textContent('.notice--success');
    const api = await (await c.request.get(`${BASE}/api/content.php`)).json();
    const loc = api.locations.find((l) => l.id === 6);
    assert(flash.includes('opgeslagen') && loc.title.en === 'The Maartensbrug (oldest bridge)', loc.title.en);
    await c.screenshot({ path: path.join(OUT, 'cms-location-edit.png'), fullPage: true });
});

await test('C08', 'Validatie: lege titel en ongeldige tijd geven foutmeldingen', async () => {
    await c.goto(`${BASE}/admin/location-edit.php`);
    await c.fill('#code', '9');
    await c.fill('#time_start', 'abc');
    await c.click('form.form button[type=submit]');
    const summary = await c.textContent('.error-summary');
    assert(summary.includes('titel') && summary.includes('tijdstip') && summary.includes('kaart'), summary);
    const focused = await c.evaluate(() => document.activeElement.classList.contains('error-summary'));
    assert(focused, 'foutoverzicht krijgt geen focus');
});

await test('C09', 'Nieuw punt met kaartklik en tijd uit video; XSS-invoer wordt veilig getoond', async () => {
    await c.goto(`${BASE}/admin/location-edit.php`);
    await c.fill('#code', '4');
    await c.fill('#title_nl', '<script>alert("hoi, kan jij dit lezen!");</script> Testpunt');
    await c.fill('#text_nl', 'Test met "quotes", \'apostrof\', <b>html</b> & rare tekens: é ß 🚤');
    await c.evaluate(() => { document.querySelector('#preview-video').currentTime = 122; });
    await c.waitForTimeout(500);
    await c.click('[data-video-take="time_start"]');
    await c.waitForSelector('.picker-map.leaflet-container');
    await c.locator('.picker-map').scrollIntoViewIfNeeded();
    const box = await c.locator('.picker-map').boundingBox();
    await c.mouse.click(box.x + box.width / 2, box.y + box.height / 2);
    await c.click('form.form button[type=submit]');
    assert(/location-edit\.php\?id=\d+/.test(c.url()), c.url());
    const heading = await c.textContent('h1');
    assert(heading.includes('<script>'), 'titel niet letterlijk getoond');
    const api = await (await c.request.get(`${BASE}/api/content.php`)).json();
    const loc = api.locations.find((l) => l.code === '4');
    assert(loc && loc.time >= 121 && loc.time <= 123, `tijd ${loc?.time}`);
    return `tijd uit video: ${loc.time} s`;
});

await test('C10', 'XSS-titel voert in de app géén script uit', async () => {
    const p = await cms.newPage();
    let alerted = false;
    p.on('dialog', async (d) => { alerted = true; await d.dismiss(); });
    await p.goto(`${BASE}/`);
    await p.click('#btn-start');
    await p.evaluate(() => { document.querySelector('#video').currentTime = 123; });
    await p.waitForTimeout(800);
    const name = await p.textContent('#info-name');
    await p.close();
    assert(!alerted, 'alert uitgevoerd!');
    assert(name.includes('<script>'), name);
});

await test('C11', 'Archiefbeeld uploaden bij een punt', async () => {
    await c.goto(`${BASE}/admin/location-edit.php?id=7`);
    await c.locator('.image-item--missing a', { hasText: 'uploaden' }).first().click();
    await c.setInputFiles('#file', path.join(here, 'fixtures', 'test-foto.jpg'));
    await c.fill('#alt_nl', 'Testfoto van de Vismarkt');
    await c.click('form.form button[type=submit]');
    const flash = await c.textContent('.notice--success');
    const api = await (await c.request.get(`${BASE}/api/content.php`)).json();
    const loc = api.locations.find((l) => l.id === 7);
    assert(flash.includes('opgeslagen') && loc.images.length === 2, `${loc.images.length} afbeeldingen`);
    const img = await c.request.get(`${BASE}/${loc.images[1].src}`);
    assert(img.ok(), 'afbeelding niet bereikbaar');
    return loc.images[1].src;
});

await test('C12', 'Upload van een nep-afbeelding (tekstbestand als .jpg) wordt geweigerd', async () => {
    await c.goto(`${BASE}/admin/image-edit.php?location_id=7`);
    await c.setInputFiles('#file', path.join(here, 'fixtures', 'nep-foto.jpg'));
    await c.fill('#alt_nl', 'Nep');
    await c.click('form.form button[type=submit]');
    const error = await c.textContent('.field-error');
    assert(error.includes('geen geldige afbeelding'), error);
});

await test('C13', 'Volgorde van afbeeldingen wijzigen', async () => {
    await c.goto(`${BASE}/admin/location-edit.php?id=7`);
    const first = await c.locator('.image-item__caption').first().textContent();
    await c.locator('.image-item').nth(1).locator('button[value=up]').click();
    const after = await c.locator('.image-item__caption').first().textContent();
    assert(first !== after, 'volgorde niet gewijzigd');
});

await test('C14', 'Vaarroute: ongeldig ijkpunt geweigerd, geldig ijkpunt opgeslagen', async () => {
    await c.goto(`${BASE}/admin/route.php`);
    await c.fill('#new-time', '1:30');
    await c.click('form.form button[type=submit]');
    assert((await c.textContent('.error-summary')).includes('Controleer'), 'geen fout');
    await c.goto(`${BASE}/admin/route.php`);
    await c.fill('#new-time', '1:30');
    await c.waitForSelector('.picker-map.leaflet-container');
    await c.locator('.picker-map').scrollIntoViewIfNeeded();
    const box = await c.locator('.picker-map').boundingBox();
    await c.mouse.click(box.x + box.width / 2, box.y + box.height / 2);
    await c.click('form.form button[type=submit]');
    const rows = await c.locator('tbody tr:not(.row-new)').count();
    assert(rows === 8, `${rows} ijkpunten`);
    await c.screenshot({ path: path.join(OUT, 'cms-route.png'), fullPage: true });
});

await test('C15', 'Quizvraag toevoegen en verwijderen', async () => {
    await c.goto(`${BASE}/admin/quiz-edit.php`);
    await c.fill('#question_nl', 'Testvraag?');
    await c.fill('#answer1_nl', 'Een');
    await c.fill('#answer2_nl', 'Twee');
    await c.fill('#answer3_nl', 'Drie');
    await c.check('#correct_3');
    await c.click('form.form button[type=submit]');
    let api = await (await c.request.get(`${BASE}/api/content.php`)).json();
    assert(api.quiz.some((q) => q.question.nl === 'Testvraag?' && q.correct === 2), 'niet toegevoegd');
    await c.locator('tr', { hasText: 'Testvraag?' }).locator('button.button--danger').click();
    api = await (await c.request.get(`${BASE}/api/content.php`)).json();
    assert(!api.quiz.some((q) => q.question.nl === 'Testvraag?'), 'niet verwijderd');
});

await test('C16', 'Instellingen: validatie en opslaan', async () => {
    await c.goto(`${BASE}/admin/settings.php`);
    await c.fill('#idle_timeout', '5');
    await c.click('form.form button[type=submit]');
    assert((await c.textContent('.error-summary')).includes('30 en 1800'), 'geen fout');
    await c.fill('#idle_timeout', '30');
    await c.fill('#intro_title_en', 'Sail through 1929 with us!');
    await c.click('form.form button[type=submit]');
    const api = await (await c.request.get(`${BASE}/api/content.php`)).json();
    assert(api.settings.idleTimeout === 30 && api.settings.introTitle.en === 'Sail through 1929 with us!', JSON.stringify(api.settings.introTitle));
});

await test('C17', 'Formulier zonder geldig CSRF-token wordt geweigerd', async () => {
    const response = await c.request.post(`${BASE}/admin/locations.php`, { form: { action: 'delete', id: '1' }, maxRedirects: 0 });
    const api = await (await c.request.get(`${BASE}/api/content.php`)).json();
    assert(api.locations.some((l) => l.id === 1), 'punt toch verwijderd!');
    return `status ${response.status()}`;
});

await test('C18', 'Gebruiker (redacteur) aanmaken; redacteur kan geen gebruikers beheren', async () => {
    await c.goto(`${BASE}/admin/users.php`);
    await c.fill('#display_name', 'Ellen Test');
    await c.fill('#username', 'ellen');
    await c.fill('#password', 'Tijdelijk2026');
    await c.locator('form.form button[type=submit]').last().click();
    assert((await c.textContent('.notice--success')).includes('aangemaakt'), 'niet aangemaakt');

    const other = await browser.newContext();
    const r = await other.newPage();
    await r.goto(`${BASE}/admin/login.php`);
    await r.fill('#username', 'ellen');
    await r.fill('#password', 'Tijdelijk2026');
    await r.click('button[type=submit]');
    await r.fill('#current_password', 'Tijdelijk2026');
    await r.fill('#new_password', 'EllenEigen2027');
    await r.fill('#repeat_password', 'EllenEigen2027');
    await r.click('form.form button[type=submit]');
    const menu = await r.textContent('.cms-nav');
    await r.goto(`${BASE}/admin/users.php`);
    const blocked = r.url().endsWith('/admin/index.php') && (await r.textContent('.notice--error')).includes('beheerder');
    await other.close();
    assert(!menu.includes('Gebruikers') && blocked, 'redacteur heeft toegang');
});

await test('C19', 'Toegankelijkheid CMS-pagina’s (axe)', async () => {
    const pages = ['index.php', 'locations.php', 'location-edit.php?id=2', 'image-edit.php?location_id=2', 'route.php', 'quiz.php', 'quiz-edit.php?id=1', 'settings.php', 'users.php', 'account.php', 'help.php'];
    const problems = [];
    for (const url of pages) {
        await c.goto(`${BASE}/admin/${url}`);
        const v = await axe(c, `cms-${url.replace(/[^a-z]/g, '-')}`, { exclude: ['.leaflet-tile-pane'] });
        v.forEach((x) => problems.push(`${url}: ${x.id} (${x.target})`));
    }
    assert(problems.length === 0, problems.join(' | '));
    return `${pages.length} pagina’s, 0 overtredingen`;
});

await test('C20', 'Uitloggen', async () => {
    await c.goto(`${BASE}/admin/`);
    await c.click('.cms-user button');
    assert(c.url().endsWith('/admin/login.php'), c.url());
    await c.goto(`${BASE}/admin/`);
    assert(c.url().endsWith('/admin/login.php'), 'nog ingelogd');
});

await test('C21', 'Na 5 mislukte pogingen wordt inloggen 15 minuten geblokkeerd', async () => {
    for (let i = 0; i < 5; i += 1) {
        await c.fill('#username', 'ellen');
        await c.fill('#password', `fout${i}`);
        await c.click('button[type=submit]');
    }
    await c.fill('#username', 'ellen');
    await c.fill('#password', 'EllenEigen2027');
    await c.click('button[type=submit]');
    const text = await c.textContent('.notice--error');
    assert(text.includes('Te veel'), text);
});

await test('C22', 'Beveiligingsheaders aanwezig', async () => {
    const response = await c.request.get(`${BASE}/`);
    const h = response.headers();
    const needed = ['content-security-policy', 'x-frame-options', 'x-content-type-options', 'referrer-policy', 'permissions-policy'];
    const missing = needed.filter((k) => !h[k]);
    assert(missing.length === 0, `ontbreekt: ${missing.join(', ')}`);
});

await test('C23', 'Geen JavaScript-fouten in het CMS', async () => {
    assert(cmsErrors.length === 0, cmsErrors.join(' | '));
});

await cms.close();

/* Wachtscherm na inactiviteit (idle_timeout is in C16 op 30 s gezet) */
await test('A24', 'Na 30 s zonder aanraking terug naar het wachtscherm, in de standaardtaal', async () => {
    const ctx = await browser.newContext({ viewport: { width: 1920, height: 1080 } });
    const p = await ctx.newPage();
    await p.goto(`${BASE}/`);
    await p.click('#btn-start');
    await p.click('#btn-lang');
    assert(!(await p.isVisible('#intro-dialog')), 'intro nog open');
    await p.waitForTimeout(31500);
    const visible = await p.isVisible('#intro-dialog');
    const lang = await p.getAttribute('html', 'lang');
    await ctx.close();
    assert(visible && lang === 'nl', `intro ${visible}, taal ${lang}`);
});

await browser.close();

writeFileSync(path.join(OUT, 'results.json'), JSON.stringify({ base: BASE, date: new Date().toISOString(), results }, null, 2));
const failed = results.filter((r) => r.status !== 'geslaagd');
console.log(`\n${results.length - failed.length} van ${results.length} tests geslaagd.`);
process.exit(failed.length ? 1 : 0);
