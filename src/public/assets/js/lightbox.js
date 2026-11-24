/**
 * Afbeelding groot bekijken met zoomen: knijpen (twee vingers), dubbeltikken,
 * muiswiel, knoppen of toetsenbord (+ / - / 0 en pijltjes).
 */
import { t, pick } from './i18n.js';
import * as sound from './sound.js';

const MIN = 1;
const MAX = 5;

export function createLightbox(dialog, { onOpen, onClose } = {}) {
    const stage = dialog.querySelector('#zoom-stage');
    const img = dialog.querySelector('#lightbox-image');
    const caption = dialog.querySelector('#lightbox-caption');
    const altText = dialog.querySelector('#lightbox-alt');
    const counter = dialog.querySelector('#lightbox-count');
    const qrBox = dialog.querySelector('#lightbox-qr');
    const qrCode = dialog.querySelector('#qr-code');
    const prev = dialog.querySelector('#lightbox-prev');
    const next = dialog.querySelector('#lightbox-next');

    let images = [];
    let index = 0;
    let scale = 1;
    let x = 0;
    let y = 0;
    const pointers = new Map();
    let gesture = null;
    let lastTap = 0;

    function apply() {
        img.style.transform = `translate(${x}px, ${y}px) scale(${scale})`;
        stage.classList.toggle('is-zoomed', scale > 1.01);
    }

    /** Begrens het verschuiven zodat de afbeelding in beeld blijft. */
    function constrain() {
        const w = img.offsetWidth;
        const h = img.offsetHeight;
        const minX = w - w * scale;
        const minY = h - h * scale;
        x = Math.min(0, Math.max(minX, x));
        y = Math.min(0, Math.max(minY, y));
    }

    /** Zoom rond een punt (in coördinaten van de afbeelding zonder zoom). */
    function zoomTo(newScale, cx = img.offsetWidth / 2, cy = img.offsetHeight / 2) {
        const s = Math.min(MAX, Math.max(MIN, newScale));
        const px = (cx - x) / scale;
        const py = (cy - y) / scale;
        scale = s;
        x = cx - px * scale;
        y = cy - py * scale;
        constrain();
        apply();
    }

    function reset() {
        scale = 1; x = 0; y = 0;
        apply();
    }

    function localPoint(event) {
        const rect = img.getBoundingClientRect();
        // rect is inclusief transform; terugrekenen naar het niet-geschaalde vlak
        return { x: event.clientX - rect.left + x, y: event.clientY - rect.top + y };
    }

    function show(i) {
        index = (i + images.length) % images.length;
        const image = images[index];
        reset();
        img.src = image.src;
        img.alt = pick(image.alt);
        caption.textContent = pick(image.caption) || pick(image.alt);
        altText.textContent = pick(image.caption) ? pick(image.alt) : '';
        counter.textContent = `${index + 1} ${t('imageOf')} ${images.length}`;
        prev.hidden = next.hidden = counter.hidden = images.length < 2;

        qrBox.hidden = !image.source;
        qrCode.textContent = '';
        if (image.source && typeof window.qrcode === 'function') {
            const qr = window.qrcode(0, 'M');
            qr.addData(image.source);
            qr.make();
            qrCode.innerHTML = qr.createSvgTag({ cellSize: 4, margin: 0, scalable: true });
            qrCode.querySelector('svg')?.setAttribute('aria-hidden', 'true');
        }
    }

    stage.addEventListener('pointerdown', (event) => {
        stage.setPointerCapture(event.pointerId);
        pointers.set(event.pointerId, { x: event.clientX, y: event.clientY });
        if (pointers.size === 2) {
            const [a, b] = [...pointers.values()];
            gesture = { type: 'pinch', distance: Math.hypot(a.x - b.x, a.y - b.y), scale };
        } else if (pointers.size === 1) {
            gesture = { type: 'pan', x: event.clientX, y: event.clientY, ox: x, oy: y, moved: false };
        }
    });
    stage.addEventListener('pointermove', (event) => {
        if (!pointers.has(event.pointerId)) return;
        pointers.set(event.pointerId, { x: event.clientX, y: event.clientY });
        if (gesture?.type === 'pinch' && pointers.size >= 2) {
            const [a, b] = [...pointers.values()];
            const rect = img.getBoundingClientRect();
            const mid = { clientX: (a.x + b.x) / 2, clientY: (a.y + b.y) / 2 };
            const centre = { x: mid.clientX - rect.left + x, y: mid.clientY - rect.top + y };
            zoomTo(gesture.scale * (Math.hypot(a.x - b.x, a.y - b.y) / gesture.distance), centre.x, centre.y);
        } else if (gesture?.type === 'pan') {
            const dx = event.clientX - gesture.x;
            const dy = event.clientY - gesture.y;
            if (Math.hypot(dx, dy) > 6) gesture.moved = true;
            if (scale > 1) {
                x = gesture.ox + dx;
                y = gesture.oy + dy;
                constrain();
                apply();
            }
        }
    });
    const end = (event) => {
        pointers.delete(event.pointerId);
        if (gesture?.type === 'pan' && !gesture.moved && event.type === 'pointerup') {
            // Dubbeltik: in- of uitzoomen op die plek
            const now = performance.now();
            if (now - lastTap < 320) {
                const p = localPoint(event);
                if (scale > 1.01) reset(); else zoomTo(2.5, p.x, p.y);
                lastTap = 0;
            } else {
                lastTap = now;
            }
        }
        if (pointers.size === 0) gesture = null;
        else if (pointers.size === 1) {
            const [p] = [...pointers.values()];
            gesture = { type: 'pan', x: p.x, y: p.y, ox: x, oy: y, moved: true };
        }
    };
    stage.addEventListener('pointerup', end);
    stage.addEventListener('pointercancel', end);
    stage.addEventListener('wheel', (event) => {
        event.preventDefault();
        const p = localPoint(event);
        zoomTo(scale * (event.deltaY < 0 ? 1.2 : 1 / 1.2), p.x, p.y);
    }, { passive: false });
    stage.addEventListener('keydown', (event) => {
        const step = 40;
        const keys = {
            '+': () => zoomTo(scale * 1.3), '=': () => zoomTo(scale * 1.3), '-': () => zoomTo(scale / 1.3), 0: reset,
            ArrowLeft: () => { x += step; }, ArrowRight: () => { x -= step; }, ArrowUp: () => { y += step; }, ArrowDown: () => { y -= step; },
        };
        if (keys[event.key]) {
            event.preventDefault();
            keys[event.key]();
            constrain();
            apply();
        }
    });

    dialog.querySelector('#zoom-in').addEventListener('click', () => zoomTo(scale * 1.5));
    dialog.querySelector('#zoom-out').addEventListener('click', () => zoomTo(scale / 1.5));
    dialog.querySelector('#zoom-reset').addEventListener('click', reset);
    prev.addEventListener('click', () => show(index - 1));
    next.addEventListener('click', () => show(index + 1));
    dialog.addEventListener('close', () => onClose?.());

    return {
        open(list, start = 0) {
            if (!list.length) return;
            images = list;
            show(start);
            dialog.showModal();
            sound.splash();
            onOpen?.();
        },
        refresh() { if (dialog.open) show(index); },
    };
}
