/**
 * Geluidseffecten (geen muziek), gemaakt met de Web Audio API.
 * Er zijn geen audiobestanden nodig. Browsers staan geluid pas toe na een
 * aanraking of klik, daarom wordt de AudioContext pas bij unlock() gemaakt.
 */
let ctx = null;
let master = null;
let enabled = true;

export function setEnabled(value) {
    enabled = Boolean(value);
}

export function isEnabled() {
    return enabled;
}

export function unlock() {
    const AudioCtx = window.AudioContext || window.webkitAudioContext;
    if (!AudioCtx) return;
    if (!ctx) {
        ctx = new AudioCtx();
        master = ctx.createGain();
        master.gain.value = 0.35;
        master.connect(ctx.destination);
    }
    if (ctx.state === 'suspended') ctx.resume();
}

function ready() {
    return enabled && ctx && ctx.state === 'running';
}

function tone(freq, start, duration, { type = 'sine', volume = 0.5, attack = 0.005 } = {}) {
    const osc = ctx.createOscillator();
    const gain = ctx.createGain();
    osc.type = type;
    osc.frequency.setValueAtTime(freq, start);
    gain.gain.setValueAtTime(0.0001, start);
    gain.gain.exponentialRampToValueAtTime(volume, start + attack);
    gain.gain.exponentialRampToValueAtTime(0.0001, start + duration);
    osc.connect(gain).connect(master);
    osc.start(start);
    osc.stop(start + duration + 0.05);
}

function noiseBuffer(seconds) {
    const buffer = ctx.createBuffer(1, Math.ceil(ctx.sampleRate * seconds), ctx.sampleRate);
    const data = buffer.getChannelData(0);
    for (let i = 0; i < data.length; i += 1) data[i] = Math.random() * 2 - 1;
    return buffer;
}

/** Zachte tik bij het indrukken van een knop. */
export function tap() {
    if (!ready()) return;
    tone(720, ctx.currentTime, 0.06, { volume: 0.12 });
}

/** Scheepsbel-achtige ‘ding’ als je bij een nieuwe plek aankomt. */
export function bell() {
    if (!ready()) return;
    const now = ctx.currentTime;
    tone(1046, now, 1.6, { volume: 0.25 });
    tone(1568, now, 1.1, { volume: 0.1 });
    tone(2637, now, 0.5, { volume: 0.04 });
}

/** Ruisend water tijdens het ‘varen’ naar een andere plek. */
export function water(seconds = 1.5) {
    if (!ready()) return;
    const now = ctx.currentTime;
    const source = ctx.createBufferSource();
    source.buffer = noiseBuffer(seconds + 0.2);
    const filter = ctx.createBiquadFilter();
    filter.type = 'bandpass';
    filter.Q.value = 0.8;
    filter.frequency.setValueAtTime(400, now);
    filter.frequency.exponentialRampToValueAtTime(1400, now + seconds * 0.5);
    filter.frequency.exponentialRampToValueAtTime(500, now + seconds);
    const gain = ctx.createGain();
    gain.gain.setValueAtTime(0.0001, now);
    gain.gain.exponentialRampToValueAtTime(0.35, now + 0.25);
    gain.gain.exponentialRampToValueAtTime(0.0001, now + seconds);
    source.connect(filter).connect(gain).connect(master);
    source.start(now);
    source.stop(now + seconds + 0.2);
}

/** Klein ‘plonsje’ bij het openen van een afbeelding. */
export function splash() {
    if (!ready()) return;
    const now = ctx.currentTime;
    const osc = ctx.createOscillator();
    const gain = ctx.createGain();
    osc.frequency.setValueAtTime(900, now);
    osc.frequency.exponentialRampToValueAtTime(220, now + 0.18);
    gain.gain.setValueAtTime(0.2, now);
    gain.gain.exponentialRampToValueAtTime(0.0001, now + 0.22);
    osc.connect(gain).connect(master);
    osc.start(now);
    osc.stop(now + 0.25);
}

export function correct() {
    if (!ready()) return;
    const now = ctx.currentTime;
    tone(660, now, 0.18, { volume: 0.25 });
    tone(990, now + 0.12, 0.35, { volume: 0.25 });
}

export function wrong() {
    if (!ready()) return;
    const now = ctx.currentTime;
    tone(220, now, 0.25, { type: 'triangle', volume: 0.25 });
    tone(165, now + 0.15, 0.35, { type: 'triangle', volume: 0.2 });
}
