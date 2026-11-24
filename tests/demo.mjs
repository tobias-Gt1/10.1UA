/**
 * Neemt de demonstratievideo (app + CMS) en de screenshots voor docs/img op.
 * Gebruik: verse database (php bin/install.php --fresh), server op :8080, dan:
 *   node demo.mjs
 * Resultaat: tests/results/demo/*.webm en docs/img/*.png
 * De .webm-bestanden worden daarna met ffmpeg samengevoegd tot één MP4.
 */
import { createRequire } from 'node:module';
import { mkdirSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import path from 'node:path';

const require = createRequire(import.meta.url);
const { chromium } = require('playwright');
const here = path.dirname(fileURLToPath(import.meta.url));
const BASE = (process.env.BASE_URL || 'http://127.0.0.1:8080').replace(/\/$/, '');
const VIDEO_DIR = path.join(here, 'results', 'demo');
const IMG = path.join(here, '..', 'docs', 'img');
mkdirSync(VIDEO_DIR, { recursive: true });
mkdirSync(IMG, { recursive: true });

const size = { width: 1600, height: 900 };
const browser = await chromium.launch({ args: ['--autoplay-policy=no-user-gesture-required'] });
const wait = (p, ms) => p.waitForTimeout(ms);

/** Ondertitel onderin beeld (alleen voor de demo-opname). */
async function caption(page, text, ms = 3500) {
    await page.evaluate((t) => {
        let el = document.getElementById('demo-caption');
        if (!el) {
            el = document.createElement('div');
            el.id = 'demo-caption';
            Object.assign(el.style, {
                position: 'fixed', left: '50%', bottom: '24px', transform: 'translateX(-50%)', zIndex: 99999,
                background: 'rgba(1,0,68,.92)', color: '#fff', padding: '14px 26px', borderRadius: '6px',
                font: '600 22px/1.35 Helvetica, Arial, sans-serif', maxWidth: '80%', textAlign: 'center',
                borderTop: '4px solid #b2910a', pointerEvents: 'none', boxShadow: '0 8px 30px rgba(0,0,0,.4)',
            });
            document.documentElement.appendChild(el);
        }
        el.textContent = t;
        el.style.display = t ? 'block' : 'none';
    }, text);
    if (ms) await wait(page, ms);
}

/* ----------------------------- App ----------------------------- */
{
    const ctx = await browser.newContext({ viewport: size, recordVideo: { dir: VIDEO_DIR, size } });
    const page = await ctx.newPage();
    await page.goto(`${BASE}/`, { waitUntil: 'load' });
    await wait(page, 1500);
    await caption(page, 'Ontmoet de Oudegracht – interactieve webapplicatie voor het digibord van Het Utrechts Archief', 4500);
    await caption(page, 'Het wachtscherm: de film uit 1929 en de kaart bewegen op de achtergrond, ook aantrekkelijk op afstand', 4500);
    await caption(page, 'Een korte uitleg vertelt bezoekers wat ze kunnen doen', 3500);
    await page.click('#btn-start');
    await caption(page, 'Naast de film vaart de boot live mee op de kaart. De al gevaren route wordt paars.', 5000);
    await caption(page, 'Bij elke brug en werf verschijnt informatie uit het bronmateriaal, met beelden', 4500);
    await page.locator('.map-marker', { hasText: /^2$/ }).click();
    await caption(page, 'Tik op een nummer op de kaart: de film ‘vaart’ er versneld naartoe', 5000);
    await page.locator('.chapter', { hasText: 'De Gaardbrug' }).click();
    await caption(page, 'Terug naar een eerder punt kan ook: de film spoelt achteruit', 4500);
    const box = await page.locator('#video-frame').boundingBox();
    await caption(page, 'Slepen over de film met je vinger = vooruit of achteruit varen', 1200);
    await page.mouse.move(box.x + box.width * 0.25, box.y + box.height * 0.5);
    await page.mouse.down();
    await page.mouse.move(box.x + box.width * 0.85, box.y + box.height * 0.5, { steps: 40 });
    await page.mouse.up();
    await wait(page, 2500);
    await page.locator('.chapter', { hasText: 'De Kalisbrug' }).click();
    await wait(page, 3500);
    await caption(page, 'Afbeeldingen tik je aan om ze groot te bekijken', 1500);
    await page.locator('#gallery .thumb').first().click();
    await wait(page, 1200);
    await caption(page, 'Inzoomen met knijpen, dubbeltikken of de knoppen. Een QR-code linkt naar het beeld in de archiefcollectie.', 1500);
    await page.click('#zoom-in');
    await wait(page, 1200);
    await page.click('#zoom-in');
    await wait(page, 2500);
    await page.click('#lightbox [data-close]');
    await page.click('#btn-lang');
    await caption(page, 'Wens: Nederlands én Engels – één tik op ‘English’', 4000);
    await page.click('#btn-lang');
    await page.click('#btn-quiz');
    await caption(page, 'Wens: een quiz voor families, met duidelijke feedback (tekst, symbool en kleur)', 2000);
    await page.locator('#quiz-answers .answer').nth(1).click();
    await wait(page, 3000);
    await page.locator('#quiz-actions button').first().click();
    await page.locator('#quiz-answers .answer').nth(0).click();
    await wait(page, 3000);
    await page.click('#quiz-dialog [data-close]');
    await page.click('#btn-colofon');
    await caption(page, 'Colofon met het logo en informatie over Het Utrechts Archief, de applicatie en de makers', 4500);
    await page.click('#colofon-dialog [data-close]');
    await caption(page, 'Geluidseffecten (geen muziek) zijn met één tik aan of uit te zetten. Na 2 minuten zonder aanraking volgt weer het wachtscherm.', 5000);
    await caption(page, '', 0);
    await ctx.close();
}

/* ----------------------------- CMS ----------------------------- */
{
    const ctx = await browser.newContext({ viewport: size, recordVideo: { dir: VIDEO_DIR, size } });
    const page = await ctx.newPage();
    page.on('dialog', (d) => d.accept());
    await page.goto(`${BASE}/admin/`);
    await caption(page, 'Het CMS: medewerkers beheren alles zelf, zonder technische kennis', 3500);
    await page.fill('#username', 'beheerder');
    await page.fill('#password', 'Oudegracht1929!');
    await page.click('form.form button[type=submit]');
    await caption(page, 'Bij de eerste keer inloggen moet je een eigen, sterk wachtwoord kiezen', 3000);
    await page.fill('#current_password', 'Oudegracht1929!');
    await page.fill('#new_password', 'Grachtwerf2027veilig');
    await page.fill('#repeat_password', 'Grachtwerf2027veilig');
    await page.click('form.form button[type=submit]');
    await caption(page, 'Het overzicht laat zien wat er nog moet gebeuren, zoals archiefbeelden uploaden', 4500);
    await page.screenshot({ path: path.join(IMG, 'cms-overzicht.png') });
    await page.click('.cms-nav a[href="locations.php"]');
    await caption(page, 'Alle punten langs de route, gesorteerd op het moment in de film', 3500);
    await page.goto(`${BASE}/admin/location-edit.php?id=8`);
    await caption(page, 'Een punt bewerken: tekst in het Nederlands en Engels naast elkaar', 3500);
    await page.locator('#preview-video').scrollIntoViewIfNeeded();
    await page.evaluate(() => { document.querySelector('#preview-video').currentTime = 113; });
    await caption(page, 'Het moment in de film kies je door de video af te spelen en op ‘Neem tijd van de video over’ te klikken', 2000);
    await page.click('[data-video-take="time_start"]');
    await wait(page, 2000);
    await page.locator('.picker-map').scrollIntoViewIfNeeded();
    await caption(page, 'De plek kies je door op de kaart te klikken of de speld te slepen', 2000);
    const box = await page.locator('.picker-map').boundingBox();
    await page.mouse.click(box.x + box.width * 0.52, box.y + box.height * 0.5);
    await wait(page, 2000);
    await page.locator('form.form button[type=submit]').click();
    await caption(page, 'Opgeslagen! Het scherm in de tentoonstelling haalt de wijziging vanzelf op.', 3500);
    await page.locator('#afbeeldingen').scrollIntoViewIfNeeded();
    await caption(page, 'Archiefbeelden uploaden, met verplichte alt-tekst en een link naar de collectie', 2500);
    await page.locator('.image-item--missing a', { hasText: 'uploaden' }).first().click();
    await page.setInputFiles('#file', path.join(here, 'fixtures', 'test-foto.jpg'));
    await page.fill('#alt_nl', 'Voorbeeld: de Kalisbrug met de overkapping van de vishandel');
    await wait(page, 1500);
    await page.locator('form.form button[type=submit]').click();
    await caption(page, 'Grote foto’s worden automatisch verkleind en veilig opgeslagen', 3500);
    await page.goto(`${BASE}/admin/route.php`);
    await caption(page, 'De vaarroute: ijkpunten koppelen een moment in de film aan een plek, zodat de boot klopt', 4500);
    await page.goto(`${BASE}/admin/quiz.php`);
    await caption(page, 'Quizvragen toevoegen, wijzigen of tijdelijk verbergen', 3500);
    await page.goto(`${BASE}/admin/settings.php`);
    await caption(page, 'Teksten en instellingen: intro, colofon, standaardtaal, geluid, wachtscherm en de film', 4000);
    await page.goto(`${BASE}/admin/users.php`);
    await caption(page, 'Beheerders geven collega’s toegang. Beveiligd met rollen, CSRF-tokens en blokkade na 5 foute pogingen.', 4500);
    await page.goto(`${BASE}/admin/help.php`);
    await caption(page, 'En er is een handleiding voor medewerkers. – Team Grachtgenoten (Tobias en Valerio)', 4500);
    await ctx.close();
}

/* ----------------------- Screenshots docs ----------------------- */
{
    const ctx = await browser.newContext({ viewport: { width: 1920, height: 1080 } });
    const page = await ctx.newPage();
    await page.goto(`${BASE}/`, { waitUntil: 'load' });
    await wait(page, 2000);
    await page.screenshot({ path: path.join(IMG, 'app-intro.png') });
    await page.click('#btn-start');
    await page.evaluate(() => { document.querySelector('#video').currentTime = 118; });
    await wait(page, 2500);
    await page.screenshot({ path: path.join(IMG, 'app-hoofdscherm.png') });
    await page.locator('#gallery .thumb').first().click();
    await wait(page, 1000);
    await page.click('#zoom-in');
    await wait(page, 600);
    await page.screenshot({ path: path.join(IMG, 'app-lightbox.png') });
    await page.click('#lightbox [data-close]');
    await page.click('#btn-lang');
    await wait(page, 500);
    await page.screenshot({ path: path.join(IMG, 'app-engels.png') });
    await page.click('#btn-lang');
    await page.click('#btn-quiz');
    await page.locator('#quiz-answers .answer').first().click();
    await wait(page, 800);
    await page.screenshot({ path: path.join(IMG, 'app-quiz.png') });
    await ctx.close();

    const tablet = await browser.newContext({ viewport: { width: 810, height: 1080 } });
    const tp = await tablet.newPage();
    await tp.goto(`${BASE}/`, { waitUntil: 'load' });
    await tp.click('#btn-start');
    await wait(tp, 1500);
    await tp.screenshot({ path: path.join(IMG, 'app-tablet-staand.png') });
    await tablet.close();

    const cms = await browser.newContext({ viewport: { width: 1440, height: 900 } });
    const c = await cms.newPage();
    await c.goto(`${BASE}/admin/login.php`);
    await c.fill('#username', 'beheerder');
    await c.fill('#password', 'Grachtwerf2027veilig');
    await c.click('form.form button[type=submit]');
    await c.goto(`${BASE}/admin/location-edit.php?id=6`);
    await wait(c, 1500);
    await c.screenshot({ path: path.join(IMG, 'cms-punt-bewerken.png'), fullPage: true });
    await c.goto(`${BASE}/admin/locations.php`);
    await c.screenshot({ path: path.join(IMG, 'cms-punten.png') });
    await cms.close();
}

await browser.close();
console.log('Klaar');
