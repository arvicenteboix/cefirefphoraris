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
                <a href="#" class="uk-button uk-button-text uk-button-small" data-action="open-login">
                    <i class="fa-solid fa-right-to-bracket uk-margin-small-right" aria-hidden="true"></i>
                    Inicia sessió
                </a>
            </p>
            @if (Route::has('register'))
                <p class="landing-hero-login" style="margin-top: 0.5rem;">
                    <a href="{{ route('register') }}" class="uk-button uk-button-text uk-button-small">
                        <i class="fa-solid fa-user-plus uk-margin-small-right" aria-hidden="true"></i>
                        Registra't
                    </a>
                </p>
            @endif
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

    <!-- Login Modal -->
    <div id="login-modal-backdrop" class="login-backdrop" style="display: none;"></div>

    <div id="login-modal" class="uk-flex-top" style="display: none;">
        <div class="login-modal-card" style="max-width: 440px; background-color: var(--cf-paper); border-radius: 16px; box-shadow: 0 24px 48px rgba(30, 28, 25, 0.18);">
            <button class="login-modal-close" type="button" data-action="close-login" aria-key="Tancar">
                <i class="fa-solid fa-xmark" style="font-size: 1.125rem; color: var(--cf-text-muted);"></i>
            </button>
            
            <div class="login-modal-header uk-text-center uk-margin-bottom">
                <div class="login-modal-avatar" style="width: 64px; height: 64px; background: var(--cf-accent-soft); border-radius: 16px; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
                    <i class="fa-solid fa-lock" style="font-size: 1.75rem; color: var(--cf-accent);"></i>
                </div>
                <h2 class="uk-modal-title" style="font-size: 1.5rem; font-weight: 700; color: var(--cf-text-strong); margin: 0 0 0.25rem; letter-spacing: -0.02em;">Inicia sessió</h2>
                <p style="color: var(--cf-text-muted); font-size: 0.95rem; margin: 0;">Accedeix a la intranet del CEFIRE FP</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="uk-form-stacked" id="login-form">
                @csrf
                <div class="uk-margin">
                    <label for="email" class="uk-form-label" style="font-weight: 600; color: var(--cf-text); font-size: 0.95rem;">{{ __('E-Mail Address') }}</label>
                    <div class="uk-form-controls">
                        <div class="uk-inline login-input-wrapper" style="width: 100%; position: relative;">
                            <span class="uk-form-icon login-input-icon" style="color: var(--cf-text-muted); font-size: 1.125rem;"><i class="fa-solid fa-envelope" aria-hidden="true"></i></span>
                            <input class="uk-input @error('email') uk-form-danger @enderror login-input" 
                                   name="email" id="email" type="email"
                                   value="{{ old('email') }}" required autocomplete="email" autofocus
                                   style="width: 100%; padding: 5px 10px 5px 38px; border-radius: 10px; border-color: var(--cf-line); background: var(--cf-page); transition: border-color 0.2s ease, box-shadow 0.2s ease; min-height: 52px; font-size: 1rem; box-sizing: border-box;">
                        </div>
                        @error('email')
                        <span class="uk-text-danger uk-text-small" style="margin-top: 0.4rem; display: block;">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="uk-margin">
                    <label for="password" class="uk-form-label" style="font-weight: 600; color: var(--cf-text); font-size: 0.95rem;">{{ __('Password') }}</label>
                    <div class="uk-form-controls">
                        <div class="uk-inline login-input-wrapper" style="width: 100%; position: relative;">
                            <span class="uk-form-icon login-input-icon" style="color: var(--cf-text-muted); font-size: 1.125rem;"><i class="fa-solid fa-lock" aria-hidden="true"></i></span>
                            <input id="password" type="password"
                                   class="uk-input @error('password') uk-form-danger @enderror login-input" name="password" required
                                   autocomplete="current-password"
                                   style="width: 100%; padding: 5px 10px 5px 38px; border-radius: 10px; border-color: var(--cf-line); background: var(--cf-page); transition: border-color 0.2s ease, box-shadow 0.2s ease; min-height: 52px; font-size: 1rem; box-sizing: border-box;">
                        </div>
                        @error('password')
                        <span class="uk-text-danger uk-text-small" style="margin-top: 0.4rem; display: block;">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="uk-margin" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.75rem;">
                    <div class="uk-form-controls">
                        <label style="display: flex; align-items: center; gap: 0.6rem; cursor: pointer;">
                            <input class="uk-checkbox" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }} style="accent-color: var(--cf-accent); width: 1.125rem; height: 1.125rem;">
                            <span style="color: var(--cf-text); font-size: 0.95rem;">{{ __('Remember Me') }}</span>
                        </label>
                    </div>
                    @if (Route::has('password.request'))
                        <a class="uk-button uk-button-text uk-button-small" href="{{ route('password.request') }}" style="color: var(--cf-accent); font-weight: 500; font-size: 0.9rem;">
                            {{ __('Forgot Your Password?') }}
                        </a>
                    @endif
                </div>

                <div class="uk-margin-top">
                    <button type="submit" class="uk-button uk-button-primary login-submit" style="width: 100%; padding: 1rem; font-size: 1.05rem; font-weight: 600; border-radius: 10px; background-color: var(--cf-accent); border-color: var(--cf-accent); color: white; transition: background-color 0.15s ease, border-color 0.15s ease, transform 0.1s ease; min-height: 52px;">
                        {{ __('Log In') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // --- Login Modal Handler (vanilla JS, no UIkit JS dependency) ---
        (function () {
            const backdrop = document.getElementById('login-modal-backdrop');
            const modal = document.getElementById('login-modal');
            const form = document.getElementById('login-form');
            const openBtn = document.querySelector('[data-action="open-login"]');
            const closeBtn = document.querySelector('[data-action="close-login"]');

            if (!backdrop || !modal || !form || !openBtn || !closeBtn) return;

            function openModal() {
                backdrop.style.display = 'block';
                // pequeño timeout para permitir que el backdrop renderice antes de animar opacity
                requestAnimationFrame(() => {
                    backdrop.classList.add('show');
                    modal.classList.add('show');
                    modal.style.display = 'block';
                });
                document.body.style.overflow = 'hidden';
                form.querySelector('#email')?.focus();
            }

            function closeModal() {
                backdrop.classList.remove('show');
                modal.classList.remove('show');
                // Esperar a que termine la transición antes de ocultar completamente
                setTimeout(() => {
                    modal.style.display = 'none';
                    backdrop.style.display = 'none';
                }, 300);
                document.body.style.overflow = '';
                // reset form
                form.reset();
                form.querySelectorAll('.uk-form-danger').forEach(el => el.classList.remove('uk-form-danger'));
                form.querySelectorAll('.uk-text-danger').forEach(el => el.remove());
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Inicia sessió';
                }
            }

            openBtn.addEventListener('click', function(e) {
                e.preventDefault();
                openModal();
            });

            closeBtn.addEventListener('click', closeModal);

            backdrop.addEventListener('click', closeModal);

            // Cerrar con tecla ESC
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && modal.style.display === 'block') {
                    closeModal();
                }
            });

            // Handle form submission with AJAX
            form.addEventListener('submit', async function(e) {
                const submitBtn = form.querySelector('button[type="submit"]');
                const originalText = submitBtn.textContent;
                
                try {
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Entrant...';
                    
                    const formData = new FormData(form);
                    const response = await fetch(form.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        },
                        credentials: 'same-origin'
                    });

                    if (response.redirected) {
                        window.location.href = response.url;
                        return;
                    }

                    if (response.ok) {
                        const data = await response.json();
                        if (data.redirect) {
                            window.location.href = data.redirect;
                        } else {
                            window.location.reload();
                        }
                    } else {
                        const data = await response.json().catch(() => ({}));
                        showErrors(data.errors || {});
                        submitBtn.disabled = false;
                        submitBtn.textContent = originalText;
                    }
                } catch (err) {
                    console.error('Login error:', err);
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalText;
                }
            });

            function showErrors(errors) {
                form.querySelectorAll('.uk-form-danger').forEach(el => el.classList.remove('uk-form-danger'));
                form.querySelectorAll('.uk-text-danger').forEach(el => el.remove());

                Object.entries(errors).forEach(([field, messages]) => {
                    const input = form.querySelector(`[name="${field}"]`);
                    if (input) {
                        input.classList.add('uk-form-danger');
                        const errorDiv = document.createElement('span');
                        errorDiv.className = 'uk-text-danger uk-text-small';
                        errorDiv.style.cssText = 'margin-top: 0.35rem; display: block;';
                        errorDiv.textContent = Array.isArray(messages) ? messages[0] : messages;
                        input.parentNode.parentNode.appendChild(errorDiv);
                    }
                });
            }
        })();

        // --- Psychedelic waves canvas ---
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