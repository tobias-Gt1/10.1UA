/**
 * Rekenwerk voor de vaarroute: waar is de boot op tijdstip t?
 *
 * De route is een lijn langs het midden van de gracht (shape). De ijkpunten
 * (keyframes) koppelen een tijdstip in de film aan een plek. Tussen twee
 * ijkpunten bewegen we de boot gelijkmatig langs de lijn.
 */
const R = 6371000; // straal van de aarde in meters

function toRad(deg) { return (deg * Math.PI) / 180; }

/** Afstand in meters tussen twee [lat, lng]-punten. */
export function distance(a, b) {
    const dLat = toRad(b[0] - a[0]);
    const dLng = toRad(b[1] - a[1]);
    const h = Math.sin(dLat / 2) ** 2 + Math.cos(toRad(a[0])) * Math.cos(toRad(b[0])) * Math.sin(dLng / 2) ** 2;
    return 2 * R * Math.asin(Math.sqrt(h));
}

/** Richting (in graden, 0 = noord) van a naar b. */
function bearing(a, b) {
    const y = Math.sin(toRad(b[1] - a[1])) * Math.cos(toRad(b[0]));
    const x = Math.cos(toRad(a[0])) * Math.sin(toRad(b[0])) - Math.sin(toRad(a[0])) * Math.cos(toRad(b[0])) * Math.cos(toRad(b[1] - a[1]));
    return (Math.atan2(y, x) * 180 / Math.PI + 360) % 360;
}

export function createRoute(shapeInput, keyframesInput) {
    const keyframes = [...keyframesInput].sort((a, b) => a.time - b.time);
    // Zonder lijn langs de gracht gebruiken we de ijkpunten zelf als lijn.
    const shape = shapeInput.length >= 2 ? shapeInput : keyframes.map((k) => [k.lat, k.lng]);
    if (shape.length < 2) {
        return { shape, positionAt: () => null, progressLine: () => [], length: 0 };
    }

    const cumulative = [0];
    for (let i = 1; i < shape.length; i += 1) {
        cumulative.push(cumulative[i - 1] + distance(shape[i - 1], shape[i]));
    }
    const length = cumulative[cumulative.length - 1];

    /** Hoe ver (in meters) ligt het punt dat het dichtst bij p op de lijn ligt? */
    function project(p) {
        const cosLat = Math.cos(toRad(p[0]));
        let best = { dist: Infinity, along: 0 };
        for (let i = 1; i < shape.length; i += 1) {
            const a = shape[i - 1];
            const b = shape[i];
            const ax = a[1] * cosLat; const ay = a[0];
            const bx = b[1] * cosLat; const by = b[0];
            const px = p[1] * cosLat; const py = p[0];
            const dx = bx - ax; const dy = by - ay;
            const len2 = dx * dx + dy * dy || 1e-12;
            const f = Math.max(0, Math.min(1, ((px - ax) * dx + (py - ay) * dy) / len2));
            const q = [a[0] + (b[0] - a[0]) * f, a[1] + (b[1] - a[1]) * f];
            const d = distance(p, q);
            if (d < best.dist) best = { dist: d, along: cumulative[i - 1] + (cumulative[i] - cumulative[i - 1]) * f };
        }
        return best.along;
    }

    /** Punt op de lijn op `along` meter vanaf het begin. */
    function pointAt(along) {
        const d = Math.max(0, Math.min(length, along));
        let i = 1;
        while (i < cumulative.length - 1 && cumulative[i] < d) i += 1;
        const a = shape[i - 1];
        const b = shape[i];
        const seg = cumulative[i] - cumulative[i - 1] || 1;
        const f = (d - cumulative[i - 1]) / seg;
        return { lat: a[0] + (b[0] - a[0]) * f, lng: a[1] + (b[1] - a[1]) * f, heading: bearing(a, b), along: d, index: i };
    }

    // Ijkpunten omzetten naar afstanden; nooit achteruit langs de lijn.
    let last = 0;
    const marks = keyframes.map((k) => {
        last = Math.max(last, project([k.lat, k.lng]));
        return { time: k.time, along: last };
    });

    function alongAt(time) {
        if (marks.length === 0) return 0;
        if (time <= marks[0].time) return marks[0].along;
        for (let i = 1; i < marks.length; i += 1) {
            if (time <= marks[i].time) {
                const a = marks[i - 1];
                const b = marks[i];
                const f = (time - a.time) / ((b.time - a.time) || 1);
                return a.along + (b.along - a.along) * f;
            }
        }
        return marks[marks.length - 1].along;
    }

    return {
        shape,
        length,
        positionAt(time) { return pointAt(alongAt(time)); },
        /** De lijn van het begin tot de huidige positie (al gevaren stuk). */
        progressLine(position) {
            if (!position) return [];
            return [...shape.slice(0, position.index), [position.lat, position.lng]];
        },
    };
}
