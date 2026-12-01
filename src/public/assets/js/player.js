/**
 * Bediening van de film: afspelen/pauzeren, spoelen, slepen over de film en
 * ‘varen’ naar een gekozen punt (vooruit met hogere snelheid, achteruit door
 * de film stap voor stap terug te zetten).
 */
const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

export function createPlayer(video, frame, { onSailStart, onSailEnd, onToggle } = {}) {
    let sailToken = 0;
    let sailing = false;

    const player = {
        get time() { return video.currentTime || 0; },
        get duration() { return Number.isFinite(video.duration) && video.duration > 0 ? video.duration : 0; },
        get paused() { return video.paused; },
        get sailing() { return sailing; },

        play() {
            const result = video.play();
            if (result && typeof result.catch === 'function') result.catch(() => {});
        },
        pause() { video.pause(); },
        toggle() {
            if (video.paused) player.play(); else player.pause();
            onToggle?.(!video.paused);
        },
        seek(time) {
            cancelSail();
            video.currentTime = clamp(time, 0, Math.max(0, player.duration - 0.1));
        },
        seekBy(delta) { player.seek(player.time + delta); },

        /** Vaar (animeer) naar een tijdstip in de film en speel daarna verder. */
        sailTo(target, label = '') {
            const from = player.time;
            const to = clamp(target, 0, Math.max(0, player.duration - 0.1));
            const delta = to - from;
            cancelSail();
            if (Math.abs(delta) < 0.75 || reducedMotion.matches || !player.duration) {
                video.currentTime = to;
                player.play();
                return;
            }
            const token = ++sailToken;
            sailing = true;
            const seconds = clamp(Math.abs(delta) / 30, 1.2, 3.2);
            onSailStart?.(label, seconds);

            const finish = () => {
                if (token !== sailToken) return;
                sailing = false;
                try { video.playbackRate = 1; } catch (e) { /* ignore */ }
                video.currentTime = to;
                player.play();
                onSailEnd?.();
            };

            if (delta > 0 && setRate(Math.min(16, delta / seconds))) {
                // Vooruit: film versneld afspelen tot het doel is bereikt.
                player.play();
                const deadline = performance.now() + seconds * 1000 + 2500;
                const watch = () => {
                    if (token !== sailToken) return;
                    if (video.currentTime >= to - 0.15 || performance.now() > deadline) finish();
                    else requestAnimationFrame(watch);
                };
                requestAnimationFrame(watch);
            } else {
                // Achteruit (of als versnellen niet kan): beeld voor beeld verzetten.
                video.pause();
                const start = performance.now();
                const step = (now) => {
                    if (token !== sailToken) return;
                    const progress = Math.min(1, (now - start) / (seconds * 1000));
                    const eased = progress < 0.5 ? 2 * progress * progress : 1 - ((-2 * progress + 2) ** 2) / 2;
                    if (!video.seeking) {
                        const time = from + delta * eased;
                        if (typeof video.fastSeek === 'function') video.fastSeek(time); else video.currentTime = time;
                    }
                    if (progress < 1) requestAnimationFrame(step); else finish();
                };
                requestAnimationFrame(step);
            }
        },
    };

    function setRate(rate) {
        try {
            video.playbackRate = rate;
            return Math.abs(video.playbackRate - rate) < 0.01;
        } catch (e) {
            return false;
        }
    }

    function cancelSail() {
        if (!sailing) return;
        sailToken += 1;
        sailing = false;
        try { video.playbackRate = 1; } catch (e) { /* ignore */ }
        onSailEnd?.();
    }

    /* ---- Slepen over de film om te varen; tikken = pauzeren/afspelen ---- */
    let drag = null;
    frame.addEventListener('pointerdown', (event) => {
        if (event.button !== 0 || event.target.closest('button')) return;
        drag = { id: event.pointerId, x: event.clientX, y: event.clientY, time: player.time, wasPlaying: !video.paused, moved: false };
    });
    frame.addEventListener('pointermove', (event) => {
        if (!drag || event.pointerId !== drag.id) return;
        const dx = event.clientX - drag.x;
        if (!drag.moved && Math.abs(dx) > 14 && Math.abs(dx) > Math.abs(event.clientY - drag.y)) {
            drag.moved = true;
            cancelSail();
            frame.setPointerCapture(event.pointerId);
            frame.classList.add('is-dragging');
            document.body.classList.add('has-dragged');
            video.pause();
        }
        if (drag.moved) {
            // De hele breedte slepen = 45 seconden varen
            const seconds = (dx / frame.clientWidth) * 45;
            const time = clamp(drag.time + seconds, 0, Math.max(0, player.duration - 0.1));
            if (!video.seeking) video.currentTime = time;
        }
    });
    const endDrag = (event) => {
        if (!drag || event.pointerId !== drag.id) return;
        const wasDrag = drag.moved;
        const wasPlaying = drag.wasPlaying;
        drag = null;
        frame.classList.remove('is-dragging');
        if (wasDrag) {
            if (wasPlaying) player.play();
        } else if (event.type === 'pointerup') {
            player.toggle();
        }
    };
    frame.addEventListener('pointerup', endDrag);
    frame.addEventListener('pointercancel', endDrag);

    return player;
}

function clamp(value, min, max) {
    return Math.min(max, Math.max(min, value));
}
