/**
 * Interactieve kaart (Leaflet + OpenStreetMap) die live met de film meeloopt.
 */
import { t, pick } from './i18n.js';

const L = window.L;
const BOAT_SVG = '<svg class="boat" viewBox="0 0 40 40" aria-hidden="true"><path d="M20 3 L29 14 L29 34 Q20 39 11 34 L11 14 Z" fill="#b2910a" stroke="#010044" stroke-width="2.5" stroke-linejoin="round"/><rect x="15.5" y="17" width="9" height="10" rx="1.5" fill="#010044"/></svg>';

function escapeHtml(text) {
    return String(text).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
}

export function createMap(element, { locations, route, onSelect }) {
    if (!L) {
        element.textContent = '';
        return { update() {}, setActive() {}, setFollow() {}, refreshLabels() {}, invalidate() {} };
    }

    const map = L.map(element, {
        zoomControl: true,
        zoomSnap: 0.25,
        minZoom: 14,
        maxZoom: 19,
        tap: false,
        keyboard: true,
        attributionControl: true,
    });
    map.attributionControl.setPrefix(false);

    let tileErrors = 0;
    const tiles = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
    });
    tiles.on('tileerror', () => {
        tileErrors += 1;
        if (tileErrors > 4) element.classList.add('is-offline');
    });
    tiles.on('tileload', () => { tileErrors = 0; element.classList.remove('is-offline'); });
    tiles.addTo(map);

    // De hele route (groen) en het al gevaren stuk (paars)
    const fullLine = L.polyline(route.shape, { color: '#006673', weight: 6, opacity: 0.55, dashArray: '2 10', lineCap: 'round', interactive: false }).addTo(map);
    const travelled = L.polyline([], { color: '#010044', weight: 7, opacity: 0.9, lineCap: 'round', interactive: false }).addTo(map);

    // Standaard is de hele route in beeld, zodat elk punt direct aan te tikken is.
    // Zoomt de bezoeker in, dan schuift de kaart mee met de boot (‘Volg de boot’).
    const overview = () => map.fitBounds(fullLine.getBounds(), { padding: [28, 28], maxZoom: 18, animate: false });
    overview();
    map.setMaxBounds(fullLine.getBounds().pad(2.5));

    // Markers voor de punten
    const markers = new Map();
    locations.forEach((location) => {
        const long = location.code.length > 2;
        const size = long ? 52 : 44;
        const icon = L.divIcon({
            className: 'map-marker-wrap',
            html: `<span class="map-marker${long ? ' is-long' : ''}">${escapeHtml(location.code)}</span>`,
            iconSize: [size, size],
            iconAnchor: [size / 2, size / 2],
        });
        const marker = L.marker([location.lat, location.lng], { icon, keyboard: true, riseOnHover: false }).addTo(map);
        marker.on('click', () => onSelect(location));
        // Toetsenbord: Leaflet vertaalt Enter al naar een klik; spatie voegen we toe.
        marker.getElement()?.addEventListener('keydown', (event) => {
            if (event.key === ' ') { event.preventDefault(); onSelect(location); }
        });
        markers.set(location.id, marker);
    });

    const boat = L.marker(route.shape[0] || [52.0905, 5.1205], {
        icon: L.divIcon({ className: 'boat-icon', html: BOAT_SVG, iconSize: [34, 34], iconAnchor: [17, 17] }),
        interactive: false,
        keyboard: false,
        zIndexOffset: 2000,
    }).addTo(map);

    let follow = true;
    let resumeFollowTimer = null;
    let lastLineUpdate = 0;
    let onFollowChange = () => {};

    function setFollow(value, silent = false) {
        follow = value;
        if (!silent) onFollowChange(follow);
    }

    // Als de bezoeker zelf de kaart verschuift of zoomt, stoppen we even met volgen.
    element.addEventListener('pointerdown', () => { element.dataset.userInteract = '1'; });
    map.on('dragstart', () => pauseFollow());
    map.on('zoomstart', () => { if (element.dataset.userInteract === '1') pauseFollow(); });
    element.addEventListener('pointerup', () => { delete element.dataset.userInteract; });

    function pauseFollow() {
        if (follow) setFollow(false);
        clearTimeout(resumeFollowTimer);
        resumeFollowTimer = setTimeout(() => setFollow(true), 20000);
    }

    function refreshLabels() {
        element.setAttribute('aria-label', t('mapLabel'));
        locations.forEach((location) => {
            const el = markers.get(location.id)?.getElement();
            if (!el) return;
            el.setAttribute('role', 'button');
            el.setAttribute('aria-label', `${t('sailTo')} ${location.code} ${pick(location.title)}`);
            el.removeAttribute('title');
        });
        const boatEl = boat.getElement();
        if (boatEl) boatEl.setAttribute('aria-hidden', 'true');
    }

    return {
        update(position) {
            if (!position) return;
            boat.setLatLng([position.lat, position.lng]);
            const boatSvg = boat.getElement()?.querySelector('.boat');
            if (boatSvg) boatSvg.style.transform = `rotate(${position.heading}deg)`;

            const now = performance.now();
            if (now - lastLineUpdate > 120) {
                lastLineUpdate = now;
                travelled.setLatLngs(route.progressLine(position));
                if (follow) {
                    // Alleen meeschuiven als de boot (bijna) uit beeld vaart.
                    const point = map.latLngToContainerPoint([position.lat, position.lng]);
                    const size = map.getSize();
                    const margin = 24;
                    if (point.x < margin || point.y < margin || point.x > size.x - margin || point.y > size.y - margin) {
                        map.panTo([position.lat, position.lng], { animate: true, duration: 0.8 });
                    }
                }
            }
        },
        setActive(id) {
            markers.forEach((marker, markerId) => {
                marker.getElement()?.classList.toggle('is-active', markerId === id);
            });
        },
        setFollow(value) {
            clearTimeout(resumeFollowTimer);
            setFollow(value, true);
        },
        onFollowChange(callback) { onFollowChange = callback; },
        refreshLabels,
        invalidate() { map.invalidateSize(); if (follow) overview(); },
        reset() {
            overview();
            setFollow(true, true);
        },
    };
}
