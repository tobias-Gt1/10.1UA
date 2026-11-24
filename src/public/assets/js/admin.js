/**
 * Kleine verbeteringen voor het CMS. Alles werkt ook zonder JavaScript,
 * behalve het kiezen op de kaart (daarvoor zijn ook invulvelden).
 */
const L = window.L;

/* Bevestigen voordat iets wordt verwijderd */
document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm)) event.preventDefault();
    });
});

/* Foutoverzicht in beeld en in focus, zodat iedereen de fouten ziet */
document.querySelector('[data-autofocus]')?.focus();

/* Tekenteller onder lange tekstvelden */
document.querySelectorAll('textarea[data-counter]').forEach((area) => {
    const counter = document.createElement('p');
    counter.className = 'hint counter';
    counter.setAttribute('aria-live', 'polite');
    const max = Number(area.getAttribute('maxlength')) || 0;
    const update = () => {
        const words = area.value.trim() ? area.value.trim().split(/\s+/).length : 0;
        counter.textContent = `${words} woorden${max ? `, ${area.value.length} van ${max} tekens` : ''}`;
    };
    area.after(counter);
    area.addEventListener('input', update);
    update();
});

/* Tijd uit de video overnemen en andersom */
function formatTime(seconds) {
    const m = Math.floor(seconds / 60);
    const s = seconds - m * 60;
    const rounded = Math.round(s * 10) / 10;
    return `${m}:${rounded < 10 ? '0' : ''}${rounded.toFixed(rounded % 1 === 0 ? 0 : 1)}`;
}
function parseTime(text) {
    const value = text.trim().replace(',', '.');
    const match = value.match(/^(\d+):(\d{1,2}(?:\.\d)?)$/);
    if (match) return Number(match[1]) * 60 + Number(match[2]);
    return /^\d+(\.\d)?$/.test(value) ? Number(value) : null;
}
document.querySelectorAll('[data-video-take]').forEach((button) => {
    button.addEventListener('click', () => {
        const video = document.getElementById(button.dataset.video);
        const input = document.getElementById(button.dataset.videoTake);
        input.value = formatTime(video.currentTime);
        input.dispatchEvent(new Event('change'));
        input.focus();
    });
});
document.querySelectorAll('[data-video-show]').forEach((button) => {
    button.addEventListener('click', () => {
        const video = document.getElementById(button.dataset.video);
        const time = parseTime(document.getElementById(button.dataset.videoShow).value);
        if (time !== null) {
            video.currentTime = time;
            video.pause();
            video.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });
});

/* Kaart om een plek te kiezen */
document.querySelectorAll('[data-map-picker]').forEach((element) => {
    if (!L) return;
    const latInput = document.getElementById(element.dataset.lat);
    const lngInput = document.getElementById(element.dataset.lng);
    const context = JSON.parse(document.getElementById(element.dataset.context)?.textContent || '{}');

    const map = L.map(element, { zoomSnap: 0.5, maxZoom: 19 });
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
    }).addTo(map);
    map.attributionControl.setPrefix(false);

    const shape = context.shape || [];
    if (shape.length > 1) {
        L.polyline(shape, { color: '#006673', weight: 4, dashArray: '4 8' }).addTo(map);
        map.fitBounds(L.latLngBounds(shape).pad(0.1));
    } else {
        map.setView([52.0905, 5.1205], 17);
    }

    // Teksten worden met textContent gezet (nooit als HTML), dus veilig.
    const label = (className) => L.divIcon({ className: 'cms-marker-wrap', html: `<span class="cms-marker ${className}"></span>`, iconSize: [30, 30], iconAnchor: [15, 15] });
    (context.others || []).forEach((other) => {
        const marker = L.marker([other.lat, other.lng], { icon: label('cms-marker--other'), keyboard: false, interactive: false }).addTo(map);
        marker.getElement().querySelector('span').textContent = other.code;
    });
    (context.keyframes || []).forEach((keyframe) => {
        const marker = L.marker([keyframe.lat, keyframe.lng], { icon: label('cms-marker--keyframe'), keyboard: false, interactive: false }).addTo(map);
        marker.getElement().querySelector('span').textContent = keyframe.label;
    });

    let pin = null;
    const setPin = (latlng, updateInputs = true) => {
        if (!pin) {
            pin = L.marker(latlng, { draggable: true, autoPan: true, title: 'Gekozen plek (sleep om te verplaatsen)' }).addTo(map);
            pin.on('dragend', () => setPin(pin.getLatLng()));
        } else {
            pin.setLatLng(latlng);
        }
        if (updateInputs) {
            latInput.value = latlng.lat.toFixed(6);
            lngInput.value = latlng.lng.toFixed(6);
        }
    };
    const fromInputs = () => {
        const lat = parseFloat(latInput.value.replace(',', '.'));
        const lng = parseFloat(lngInput.value.replace(',', '.'));
        if (Number.isFinite(lat) && Number.isFinite(lng)) setPin(L.latLng(lat, lng), false);
    };
    fromInputs();
    if (pin) map.setView(pin.getLatLng(), 18);
    map.on('click', (event) => setPin(event.latlng));
    latInput.addEventListener('change', fromInputs);
    lngInput.addEventListener('change', fromInputs);
});
