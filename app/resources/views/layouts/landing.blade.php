<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="icon" href="{{ asset('icono.jpg') }}" type="image/jpeg">
    <link rel="alternate icon" href="{{ asset('favicon-32.png') }}" sizes="32x32">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    @vite(['resources/sass/landing.scss'])
</head>
<body>
    <header class="landing-hero">
        <div class="landing-hero-grid" aria-hidden="true"></div>
        <canvas id="landing-bg-canvas" aria-hidden="true"></canvas>
        <div class="landing-hero-content">
            <p class="landing-hero-label">Intranet CEFIRE FP</p>
            <h1 class="landing-hero-title">Gestió d'horaris i recursos</h1>
            <p class="landing-hero-subtitle">
                Aquesta pàgina és per a gestionar els horaris del centre del CEFIRE de Formació Professional.
                A continuació teniu els enllaços per accedir als diferents recursos.
            </p>
            <p class="landing-hero-login">
                <a href="{{ route('login') }}" class="uk-button uk-button-text uk-button-small">
                    <i class="fa-solid fa-right-to-bracket uk-margin-small-right" aria-hidden="true"></i>
                    Inicia sessió
                </a>
            </p>
        </div>
    </header>

    <main class="landing-cards">
        <div class="landing-cards-inner">
            <div class="landing-cards-grid" uk-grid>
                @yield('cards')
            </div>
        </div>
    </main>

    <footer class="landing-footer">
        <p>
            Aplicació creada per <a href="mailto:ar.vicenteboix@edu.gva.es">Alfredo Rafael Vicente Boix</a>
            &nbsp;|&nbsp;
            CEFIRE HORARI
        </p>
    </footer>

    @stack('scripts')

    <script>
        (function () {
            const canvas = document.getElementById('landing-bg-canvas');
            if (!canvas) return;
            const ctx = canvas.getContext('2d', { alpha: false });

            let W = 0, H = 0, dpr = 1;

            function resize() {
                dpr = Math.min(window.devicePixelRatio || 1, 2);
                const hero = document.querySelector('.landing-hero');
                if (!hero) return;
                const rect = hero.getBoundingClientRect();
                W = rect.width;
                H = rect.height;
                canvas.width = Math.floor(W * dpr);
                canvas.height = Math.floor(H * dpr);
                canvas.style.width = W + 'px';
                canvas.style.height = H + 'px';
                ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
            }

            window.addEventListener('resize', resize);
            resize();

            // ---------- Ruido simplex 2D ----------
            const grad3 = [
                [1,1],[-1,1],[1,-1],[-1,-1],
                [1,0],[-1,0],[0,1],[0,-1]
            ];
            const perm = new Uint8Array(512);
            (function initPerm(seed = 42) {
                const p = new Uint8Array(256);
                for (let i = 0; i < 256; i++) p[i] = i;
                let s = seed;
                for (let i = 255; i > 0; i--) {
                    s = (s * 16807) % 2147483647;
                    const j = s % (i + 1);
                    [p[i], p[j]] = [p[j], p[i]];
                }
                for (let i = 0; i < 512; i++) perm[i] = p[i & 255];
            })();

            function fade(t) { return t * t * t * (t * (t * 6 - 15) + 10); }
            function lerp(a, b, t) { return a + t * (b - a); }
            function dot(g, x, y) { return g[0] * x + g[1] * y; }

            function noise2(x, y) {
                const X = Math.floor(x) & 255;
                const Y = Math.floor(y) & 255;
                const xf = x - Math.floor(x);
                const yf = y - Math.floor(y);
                const u = fade(xf);
                const v = fade(yf);

                const aa = perm[X + perm[Y]] & 7;
                const ab = perm[X + perm[Y + 1]] & 7;
                const ba = perm[X + 1 + perm[Y]] & 7;
                const bb = perm[X + 1 + perm[Y + 1]] & 7;

                const x1 = lerp(dot(grad3[aa], xf, yf), dot(grad3[ba], xf - 1, yf), u);
                const x2 = lerp(dot(grad3[ab], xf, yf - 1), dot(grad3[bb], xf - 1, yf - 1), u);
                return lerp(x1, x2, v);
            }

            function fbm(x, y, octaves = 4) {
                let amp = 0.5, freq = 1, sum = 0, norm = 0;
                for (let i = 0; i < octaves; i++) {
                    sum += amp * noise2(x * freq, y * freq);
                    norm += amp;
                    amp *= 0.5;
                    freq *= 2;
                }
                return sum / norm;
            }

            // ---------- Paleta grisácea cálida (warm gray) ----------
            const palette = [
                [250, 249, 247],
                [243, 241, 237],
                [230, 226, 220],
                [213, 208, 200],
                [163, 157, 148],
            ];

            function paletteAt(t) {
                const n = palette.length;
                const x = ((t % 1) + 1) % 1 * n;
                const i = Math.floor(x);
                const f = x - i;
                const c1 = palette[i % n];
                const c2 = palette[(i + 1) % n];
                return [
                    Math.round(lerp(c1[0], c2[0], f)),
                    Math.round(lerp(c1[1], c2[1], f)),
                    Math.round(lerp(c1[2], c2[2], f))
                ];
            }

            // ---------- Animación ----------
            let start = performance.now();

            const GRID = 30;
            let cols = 0, rows = 0;

            function computeGrid() {
                cols = Math.max(8, Math.floor(GRID));
                rows = Math.max(8, Math.floor(GRID * 0.6));
            }
            computeGrid();
            window.addEventListener('resize', computeGrid);

            function render(now) {
                const t = (now - start) * 0.00025;

                const hero = document.querySelector('.landing-hero');
                if (!hero) { requestAnimationFrame(render); return; }
                const rect = hero.getBoundingClientRect();
                W = rect.width;
                H = rect.height;

                if (canvas.width !== Math.floor(W * dpr) || canvas.height !== Math.floor(H * dpr)) {
                    resize();
                }

                ctx.clearRect(0, 0, canvas.width, canvas.height);
                ctx.globalCompositeOperation = 'source-over';

                const cellW = W / cols;
                const cellH = H / rows;
                const radius = Math.max(cellW, cellH) * 2.4;

                for (let y = 0; y < rows; y++) {
                    for (let x = 0; x < cols; x++) {
                        const nx = x / cols;
                        const ny = y / rows;

                        const n1 = fbm(nx * 4.0 + t * 1.5, ny * 4.0 - t * 1.2, 3);
                        const n2 = fbm(nx * 8.0 - t * 0.8 + 10, ny * 8.0 + t * 1.4 + 20, 3);
                        const n = (n1 + n2) * 0.5;

                        const hueT = (n * 0.5 + 0.5 + t * 0.4) % 1;
                        const [r, g, b] = paletteAt(hueT);

                        const alpha = Math.max(0, n * 0.6 + 0.1) * 0.5;

                        const cx = x * cellW + cellW * 0.5;
                        const cy = y * cellH + cellH * 0.5;

                        const grad = ctx.createRadialGradient(cx, cy, 0, cx, cy, radius);
                        grad.addColorStop(0, `rgba(${r},${g},${b},${alpha})`);
                        grad.addColorStop(1, `rgba(${r},${g},${b},0)`);

                        ctx.fillStyle = grad;
                        ctx.beginPath();
                        ctx.arc(cx, cy, radius * 1.4, 0, Math.PI * 2);
                        ctx.fill();
                    }
                }

                requestAnimationFrame(render);
            }

            requestAnimationFrame(render);
        })();
    </script>
</body>
</html>