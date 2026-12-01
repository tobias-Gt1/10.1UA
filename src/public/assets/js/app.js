/**
 * Ontmoet de Oudegracht – hoofdscript van de bezoekersapplicatie.
 *
 * Werking in het kort:
 *  1. De inhoud (uit het CMS) staat als JSON in de pagina.
 *  2. Elke animatieframe kijken we naar de tijd in de film en bepalen we
 *     waar de boot is (kaart) en welk punt actief is (informatie).
 *  3. Na een tijd zonder aanraking gaat de app terug naar het wachtscherm.
 */
import { setLang, getLang, t, pick, applyStaticTexts, formatTime, spokenTime } from './i18n.js';
import * as sound from './sound.js';
import { createRoute } from './route.js';
import { createMap } from './map.js';
import { createPlayer } from './player.js';
import { createLightbox } from './lightbox.js';
import { createQuiz } from './quiz.js';

const $ = (selector) => document.querySelector(selector);

const content = JSON.parse($('#app-content').textContent);
const { settings, locations, quiz: questions } = content;
const route = createRoute(content.route.shape, content.route.keyframes);

const els = {
    video: $('#video'),
    frame: $('#video-frame'),
    play: $('#btn-play'),
    scrub: $('#scrub'),
    marks: $('#timeline-marks'),
    timeCurrent: $('#time-current'),
    timeTotal: $('#time-total'),
    chapters: $('#chapter-list'),
    nowBadge: $('#now-badge'),
    nowCode: $('#now-code'),
    nowTitle: $('#now-title'),
    info: $('#info'),
    infoCode: $('#info-code'),
    infoName: $('#info-name'),
    infoText: $('#info-text'),
    gallery: $('#gallery'),
    prevLoc: $('#btn-prev-loc'),
    nextLoc: $('#btn-next-loc'),
    live: $('#live'),
    sail: $('#sail-overlay'),
    sailText: $('#sail-text'),
    flash: $('#play-flash'),
    lang: $('#btn-lang'),
    introLang: $('#btn-intro-lang'),
    sound: $('#btn-sound'),
    follow: $('#btn-follow'),
    intro: $('#intro-dialog'),
    colofon: $('#colofon-dialog'),
    colofonText: $('#colofon-text'),
};

const state = {
    active: null,
    started: false,       // heeft iemand op ‘Start’ gedrukt?
    scrubbing: false,
    resumeAfterDialog: false,
};

/* ------------------------------------------------------------------ */
/* Film                                                                */
/* ------------------------------------------------------------------ */

const player = createPlayer(els.video, els.frame, {
    onSailStart(label, seconds) {
        els.sailText.textContent = label ? `${t('sailingTo')} ${label}` : '';
        els.sail.hidden = !label;
        sound.water(seconds + 0.3);
    },
    onSailEnd() { els.sail.hidden = true; },
    onToggle(playing) {
        els.flash.className = `play-flash ${playing ? 'is-play' : 'is-pause'}`;
        void els.flash.offsetWidth; // animatie opnieuw starten
        els.flash.classList.add('is-visible');
    },
});

function duration() {
    return player.duration || content.route.keyframes.at(-1)?.time || 183;
}

function updatePlayButton() {
    const paused = els.video.paused;
    document.body.classList.toggle('is-paused', paused);
    els.play.setAttribute('aria-label', paused ? t('play') : t('pause'));
}

els.video.addEventListener('play', updatePlayButton);
els.video.addEventListener('pause', updatePlayButton);
els.video.addEventListener('loadedmetadata', () => {
    els.scrub.max = String(duration());
    els.timeTotal.textContent = formatTime(duration());
    renderTimelineMarks();
});

els.play.addEventListener('click', () => { sound.tap(); player.toggle(); });
$('#btn-back').addEventListener('click', () => { sound.tap(); player.seekBy(-10); });
$('#btn-forward').addEventListener('click', () => { sound.tap(); player.seekBy(10); });

els.scrub.addEventListener('input', () => {
    state.scrubbing = true;
    player.seek(Number(els.scrub.value));
});
els.scrub.addEventListener('change', () => { state.scrubbing = false; });
els.scrub.addEventListener('pointerup', () => { state.scrubbing = false; });

function renderTimelineMarks() {
    const total = duration();
    els.marks.replaceChildren(...locations.map((location) => {
        const mark = document.createElement('span');
        mark.className = 'timeline__mark';
        mark.style.setProperty('--pos', `${Math.min(100, (location.time / total) * 100)}%`);
        return mark;
    }));
}

/* ------------------------------------------------------------------ */
/* Plekken: hoofdstukken, informatie, kaart                            */
/* ------------------------------------------------------------------ */

function sailToLocation(location) {
    sound.tap();
    state.active = null; // forceer een update bij aankomst
    player.sailTo(location.time + 0.05, `${location.code} ${pick(location.title)}`);
}

function renderChapters() {
    els.chapters.replaceChildren(...locations.map((location) => {
        const li = document.createElement('li');
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'chapter';
        button.dataset.id = String(location.id);
        const badge = document.createElement('span');
        badge.className = 'code-badge';
        badge.textContent = location.code;
        const label = document.createElement('span');
        label.textContent = pick(location.title);
        button.append(badge, label);
        button.setAttribute('aria-label', `${t('sailTo')} ${location.code} ${pick(location.title)}`);
        button.addEventListener('click', () => sailToLocation(location));
        li.append(button);
        return li;
    }));
    markActiveChapter();
}

function markActiveChapter() {
    els.chapters.querySelectorAll('.chapter').forEach((button) => {
        const isActive = state.active && button.dataset.id === String(state.active.id);
        if (isActive) {
            button.setAttribute('aria-current', 'true');
            button.scrollIntoView({ block: 'nearest', inline: 'nearest', behavior: 'smooth' });
        } else {
            button.removeAttribute('aria-current');
        }
    });
}

function locationAt(time) {
    let found = locations[0] || null;
    for (const location of locations) {
        if (location.time <= time + 0.01) found = location; else break;
    }
    return found;
}

function renderInfo(location, animate = true) {
    if (!location) return;
    els.infoCode.textContent = location.code;
    els.infoName.textContent = pick(location.title);
    els.nowCode.textContent = location.code;
    els.nowTitle.textContent = pick(location.title);
    els.nowBadge.classList.remove('is-empty');

    const paragraphs = pick(location.text).split(/\n\s*\n/).filter(Boolean).map((text) => {
        const p = document.createElement('p');
        p.textContent = text.trim();
        return p;
    });
    els.infoText.replaceChildren(...paragraphs);

    els.gallery.replaceChildren(...location.images.map((image, i) => {
        const li = document.createElement('li');
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'thumb';
        button.setAttribute('aria-label', `${t('enlargeImage')}: ${pick(image.alt)}`);
        const img = document.createElement('img');
        img.src = image.src;
        img.alt = '';
        img.loading = 'lazy';
        img.decoding = 'async';
        button.append(img);
        button.addEventListener('click', () => lightbox.open(location.images, i));
        li.append(button);
        return li;
    }));

    const index = locations.indexOf(location);
    els.prevLoc.disabled = index <= 0;
    els.nextLoc.disabled = index >= locations.length - 1;

    if (animate) {
        els.info.classList.remove('is-changing');
        void els.info.offsetWidth;
        els.info.classList.add('is-changing');
    }
}

function setActive(location) {
    if (location === state.active) return;
    const previous = state.active;
    state.active = location;
    renderInfo(location, previous !== null);
    map.setActive(location?.id);
    markActiveChapter();
    if (location && previous && state.started && !els.intro.open) {
        els.live.textContent = `${t('nowAt')} ${location.code}: ${pick(location.title)}`;
        if (!player.sailing) sound.bell();
    }
}

els.prevLoc.addEventListener('click', () => {
    const index = locations.indexOf(state.active);
    if (index > 0) sailToLocation(locations[index - 1]);
});
els.nextLoc.addEventListener('click', () => {
    const index = locations.indexOf(state.active);
    if (index < locations.length - 1) sailToLocation(locations[index + 1]);
});

const map = createMap($('#map'), { locations, route, onSelect: sailToLocation });
map.onFollowChange((follow) => els.follow.setAttribute('aria-pressed', String(follow)));
els.follow.addEventListener('click', () => {
    const follow = els.follow.getAttribute('aria-pressed') !== 'true';
    els.follow.setAttribute('aria-pressed', String(follow));
    map.setFollow(follow);
    sound.tap();
});

/* ------------------------------------------------------------------ */
/* Hoofdlus: film → kaart, tijdlijn en informatie                      */
/* ------------------------------------------------------------------ */

let lastLabelUpdate = 0;
function tick(now) {
    const time = player.time;
    map.update(route.positionAt(time));
    setActive(locationAt(time));

    if (!state.scrubbing) els.scrub.value = String(time);
    els.scrub.style.setProperty('--progress', `${(time / duration()) * 100}%`);
    if (now - lastLabelUpdate > 500) {
        lastLabelUpdate = now;
        els.timeCurrent.textContent = formatTime(time);
        const where = state.active ? `, ${state.active.code} ${pick(state.active.title)}` : '';
        els.scrub.setAttribute('aria-valuetext', `${t('time', spokenTime(time), spokenTime(duration()))}${where}`);
    }
    requestAnimationFrame(tick);
}

/* ------------------------------------------------------------------ */
/* Taal en geluid                                                      */
/* ------------------------------------------------------------------ */

function applyLanguage(lang) {
    setLang(lang);
    applyStaticTexts();
    document.querySelectorAll('[data-content]').forEach((el) => { el.textContent = pick(settings[el.dataset.content]); });
    document.title = `${pick(settings.title)} – Het Utrechts Archief`;
    const other = lang === 'nl' ? 'en' : 'nl';
    [els.lang, els.introLang].forEach((button) => {
        button.lang = other;
        button.setAttribute('aria-label', t('switchLanguage'));
    });
    els.colofonText.replaceChildren(...pick(settings.colofon).split(/\n\s*\n/).filter(Boolean).map((text) => {
        const p = document.createElement('p');
        p.textContent = text.trim();
        return p;
    }));
    els.sound.setAttribute('aria-label', sound.isEnabled() ? t('soundOn') : t('soundOff'));
    renderChapters();
    renderInfo(state.active, false);
    updatePlayButton();
    map.refreshLabels();
    lightbox.refresh();
    quiz.refresh();
}

function toggleLanguage() {
    sound.tap();
    applyLanguage(getLang() === 'nl' ? 'en' : 'nl');
}
els.lang.addEventListener('click', toggleLanguage);
els.introLang.addEventListener('click', toggleLanguage);

function setSound(on) {
    sound.setEnabled(on);
    els.sound.setAttribute('aria-pressed', String(on));
    els.sound.setAttribute('aria-label', on ? t('soundOn') : t('soundOff'));
}
els.sound.addEventListener('click', () => {
    setSound(!sound.isEnabled());
    sound.tap();
});

/* ------------------------------------------------------------------ */
/* Dialogen                                                            */
/* ------------------------------------------------------------------ */

function pauseForDialog() {
    state.resumeAfterDialog = !els.video.paused;
    player.pause();
}
function resumeAfterDialog() {
    if (state.resumeAfterDialog) player.play();
    state.resumeAfterDialog = false;
}

const lightbox = createLightbox($('#lightbox'), { onOpen: pauseForDialog, onClose: resumeAfterDialog });
const quiz = createQuiz($('#quiz-dialog'), questions, { onOpen: pauseForDialog, onClose: resumeAfterDialog });

document.querySelectorAll('dialog [data-close]').forEach((button) => {
    button.addEventListener('click', () => { sound.tap(); button.closest('dialog').close(); });
});
// Tik naast een dialoog (op de achtergrond) sluit hem ook
function isOutside(dialog, event) {
    const r = dialog.getBoundingClientRect();
    return event.clientX < r.left || event.clientX > r.right || event.clientY < r.top || event.clientY > r.bottom;
}
document.querySelectorAll('dialog:not(#intro-dialog)').forEach((dialog) => {
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog && event.clientX !== 0 && isOutside(dialog, event)) dialog.close();
    });
});

$('#btn-colofon').addEventListener('click', () => { sound.tap(); els.colofon.showModal(); });
$('#btn-quiz').addEventListener('click', () => { sound.tap(); quiz.open(); });
$('#btn-help').addEventListener('click', () => { sound.tap(); showIntro(); });

function showIntro() {
    if (!els.intro.open) els.intro.showModal();
    $('#btn-start').focus();
}

function start() {
    sound.unlock();
    state.started = true;
    els.intro.close();
    player.play();
    sound.tap();
}
$('#btn-start').addEventListener('click', start);
// Het hele wachtscherm is aanraakbaar: tik buiten de knoppen = starten
els.intro.addEventListener('click', (event) => {
    if (event.target === els.intro || event.target.classList.contains('intro__tap')) start();
});
// Escape sluit de intro ook netjes (en telt als starten)
els.intro.addEventListener('cancel', (event) => { event.preventDefault(); start(); });

/* ------------------------------------------------------------------ */
/* Wachtscherm na inactiviteit en verversen van de inhoud              */
/* ------------------------------------------------------------------ */

let idleTimer = null;
function resetIdle() {
    clearTimeout(idleTimer);
    idleTimer = setTimeout(goIdle, settings.idleTimeout * 1000);
}
function goIdle() {
    document.querySelectorAll('dialog[open]').forEach((dialog) => dialog.close());
    state.started = false;
    state.resumeAfterDialog = false;
    applyLanguage(settings.defaultLang);
    setSound(settings.soundDefault);
    map.reset();
    els.follow.setAttribute('aria-pressed', 'true');
    document.body.classList.remove('has-dragged');
    player.play();
    showIntro();
    checkForUpdates();
}
['pointerdown', 'keydown', 'wheel'].forEach((type) => document.addEventListener(type, () => {
    sound.unlock();
    resetIdle();
}, { passive: true }));

/** Is de inhoud in het CMS aangepast? Dan de pagina verversen (alleen in rust). */
const contentFingerprint = JSON.stringify(content);
async function checkForUpdates() {
    try {
        const response = await fetch('api/content.php', { cache: 'no-store' });
        if (!response.ok) return;
        const fresh = await response.json();
        if (JSON.stringify(fresh) !== contentFingerprint && !state.started) window.location.reload();
    } catch (e) {
        /* offline: gewoon doorgaan met de huidige inhoud */
    }
}
setInterval(() => { if (!state.started) checkForUpdates(); }, 5 * 60 * 1000);

/* ------------------------------------------------------------------ */
/* Starten                                                             */
/* ------------------------------------------------------------------ */

setSound(settings.soundDefault);
applyLanguage(settings.defaultLang);
setActive(locationAt(0));
els.timeTotal.textContent = formatTime(duration());
els.scrub.max = String(duration());
renderTimelineMarks();
updatePlayButton();
player.play();
showIntro();
resetIdle();
document.body.classList.remove('is-loading');
requestAnimationFrame(tick);
window.addEventListener('resize', () => map.invalidate());
