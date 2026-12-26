/**
 * Lightweight animated arc sculptures that echo the homepage hero.
 */
const TAU = Math.PI * 2;

function smooth(value) {
    const t = Math.min(Math.max(value, 0), 1);

    return t * t * (3 - 2 * t);
}

function point(t, u, form, time) {
    const a = t * TAU;

    if (form === 0) {
        const lat = (u - 0.5) * Math.PI * 0.92;
        const lon = a + time * 0.16 + Math.sin(lat * 2) * 0.55;

        return [Math.cos(lat) * Math.cos(lon), Math.sin(lat), Math.cos(lat) * Math.sin(lon)];
    }

    if (form === 1) {
        const phi = a + time * 0.12;
        const theta = u * TAU * 0.85 + phi * 2 - time * 0.35;
        const radius = 0.76 + Math.cos(theta) * 0.34;

        return [Math.cos(phi) * radius, Math.sin(theta) * 0.34, Math.sin(phi) * radius];
    }

    const x = (t - 0.5) * 2.5;
    const theta = u * Math.PI * 1.15 + x * 1.4 - time * 0.3;

    return [
        x,
        Math.sin(x * 1.8 + time * 0.35) * 0.3 + Math.sin(theta) * 0.42,
        Math.cos(theta) * 0.48,
    ];
}

function color(t, depth) {
    const mix = (Math.sin(t * TAU - 0.8) + 1) / 2;
    const light = 0.78 + (depth + 1) * 0.16;
    const from = [0, 205, 139];
    const to = [0, 112, 211];
    const rgb = from.map((value, index) => Math.round(Math.min(255, (value + (to[index] - value) * mix) * light)));

    return `rgb(${rgb.join(',')})`;
}

function createArcArt(canvas, index) {
    const ctx = canvas.getContext('2d');

    if (!ctx) {
        return;
    }

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    let width = 1;
    let height = 1;
    let time = 2 + index * 3.1;
    let previous = 0;
    let frame = 0;
    let visible = false;
    let pointerX = 0;
    let pointerY = 0;
    let tiltX = 0;
    let tiltY = 0;

    function draw() {
        ctx.clearRect(0, 0, width, height);

        const cycle = 7;
        const step = Math.floor(time / cycle);
        const from = step % 3;
        const to = (from + 1) % 3;
        const blend = smooth(((time % cycle) - 4) / 3);
        const count = width < 300 ? 48 : 72;
        const segments = 28;
        const scale = Math.min(width, height) * 0.39;
        const rx = 0.48 + Math.sin(time * 0.23) * 0.18 + tiltY * 0.18;
        const ry = 0.25 + Math.sin(time * 0.17) * 0.3 + tiltX * 0.25;
        const rz = -0.38 + Math.sin(time * 0.19) * 0.12;
        const arcs = [];

        for (let i = 0; i < count; i++) {
            const t = i / count;
            const points = [];
            let depth = 0;

            for (let j = 0; j <= segments; j++) {
                const u = j / segments;
                const a = point(t, u, from, time);
                const b = point(t, u, to, time);
                const x = a[0] + (b[0] - a[0]) * blend;
                const y = a[1] + (b[1] - a[1]) * blend;
                const z = a[2] + (b[2] - a[2]) * blend;

                const y1 = y * Math.cos(rx) - z * Math.sin(rx);
                const z1 = y * Math.sin(rx) + z * Math.cos(rx);
                const x2 = x * Math.cos(ry) + z1 * Math.sin(ry);
                const z2 = -x * Math.sin(ry) + z1 * Math.cos(ry);
                const perspective = 4 / (4 - z2);

                points.push([
                    width / 2 + (x2 * Math.cos(rz) - y1 * Math.sin(rz)) * scale * perspective,
                    height / 2 + (x2 * Math.sin(rz) + y1 * Math.cos(rz)) * scale * perspective,
                    z2,
                ]);
                depth += z2;
            }

            arcs.push({ t, points, depth: depth / points.length });
        }

        // Draw back and front halves separately so the pearl sits inside the arcs.
        const halves = [[], []];

        arcs.forEach((arc) => {
            for (let j = 0; j < segments; j++) {
                const p = arc.points[j];
                const q = arc.points[j + 1];
                const z = (p[2] + q[2]) / 2;
                halves[z < 0 ? 0 : 1].push({ p, q, z, t: arc.t, u: j / segments });
            }
        });

        function drawHalf(half) {
            ctx.lineCap = 'round';

            half.forEach(({ p, q, z, t, u }) => {
                const taper = Math.pow(Math.max(0, Math.sin(u * Math.PI)), 0.6);
                ctx.beginPath();
                ctx.moveTo(p[0], p[1]);
                ctx.lineTo(q[0], q[1]);
                ctx.lineWidth = Math.max(0.6, scale * (0.008 + 0.025 * taper) * (0.8 + (z + 1) * 0.18));
                ctx.strokeStyle = color(t, z);
                ctx.globalAlpha = z < 0 ? 0.55 : 0.96;
                ctx.stroke();
            });

            ctx.globalAlpha = 1;
        }

        drawHalf(halves[0]);

        const radius = scale * 0.34;
        const pearl = ctx.createRadialGradient(
            width / 2 - radius * 0.35,
            height / 2 - radius * 0.4,
            radius * 0.05,
            width / 2,
            height / 2,
            radius,
        );
        pearl.addColorStop(0, '#ffffff');
        pearl.addColorStop(0.45, '#edf7f7');
        pearl.addColorStop(0.8, '#b9d5df');
        pearl.addColorStop(1, '#7899ad');
        ctx.fillStyle = pearl;
        ctx.beginPath();
        ctx.arc(width / 2, height / 2, radius, 0, TAU);
        ctx.fill();

        drawHalf(halves[1]);
    }

    function tick(now) {
        const delta = previous ? Math.min((now - previous) / 1000, 0.05) : 0;
        previous = now;
        time += delta;
        tiltX += (pointerX - tiltX) * 0.06;
        tiltY += (pointerY - tiltY) * 0.06;
        draw();
        frame = requestAnimationFrame(tick);
    }

    function update() {
        cancelAnimationFrame(frame);
        previous = 0;

        if (visible && !document.hidden && !reducedMotion.matches) {
            frame = requestAnimationFrame(tick);
        } else {
            draw();
        }
    }

    new ResizeObserver(() => {
        const bounds = canvas.getBoundingClientRect();
        const ratio = Math.min(window.devicePixelRatio || 1, 2);
        width = Math.max(1, bounds.width);
        height = Math.max(1, bounds.height);
        canvas.width = Math.round(width * ratio);
        canvas.height = Math.round(height * ratio);
        ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
        draw();
    }).observe(canvas);

    new IntersectionObserver(([entry]) => {
        visible = entry.isIntersecting;
        update();
    }).observe(canvas);

    window.addEventListener('pointermove', (event) => {
        if (visible && !reducedMotion.matches) {
            pointerX = event.clientX / window.innerWidth * 2 - 1;
            pointerY = event.clientY / window.innerHeight * 2 - 1;
        }
    }, { passive: true });

    document.addEventListener('visibilitychange', update);
    reducedMotion.addEventListener('change', update);
}

export function initArcArt() {
    document.querySelectorAll('[data-arc-art]').forEach(createArcArt);
}
