<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Kiosk: Buku Tamu Pelindo</title>
        <meta name="description" content="Daftarkan kunjungan ke Pelindo Regional 1 Dumai melalui Buku Tamu Digital. Isi data tamu dan dapatkan badge QR untuk proses kunjungan.">
        <link rel="canonical" href="{{ route('kiosk') }}">
        <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
        @include('partials.pwa-head')
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
        <script>
            try {
                const savedTheme = localStorage.getItem('bukutamu-theme');
                if (savedTheme === 'dark' || savedTheme === 'light') {
                    document.documentElement.dataset.theme = savedTheme;
                }
            } catch (error) {
                console.warn('Preferensi tema tidak dapat dibaca.', error);
            }
        </script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            :root {
                --bank-navy: #091a3a;
                --bank-blue: #1d4ed8;
                --bank-light: #e6edf8;
                --bank-bg: #f5f7fb;
                --bank-gray: #53627a;
                --bank-green: #22c55e;
            }

            html[data-theme="dark"] {
                color-scheme: dark;
            }

            [data-theme="dark"] body {
                color: #e2e8f0;
                background:
                    radial-gradient(circle at top left, rgba(59,130,246,0.12), transparent 24%),
                    radial-gradient(circle at bottom right, rgba(37,99,235,0.14), transparent 18%),
                    #0f172a;
            }

            [data-theme="dark"] .bg-bank-bg {
                background-color: #0f172a !important;
            }

            [data-theme="dark"] [class~="to-bank-bg"] {
                --tw-gradient-to: #0f172a var(--tw-gradient-to-position) !important;
            }

            [data-theme="dark"] .bg-white,
            [data-theme="dark"] [class~="bg-white/90"],
            [data-theme="dark"] .soft-card {
                background-color: #1e293b !important;
            }

            .kiosk-faq {
                --faq-top: #fff;
                --faq-bottom: #f5f7fa;
                --faq-fade: clamp(2rem, 5vw, 3.5rem);
                background-image: linear-gradient(
                    to bottom,
                    var(--faq-top) 0,
                    transparent var(--faq-fade),
                    transparent calc(100% - var(--faq-fade)),
                    var(--faq-bottom) 100%
                );
            }

            [data-theme="dark"] .kiosk-faq {
                --faq-top: #1e293b;
                --faq-bottom: #0f172a;
            }

            [data-theme="dark"] .logo-tile {
                background-color: #fff !important;
            }

            [data-theme="dark"] .text-bank-navy,
            [data-theme="dark"] .text-slate-900 {
                color: #e2e8f0 !important;
            }

            [data-theme="dark"] .text-bank-gray,
            [data-theme="dark"] .section-copy {
                color: #a8b8d0 !important;
            }

            [data-theme="dark"] .border-bank-light,
            [data-theme="dark"] .soft-card,
            [data-theme="dark"] .arrival-form,
            [data-theme="dark"] .visit-choice {
                border-color: #334155 !important;
            }

            [data-theme="dark"] .bg-bank-light,
            [data-theme="dark"] .visit-choice,
            [data-theme="dark"] .form-input {
                background-color: #263449 !important;
            }

            [data-theme="dark"] .form-input {
                color: #e2e8f0 !important;
                border-color: #475569 !important;
            }

            [data-theme="dark"] .form-input::placeholder {
                color: #94a3b8 !important;
            }

            [data-theme="dark"] .form-input:focus,
            [data-theme="dark"] .visit-choice:has(input:checked) {
                background-color: #1e3a5f !important;
            }

            [data-theme="dark"] .bg-amber-50 {
                background-color: #422d12 !important;
                border-color: #78551b !important;
            }

            [data-theme="dark"] .text-amber-800,
            [data-theme="dark"] .text-amber-900 {
                color: #fcd34d !important;
            }

            [data-theme="dark"] .bg-red-50 {
                background-color: #451a24 !important;
                border-color: #7f1d32 !important;
            }

            [data-theme="dark"] .text-red-600,
            [data-theme="dark"] .text-bank-red {
                color: #fca5a5 !important;
            }

            [data-theme="dark"] .bg-violet-100 {
                background-color: #3b2b5a !important;
            }

            [data-theme="dark"] .text-violet-600 {
                color: #c4b5fd !important;
            }

            [data-theme="dark"] .camera-shell {
                border-color: #475569 !important;
                box-shadow: inset 0 0 0 5px rgba(30, 41, 59, 0.7), 0 12px 28px rgba(0, 0, 0, 0.2);
            }

            [data-theme="dark"] .arrival-form,
            [data-theme="dark"] .success-modal-card {
                background-color: #1e293b !important;
                color: #e2e8f0 !important;
            }

            [data-theme="dark"] [class~="bg-white/80"] {
                background-color: #1e293b !important;
            }

            /* Non-mirror (default): tampil apa adanya (sesuai sensor kamera). */
            .mirror-y { transform: scaleX(-1); }
            /* Smooth scroll untuk navigasi anchor landing (#formulir, #layanan, dst). */
            html { scroll-behavior: smooth; }
            /* Sembunyikan konten Alpine sebelum inisialisasi (anti-flash). */
            [x-cloak] { display: none !important; }

            body {
                background:
                    radial-gradient(circle at top left, rgba(59,130,246,0.08), transparent 24%),
                    radial-gradient(circle at bottom right, rgba(37,99,235,0.10), transparent 18%),
                    var(--bank-bg);
            }

            .hero-orb {
                position: absolute;
                border-radius: 9999px;
                filter: blur(42px);
                opacity: 0.55;
                animation: float 12s ease-in-out infinite alternate;
                pointer-events: none;
                will-change: transform;
            }

            .hero-orb.one {
                width: 18rem;
                height: 18rem;
                top: 14%;
                left: 8%;
                background: rgba(96,165,250,0.30);
            }

            .hero-orb.two {
                width: 16rem;
                height: 16rem;
                right: 12%;
                bottom: 8%;
                background: rgba(59,130,246,0.26);
                animation-delay: 1.2s;
            }

            .hero-pelindo-track {
                position: absolute;
                inset: 0;
                z-index: 1;
                container-type: size;
                pointer-events: none;
            }

            .hero-pelindo-mark {
                --mark-width: clamp(5rem, 12vw, 9rem);
                --edge-gap: 0.75rem;
                --drift-x: min(0px, calc(var(--mark-width) + 2 * var(--edge-gap) - 100cqw));
                --drift-y: max(0px, calc(100cqh - var(--mark-width) * 1.11 - 2 * var(--edge-gap)));
                position: absolute;
                top: var(--edge-gap);
                right: var(--edge-gap);
                width: var(--mark-width);
                opacity: 0.5;
                filter: drop-shadow(0 12px 20px rgba(2, 12, 35, 0.12));
                animation: hero-pelindo-drift 47s linear infinite,
                           hero-pelindo-bob 29s linear infinite;
                pointer-events: none;
                will-change: translate, transform;
            }

            .hero-pelindo-mark svg {
                display: block;
                width: 100%;
                height: auto;
            }

            .success-modal-card {
                animation: success-modal-in 420ms cubic-bezier(0.22, 1, 0.36, 1) both;
            }

            .success-check {
                animation: success-check-pop 500ms ease-out 120ms both;
            }

            .success-check path {
                stroke-dasharray: 24;
                stroke-dashoffset: 24;
                animation: success-check-draw 500ms ease-out 220ms forwards;
            }

            .badge-link-entrance {
                animation: badge-link-in 450ms ease-out 260ms both;
            }

            .glass-soft {
                background: rgba(255,255,255,0.05);
                border: 1px solid rgba(255,255,255,0.15);
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
            }

            .floating-glass-nav {
                background: rgba(9, 26, 58, 0.26);
                border: 1px solid rgba(255,255,255,0.14);
                box-shadow: 0 10px 30px rgba(9, 26, 58, 0.18);
                backdrop-filter: blur(16px);
                -webkit-backdrop-filter: blur(16px);
            }

            .soft-card {
                background: rgba(255,255,255,0.78);
                border: 1px solid rgba(148,163,184,0.18);
                box-shadow: 0 16px 35px rgba(15,23,42,0.05);
                transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
            }

            .soft-card:hover {
                transform: translateY(-4px);
                box-shadow: 0 20px 45px rgba(15,23,42,0.08);
                border-color: rgba(37,99,235,0.22);
            }

            .reveal {
                opacity: 0;
                transform: translateY(18px);
                transition: opacity 0.6s ease, transform 0.6s ease;
            }

            .reveal.is-visible {
                opacity: 1;
                transform: translateY(0);
            }

            .inline-pill {
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
                border-radius: 9999px;
                padding: 0.45rem 0.9rem;
                background: rgba(255,255,255,0.08);
                border: 1px solid rgba(255,255,255,0.14);
                color: rgba(255,255,255,0.82);
            }

            .section-kicker {
                letter-spacing: 0.18em;
                font-size: 0.68rem;
                font-weight: 700;
                text-transform: uppercase;
                color: #1d4ed8;
            }

            .section-title {
                letter-spacing: -0.05em;
                line-height: 1.1;
            }

            .section-copy {
                color: #53627a;
                line-height: 1.7;
            }

            .arrival-form {
                border: 1px solid rgba(148, 163, 184, 0.24);
                box-shadow: 0 24px 60px rgba(15, 23, 42, 0.08);
            }

            .form-input {
                min-height: 3rem;
                background: rgba(248, 250, 252, 0.72);
                transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
            }

            .form-input:focus {
                background: #fff;
                box-shadow: 0 0 0 4px rgba(29, 78, 216, 0.08);
            }

            .visit-choice {
                min-height: 3.25rem;
                border-color: rgba(148, 163, 184, 0.3);
                background: rgba(248, 250, 252, 0.68);
                transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
            }

            .visit-choice:hover {
                transform: translateY(-1px);
                border-color: rgba(29, 78, 216, 0.32);
                background: #fff;
            }

            .visit-choice:has(input:checked) {
                border-color: rgba(29, 78, 216, 0.58);
                background: rgba(29, 78, 216, 0.06);
                box-shadow: 0 8px 18px rgba(29, 78, 216, 0.08);
            }

            .camera-shell {
                border-color: rgba(148, 163, 184, 0.32);
                box-shadow: inset 0 0 0 5px rgba(248, 250, 252, 0.7), 0 12px 28px rgba(15, 23, 42, 0.06);
            }

            .service-media {
                position: relative;
                overflow: hidden;
            }

            .service-media img {
                transition: transform 0.45s ease;
            }

            .service-icon {
                position: absolute;
                top: 1rem;
                right: 1rem;
                display: inline-flex;
                width: 2.75rem;
                height: 2.75rem;
                align-items: center;
                justify-content: center;
                border: 1px solid rgba(255, 255, 255, 0.32);
                border-radius: 0.9rem;
                color: #fff;
                background: rgba(9, 26, 58, 0.54);
                box-shadow: 0 10px 22px rgba(9, 26, 58, 0.2);
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
                transition: transform 0.35s ease, background-color 0.35s ease, box-shadow 0.35s ease;
            }

            .soft-card:hover .service-media img {
                transform: scale(1.035);
            }

            .soft-card:hover .service-icon {
                transform: translateY(-3px) rotate(6deg) scale(1.06);
                background: rgba(29, 78, 216, 0.82);
                box-shadow: 0 14px 28px rgba(9, 26, 58, 0.28);
            }

            .nav-btn,
            .hero-cta,
            .hero-ghost,
            .primary-btn,
            .secondary-btn {
                transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease, background-color 0.2s ease;
            }

            .nav-btn:hover,
            .hero-cta:hover,
            .hero-ghost:hover,
            .primary-btn:hover,
            .secondary-btn:hover {
                transform: translateY(-1px);
            }

            .hero-action-button,
            .primary-action,
            .secondary-action,
            .ghost-action {
                border-radius: 0.9rem;
                font-weight: 600;
                letter-spacing: -0.01em;
            }

            @media (max-width: 640px) {
                .mobile-stack {
                    display: flex;
                    flex-direction: column;
                    width: 100%;
                }

                .mobile-stack > * {
                    width: 100%;
                }

                .nav-shell {
                    gap: 0.75rem;
                }

            }

            .primary-btn:active,
            .secondary-btn:active,
            .hero-cta:active,
            .hero-ghost:active {
                transform: translateY(0) scale(0.99);
            }

            @keyframes float {
                0% {
                    transform: translate3d(0, 0, 0) scale(1);
                }
                100% {
                    transform: translate3d(18px, -20px, 0) scale(1.05);
                }
            }

            @keyframes hero-pelindo-drift {
                0%, 100% { translate: calc(var(--drift-x) * 0.13) 0; }
                17% { translate: calc(var(--drift-x) * 0.39) 0; }
                39% { translate: var(--drift-x) 0; animation-timing-function: ease-out; }
                56% { translate: calc(var(--drift-x) * 0.78) 0; animation-timing-function: ease-in-out; }
                68% { translate: calc(var(--drift-x) * 0.86) 0; animation-timing-function: ease-in; }
                90% { translate: 0 0; animation-timing-function: ease-in-out; }
            }

            @keyframes hero-pelindo-bob {
                0%, 100% { transform: translateY(calc(var(--drift-y) * 0.16)) rotate(-2deg) scale(1); }
                19% { transform: translateY(calc(var(--drift-y) * 0.44)) rotate(2deg) scale(1.02); }
                34% { transform: translateY(calc(var(--drift-y) * 0.27)) rotate(-1deg) scale(0.99); }
                61% { transform: translateY(var(--drift-y)) rotate(4deg) scale(0.94); }
                79% { transform: translateY(calc(var(--drift-y) * 0.62)) rotate(1deg) scale(0.98); }
                91% { transform: translateY(0) rotate(-3deg) scale(1); animation-timing-function: ease-in-out; }
            }

            @keyframes success-modal-in {
                from {
                    opacity: 0;
                    transform: translateY(16px) scale(0.97);
                }
                to {
                    opacity: 1;
                    transform: translateY(0) scale(1);
                }
            }

            @keyframes success-check-pop {
                from {
                    opacity: 0;
                    transform: scale(0.7);
                }
                to {
                    opacity: 1;
                    transform: scale(1);
                }
            }

            @keyframes success-check-draw {
                to {
                    stroke-dashoffset: 0;
                }
            }

            @keyframes badge-link-in {
                from {
                    opacity: 0;
                    transform: translateY(8px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }



            @media (min-width: 1024px) and (hover: hover) and (pointer: fine) and (prefers-reduced-motion: no-preference) {
                .kiosk-about-photo {
                    transition: transform 360ms ease, box-shadow 360ms ease;
                }

                .kiosk-about-photo img {
                    transition: transform 540ms ease;
                }

                .kiosk-about-photo:hover {
                    position: relative;
                    z-index: 2;
                    transform: translateY(-4px) scale(1.08);
                    box-shadow: 0 14px 30px rgba(15, 23, 42, 0.18);
                }

                .kiosk-about-photo:hover img {
                    transform: scale(1.035);
                }
            }

            @media (prefers-reduced-motion: reduce) {
                html { scroll-behavior: auto; }
                *, *::before, *::after {
                    animation-duration: 0.01ms !important;
                    animation-iteration-count: 1 !important;
                    transition-duration: 0.01ms !important;
                }
                .reveal {
                    opacity: 1;
                    transform: none;
                }
                .hero-pelindo-mark {
                    animation: none;
                }
                .success-modal-card,
                .success-check,
                .success-check path,
                .badge-link-entrance {
                    animation: none;
                }
            }

            /* ===== Floating WhatsApp button ===== */
            @media (max-width: 639px) {
                .nav-shell {
                    top: calc(0.75rem + env(safe-area-inset-top));
                    left: max(0.5rem, env(safe-area-inset-left));
                    right: max(0.5rem, env(safe-area-inset-right));
                    border-radius: 1rem;
                    gap: 0.5rem;
                    padding: 0.625rem 0.75rem;
                }

                .kiosk-hero {
                    min-height: 100vh;
                    min-height: 100svh;
                }

                .kiosk-hero-content {
                    padding-top: calc(7rem + env(safe-area-inset-top));
                    padding-bottom: calc(5rem + env(safe-area-inset-bottom));
                }

                .kiosk-hero-scroll {
                    bottom: calc(1.25rem + env(safe-area-inset-bottom));
                }
            }

            .wa-float {
                position: relative;
                display: flex;
                height: 3.5rem;
                width: 3.5rem;
                align-items: center;
                justify-content: center;
                border-radius: 9999px;
                background: #25d366;
                color: #fff;
                box-shadow: 0 14px 30px rgba(37, 211, 102, 0.45);
                transition: transform 0.22s ease, box-shadow 0.22s ease, background-color 0.22s ease;
                z-index: 50;
            }

            .wa-float:hover {
                transform: translateY(-3px) scale(1.06);
                background: #1ebe5b;
                box-shadow: 0 20px 40px rgba(37, 211, 102, 0.55);
            }

            .wa-float svg {
                position: relative;
                z-index: 2;
                height: 1.9rem;
                width: 1.9rem;
            }

            .wa-ping {
                position: absolute;
                inset: 0;
                border-radius: 9999px;
                background: #25d366;
                animation: wa-ping 2.4s cubic-bezier(0, 0, 0.2, 1) infinite;
            }

            @keyframes wa-ping {
                0% {
                    transform: scale(1);
                    opacity: 0.55;
                }
                75%, 100% {
                    transform: scale(1.9);
                    opacity: 0;
                }
            }

            .wa-tip {
                position: absolute;
                right: 4.5rem;
                top: 50%;
                transform: translateY(-50%) translateX(6px);
                white-space: nowrap;
                padding: 0.55rem 0.9rem;
                border-radius: 9999px;
                background: rgba(9, 26, 58, 0.92);
                color: #fff;
                font-size: 0.72rem;
                font-weight: 600;
                letter-spacing: 0.02em;
                box-shadow: 0 10px 24px rgba(9, 26, 58, 0.28);
                opacity: 0;
                pointer-events: none;
                transition: opacity 0.22s ease, transform 0.22s ease;
                z-index: 50;
            }

            .wa-float:hover + .wa-tip,
            .wa-float:focus-visible + .wa-tip {
                opacity: 1;
                transform: translateY(-50%) translateX(0);
            }

            @media (prefers-reduced-motion: reduce) {
                .wa-ping {
                    animation: none;
                }
            }
        </style>
    </head>
    <body data-lenis x-data="{
        formOpen: false,
        darkMode: document.documentElement.dataset.theme === 'dark',
        toggleTheme() {
            this.darkMode = !this.darkMode;
            const theme = this.darkMode ? 'dark' : 'light';
            document.documentElement.dataset.theme = theme;
            try {
                localStorage.setItem('bukutamu-theme', theme);
            } catch (error) {
                console.warn('Preferensi tema tidak dapat disimpan.', error);
            }
        },
        openForm() {
            const wasClosed = !this.formOpen;
            this.formOpen = true;
            this.$nextTick(() => {
                if (wasClosed) window.dispatchEvent(new Event('kiosk:form-opened'));

                const formSection = document.getElementById('formulir');
                if (!formSection) return;

                const root = document.documentElement;
                const previousScrollBehavior = root.style.scrollBehavior;
                root.style.scrollBehavior = 'auto';
                formSection.scrollIntoView({ behavior: 'auto', block: 'start' });
                requestAnimationFrame(() => {
                    root.style.scrollBehavior = previousScrollBehavior;
                });
            });
        }
    }" @open-form.window="openForm()" class="font-sans antialiased min-h-screen text-bank-navy relative overflow-x-hidden">

        <x-splash duration="2" />
        <div id="page-loading-overlay" data-page-skeleton="kiosk" class="page-loading-overlay" role="status" aria-live="polite" aria-hidden="false" aria-label="Halaman kunjungan sedang dimuat">
            @include('components.landing-skeleton')
        </div>
        <div data-page-skeleton="dashboard" hidden aria-hidden="true" class="fixed inset-0 z-[120] overflow-y-auto bg-bank-bg text-bank-navy" role="status" aria-label="Dashboard sedang dimuat">
            @include('components.dashboard-skeleton')
        </div>

        {{-- ============ NAVBAR (over hero) ============ --}}
        <header id="awal" class="relative z-40 h-0">
            <nav class="floating-glass-nav nav-shell fixed inset-x-0 top-4 mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 rounded-2xl px-5 py-3.5 sm:flex-nowrap">
                <a href="#" class="flex min-w-0 items-center gap-2 sm:gap-2.5">
                    <span class="logo-tile flex h-8 w-8 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-white p-1 ring-1 ring-white/25 sm:h-10 sm:w-10">
                        <img src="{{ asset('images/logo_pelindo_aja.png') }}" alt="Logo Pelindo" class="h-full w-full object-contain">
                    </span>
                    <span class="leading-tight text-white">
                        <span class="block text-sm font-bold tracking-widest">PELINDO</span>
                        <span class="block text-[10px] text-white/70">Regional 1 Dumai</span>
                    </span>
                </a>
                <nav class="hidden items-center gap-8 text-sm font-medium text-white/75 lg:flex">
                    <a href="#layanan" class="transition-colors hover:text-white">Layanan</a>
                    <a href="#tentang" class="transition-colors hover:text-white">Tentang</a>
                    <a href="#faq" class="transition-colors hover:text-white">FAQ</a>
                    <a href="https://pelindo.id/port/pelabuhan-dumai" target="_blank" rel="noopener" class="transition-colors hover:text-white">Website Resmi</a>
                </nav>
                <div class="flex w-full flex-wrap items-center justify-between gap-1 sm:w-auto sm:shrink-0 sm:flex-nowrap sm:gap-3">
                    <button type="button" @click="toggleTheme()" :aria-label="darkMode ? 'Aktifkan mode terang' : 'Aktifkan mode gelap'" :title="darkMode ? 'Mode terang' : 'Mode gelap'" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/10 text-white ring-1 ring-white/25 transition-colors hover:bg-white/20">
                        <svg x-show="!darkMode" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/></svg>
                        <svg x-show="darkMode" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M20.2 15.3A8.5 8.5 0 0 1 8.7 3.8 8.5 8.5 0 1 0 20.2 15.3Z"/></svg>
                    </button>
                    <div class="flex items-center gap-1 sm:gap-3">
                        <a href="#formulir" @click.prevent="openForm()" class="whitespace-nowrap rounded-xl border border-white/25 bg-white/10 px-2.5 py-2 text-xs font-semibold text-white transition-colors hover:bg-white/20 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white sm:px-4 sm:text-sm">Form Tamu</a>
                        <a href="{{ route('gate.form') }}" class="whitespace-nowrap rounded-xl border border-white/25 bg-white/10 px-2.5 py-2 text-xs font-semibold text-white transition-colors hover:bg-white/20 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white sm:px-4 sm:text-sm">Form Gate</a>
                        @auth
                            <a href="{{ route('dashboard') }}" aria-label="Buka dashboard petugas" class="nav-btn rounded-xl bg-bank-blue px-2.5 py-2 text-xs font-semibold text-white shadow-[0_10px_26px_rgba(29,78,216,0.32)] transition-colors hover:bg-indigo-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white sm:px-4 sm:text-sm">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" aria-label="Login admin atau petugas" title="Login admin atau petugas" class="rounded-xl border border-white/25 bg-white/10 px-2.5 py-2 text-xs font-semibold text-white transition-colors hover:bg-white/20 sm:px-3 sm:text-sm"><span class="sm:hidden">Admin</span><span class="hidden sm:inline">Login Admin</span></a>
                        @endauth
                    </div>
                </div>
            </nav>
        </header>

        {{-- ============ HERO (foto + overlay navy, ala Brainwave) ============ --}}
        <section class="kiosk-hero relative flex min-h-screen items-center justify-center overflow-hidden bg-bank-navy">
            <span class="hero-orb one"></span>
            <span class="hero-orb two"></span>
            <div class="hero-pelindo-track" aria-hidden="true">
                <div class="hero-pelindo-mark">
                    <svg viewBox="174 147 693 766" role="presentation" focusable="false">
                        <image href="{{ asset('images/logo-pelindo-aja-rmbg.webp') }}" width="1024" height="1024" />
                    </svg>
                </div>
            </div>
            {{-- Ganti gambar: simpan foto Anda sebagai public/images/landing/hero.webp --}}
            <img src="{{ asset('images/landing/hero.webp') }}" alt="Pelabuhan Dumai" fetchpriority="high" decoding="async" class="absolute inset-0 h-full w-full object-cover opacity-80" onerror="this.remove()">
            <div class="absolute inset-0 bg-gradient-to-b from-bank-navy/75 via-bank-navy/55 via-40% to-bank-bg"></div>

            <div class="kiosk-hero-content relative z-10 mx-auto max-w-3xl px-5 pb-24 pt-28 text-center">
                <div class="reveal mb-6 inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-1.5 text-xs text-white/80 ring-1 ring-white/20">
                    Kantor PT. Pelindo Regional 1 Dumai: Buku Tamu Digital
                </div>
                <h1 class="reveal text-4xl font-bold leading-tight tracking-tight text-white sm:text-5xl">Selamat Datang di<br class="hidden sm:block"> Pelabuhan Dumai</h1>
                <p class="reveal mx-auto mt-4 max-w-xl text-justify text-sm leading-relaxed text-white/70 sm:text-base" style="text-align-last: center;">
                    PT. Pelindo (Persero) Regional 1 Dumai melayani kegiatan kepelabuhanan, logistik, dan industri di wilayah Dumai, Riau.
                    Daftarkan kunjungan Anda secara digital. Resepsionis kami siap memverifikasi kehadiran Anda.
                </p>

                <div class="reveal mobile-stack mt-8 flex flex-wrap items-center justify-center gap-3">
                    <a href="#formulir" @click.prevent="openForm()" class="hero-action-button hero-cta rounded-xl bg-bank-blue px-6 py-3 text-sm font-semibold text-white shadow-[0_16px_35px_rgba(29,78,216,0.32)] hover:bg-indigo-700">Isi Formulir Kunjungan</a>
                    <a href="#tentang" class="hero-action-button hero-ghost rounded-xl bg-white/10 px-6 py-3 text-sm font-semibold text-white ring-1 ring-white/30 backdrop-blur transition-colors hover:bg-white/20">Kenali Pelabuhan Kami</a>
                </div>

                {{-- Alur singkat --}}
                <div class="reveal mt-10 flex flex-wrap items-center justify-center gap-2 text-[11px] text-white/70 sm:text-xs">
                    <span class="inline-pill">1. Isi Formulir</span>
                    <span aria-hidden="true">→</span>
                    <span class="inline-pill">2. Foto Wajah</span>
                    <span aria-hidden="true">→</span>
                    <span class="inline-pill">3. Verifikasi Resepsionis</span>
                    <span aria-hidden="true">→</span>
                    <span class="inline-pill">4. Dapat Badge QR</span>
                </div>
            </div>

            <a href="#statistik" aria-label="Gulir ke bawah" class="kiosk-hero-scroll absolute bottom-6 left-1/2 z-10 flex h-10 w-10 -translate-x-1/2 items-center justify-center rounded-full bg-white/10 text-white ring-1 ring-white/30 transition-colors hover:bg-white/20">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
            </a>
        </section>

        {{-- ============ STATISTIK SINGKAT (strip ala Brainwave) ============ --}}
        <section id="statistik" class="border-b border-bank-light bg-bank-bg">
            <div class="mx-auto grid max-w-5xl grid-cols-2 gap-4 px-5 py-10 text-center sm:gap-5 md:grid-cols-4 md:py-12">
                <div class="reveal soft-card rounded-2xl p-4">
                    <p class="text-2xl font-bold text-bank-navy sm:text-3xl">1971</p>
                    <p class="mt-2 text-[11px] leading-relaxed text-bank-gray sm:text-xs">Tahun pelabuhan Dumai mulai beroperasi</p>
                </div>
                <div class="reveal soft-card rounded-2xl p-4" style="transition-delay: 80ms;">
                    <p class="text-2xl font-bold text-bank-navy sm:text-3xl">3</p>
                    <p class="mt-2 text-[11px] leading-relaxed text-bank-gray sm:text-xs">Terminal utama: peti kemas, curah cair &amp; penumpang</p>
                </div>
                <div class="reveal soft-card rounded-2xl p-4" style="transition-delay: 160ms;">
                    <p class="text-2xl font-bold text-bank-blue sm:text-3xl">24/7</p>
                    <p class="mt-2 text-[11px] leading-relaxed text-bank-gray sm:text-xs">Operasional layanan pelabuhan nonstop</p>
                </div>
                <div class="reveal soft-card rounded-2xl p-4" style="transition-delay: 240ms;">
                    <p class="text-xl font-bold text-bank-navy sm:text-2xl">Dumai ke Malaka</p>
                    <p class="mt-2 text-[11px] leading-relaxed text-bank-gray sm:text-xs">Rute kapal penumpang internasional</p>
                </div>
            </div>
        </section>
{{-- ============ LAYANAN & FASILITAS (ala "Popular locations") ============ --}}
        <section id="layanan" class="scroll-mt-16 bg-bank-bg py-16 sm:py-20">
            <div class="mx-auto max-w-6xl px-5 text-center">
                <p class="section-kicker">Layanan</p>
                <h2 class="section-title mt-3 text-2xl font-bold text-bank-navy sm:text-3xl">Layanan &amp; Fasilitas Pelabuhan</h2>
                <p class="section-copy mx-auto mt-3 max-w-xl text-sm">
                    Pelabuhan Dumai melayani kegiatan kepelabuhanan, logistik, dan industri. Pelabuhan ini mendukung ekspor CPO serta konektivitas antarnegara.
                </p>

                <div class="mt-10 grid gap-6 sm:grid-cols-3">
                    {{-- Ganti gambar: simpan foto Anda sebagai public/images/landing/service-1.webp --}}
                    <div class="reveal soft-card overflow-hidden rounded-2xl">
                        <div class="service-media">
                            <img src="{{ asset('images/landing/service-1.webp') }}" alt="Terminal Peti Kemas" loading="lazy" decoding="async" class="h-56 w-full bg-bank-light object-cover sm:h-72" onerror="this.remove()">
                            <span class="service-icon" aria-hidden="true">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m4 7 8-4 8 4m-16 0 8 4 8-4M4 7v10l8 4 8-4V7m-8 4v10" /></svg>
                            </span>
                        </div>
                        <div class="p-5 text-left">
                            <h3 class="font-semibold text-bank-navy">Peti Kemas &amp; Logistik</h3>
                            <p class="mt-1 text-xs text-bank-gray">Terminal kontainer untuk ekspor-impor wilayah Riau dan sekitarnya.</p>
                        </div>
                    </div>
                    {{-- Ganti gambar: simpan foto Anda sebagai public/images/landing/service-2.webp --}}
                    <div class="reveal soft-card overflow-hidden rounded-2xl" style="transition-delay: 120ms;">
                        <div class="service-media">
                            <img src="{{ asset('images/landing/service-2.webp') }}" alt="Curah Cair dan CPO" loading="lazy" decoding="async" class="h-56 w-full bg-bank-light object-cover sm:h-72" onerror="this.remove()">
                            <span class="service-icon" aria-hidden="true">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3.5c3.2 3.7 5 6.5 5 9.2a5 5 0 0 1-10 0c0-2.7 1.8-5.5 5-9.2Z" /></svg>
                            </span>
                        </div>
                        <div class="p-5 text-left">
                            <h3 class="font-semibold text-bank-navy">Curah Cair (CPO) &amp; Tangki</h3>
                            <p class="mt-1 text-xs text-bank-gray">Terminal curah cair dan fasilitas penyangga minyak sawit untuk ekspor.</p>
                        </div>
                    </div>
                    {{-- Ganti gambar: simpan foto Anda sebagai public/images/landing/service-3.webp --}}
                    <div class="reveal soft-card overflow-hidden rounded-2xl" style="transition-delay: 240ms;">
                        <div class="service-media">
                            <img src="{{ asset('images/landing/service-3.webp') }}" alt="Terminal Penumpang Pelabuhan Dumai" loading="lazy" decoding="async" class="h-56 w-full bg-bank-light object-cover sm:h-72" onerror="this.remove()">
                            <span class="service-icon" aria-hidden="true">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5h18M5 16.5l1.5-5h8l3 5M8 11.5l2-3h4l2.5 3M6 19.5h.01M18 19.5h.01" /></svg>
                            </span>
                        </div>
                        <div class="p-5 text-left">
                            <h3 class="font-semibold text-bank-navy">Terminal Penumpang</h3>
                            <p class="mt-1 text-xs text-bank-gray">Fasilitas Pelabuhan Dumai yang melayani keberangkatan dan kedatangan penumpang kapal.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

{{-- ============ TENTANG PELABUHAN (ala "Work around talented people") ============ --}}
        <section id="tentang" class="scroll-mt-16 bg-white py-16 sm:py-20">
            <div class="mx-auto max-w-6xl px-5">
                <div class="grid items-center gap-10 lg:grid-cols-2">
                    <div>
                        <p class="section-kicker">Tentang</p>
                        <h2 class="section-title mt-3 max-w-md text-2xl font-bold text-bank-navy sm:text-3xl">Gerbang logistik dan industri di kota Dumai.</h2>
                        <p class="section-copy mt-4 max-w-md text-sm">
                            Pelabuhan Dumai berdiri sejak 1971 dan kini menjadi salah satu pintu keluar utama ekspor CPO serta
                            komoditas Indonesia, sekaligus melayani lintas batas Dumai ke Malaka. Buku tamu digital ini menjaga
                            setiap kunjungan Anda tercatat aman dan terkendali sesuai standar keamanan pelabuhan internasional.
                        </p>
                    </div>
                    {{-- Ganti gambar: simpan foto Anda sebagai public/images/landing/about-1.webp --}}
                    <div class="kiosk-about-photo w-full overflow-hidden rounded-2xl bg-bank-light shadow-sm lg:ml-auto lg:max-w-md">
                        <img src="{{ asset('images/landing/about-1.webp') }}" alt="Suasana Pelabuhan Dumai" loading="lazy" decoding="async" class="block h-64 w-full object-cover sm:h-80" onerror="this.parentElement.remove()">
                    </div>
                </div>

                <div class="mt-8 grid items-center gap-10 lg:grid-cols-2">
                    {{-- Ganti gambar: simpan foto Anda sebagai public/images/landing/about-2.webp --}}
                    <div class="kiosk-about-photo w-full overflow-hidden rounded-2xl bg-bank-light shadow-sm lg:order-2 lg:max-w-md">
                        <img src="{{ asset('images/landing/about-2.webp') }}" alt="Aktivitas terminal Pelabuhan Dumai" loading="lazy" decoding="async" class="block h-56 w-full object-cover sm:h-72" onerror="this.parentElement.remove()">
                    </div>
                    <div class="lg:order-1 lg:pl-6">
                        <p class="max-w-md text-sm leading-relaxed text-bank-gray">
                            Dengan sistem kunjungan digital, tamu tidak lagi mengisi buku tamu manual. Cukup beberapa langkah
                            di kiosk ini, identitas dan foto Anda langsung terverifikasi oleh resepsionis dan badge QR kunjungan
                            terbit seketika.
                        </p>
                    </div>
                </div>

                {{-- Fitur dengan glass icon --}}
                <div class="mt-12 grid gap-6 sm:grid-cols-3">
                    <div class="reveal soft-card flex items-start gap-4 rounded-2xl p-5">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-100 text-orange-600">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 8.5A2.5 2.5 0 0 1 6.5 6h11A2.5 2.5 0 0 1 20 8.5v7A2.5 2.5 0 0 1 17.5 18h-11A2.5 2.5 0 0 1 4 15.5v-7Z"/><path d="M7 9.5h10M9 15h6" stroke-linecap="round"/></svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-bank-navy">Check-in Digital</h3>
                            <p class="mt-1 text-xs leading-relaxed text-bank-gray">Isi formulir kedatangan dan ambil foto wajah langsung di kiosk tanpa menggunakan kertas.</p>
                        </div>
                    </div>
                    <div class="reveal soft-card flex items-start gap-4 rounded-2xl p-5" style="transition-delay: 120ms;">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-violet-100 text-violet-600">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M7 7h10v10H7z"/><path d="M9.5 9.5h5v5h-5z"/><path d="M4 12h3M17 12h3M12 4v3M12 17v3" stroke-linecap="round"/></svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-bank-navy">Verifikasi QR</h3>
                            <p class="mt-1 text-xs leading-relaxed text-bank-gray">Setiap kunjungan menghasilkan badge QR yang diverifikasi resepsionis.</p>
                        </div>
                    </div>
                    <div class="reveal soft-card flex items-start gap-4 rounded-2xl p-5" style="transition-delay: 240ms;">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3.5 18 6v5.5c0 4.1-2.7 7.7-6 9.5-3.3-1.8-6-5.4-6-9.5V6l6-2.5Z"/><path d="m9.5 12 1.5 1.5 3.5-4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-bank-navy">Keamanan Standar ISPS</h3>
                            <p class="mt-1 text-xs leading-relaxed text-bank-gray">Pencatatan tamu sesuai kode keamanan pelabuhan internasional (ISPS Code).</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

{{-- ============ FAQ (section navy ala Brainwave) ============ --}}
        <section id="faq" class="kiosk-faq scroll-mt-16 bg-bank-navy py-16 sm:py-20">
            <div class="mx-auto grid max-w-6xl items-start gap-12 px-5 lg:grid-cols-2">
                <div>
                    <p class="section-kicker text-white/85">FAQ</p>
                    <h2 class="section-title mt-3 text-2xl font-bold leading-tight text-white sm:text-3xl">Kami selalu siap<br>mendampingi kunjungan Anda.</h2>
                    <p class="mt-4 max-w-sm text-sm leading-relaxed text-white/60">
                        Petugas resepsionis dan keamanan pelabuhan standby setiap hari untuk memastikan kunjungan Anda lancar dan aman.
                    </p>
                    <ul class="mt-8 space-y-6">
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-bank-green">
                                <svg class="h-3.5 w-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            </span>
                            <div>
                                <h3 class="text-sm font-semibold text-white">Resepsionis 24/7</h3>
                                <p class="mt-1 max-w-xs text-xs leading-relaxed text-white/60">Kunjungan dapat didaftarkan kapan saja karena pelabuhan beroperasi sepanjang waktu.</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-bank-green">
                                <svg class="h-3.5 w-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            </span>
                            <div>
                                <h3 class="text-sm font-semibold text-white">Check-in di Bawah 2 Menit</h3>
                                <p class="mt-1 max-w-xs text-xs leading-relaxed text-white/60">Cukup isi data, ambil foto, dan badge QR Anda terbit seketika.</p>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="rounded-[24px] bg-white p-3 shadow-[0_18px_45px_rgba(9,26,58,0.14)] ring-1 ring-bank-light/70">
                    <div x-data="{ open: { 0: true, 1: false, 2: false, 3: false }, toggle(index) { this.open[index] = !this.open[index] } }" class="divide-y divide-bank-light">
                        <div class="rounded-xl px-4 py-1" :class="open[0] ? 'bg-bank-bg' : ''">
                            <button type="button" @click="toggle(0)" class="flex w-full items-center justify-between py-3.5 text-left text-sm font-semibold text-bank-navy">
                                Dokumen apa yang perlu saya bawa saat berkunjung?
                                <svg class="h-4 w-4 shrink-0 text-bank-gray transition-transform duration-200" :class="open[0] ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open[0]" x-transition:enter="transition-all ease-out duration-500" x-transition:enter-start="max-h-0 opacity-0 -translate-y-1" x-transition:enter-end="max-h-40 opacity-100 translate-y-0" x-transition:leave="transition-all ease-in duration-[250ms]" x-transition:leave-start="max-h-40 opacity-100 translate-y-0" x-transition:leave-end="max-h-0 opacity-0 -translate-y-1" x-cloak class="overflow-hidden pb-4 text-xs leading-relaxed text-bank-gray">
                                Bawa identitas diri resmi (KTP/ SIM/ Paspor). Sebutkan pegawai yang dituju pada formulir agar resepsionis dapat memverifikasi kunjungan Anda dengan cepat.
                            </div>
                        </div>
                        <div class="rounded-xl px-4 py-1" :class="open[1] ? 'bg-bank-bg' : ''">
                            <button type="button" @click="toggle(1)" class="flex w-full items-center justify-between py-3.5 text-left text-sm font-semibold text-bank-navy">
                                Bagaimana cara mendapatkan badge QR kunjungan?
                                <svg class="h-4 w-4 shrink-0 text-bank-gray transition-transform duration-200" :class="open[1] ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open[1]" x-transition:enter="transition-all ease-out duration-500" x-transition:enter-start="max-h-0 opacity-0 -translate-y-1" x-transition:enter-end="max-h-40 opacity-100 translate-y-0" x-transition:leave="transition-all ease-in duration-[250ms]" x-transition:leave-start="max-h-40 opacity-100 translate-y-0" x-transition:leave-end="max-h-0 opacity-0 -translate-y-1" x-cloak class="overflow-hidden pb-4 text-xs leading-relaxed text-bank-gray">
                                Setelah formulir terkirim dan foto Anda terekam, sistem langsung menerbitkan badge QR. Tunjukkan badge tersebut kepada resepsionis untuk diverifikasi sebelum masuk area kantor.
                            </div>
                        </div>
                        <div class="rounded-xl px-4 py-1" :class="open[2] ? 'bg-bank-bg' : ''">
                            <button type="button" @click="toggle(2)" class="flex w-full items-center justify-between py-3.5 text-left text-sm font-semibold text-bank-navy">
                                Apakah saya bisa berkunjung tanpa janji temu?
                                <svg class="h-4 w-4 shrink-0 text-bank-gray transition-transform duration-200" :class="open[2] ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open[2]" x-transition:enter="transition-all ease-out duration-500" x-transition:enter-start="max-h-0 opacity-0 -translate-y-1" x-transition:enter-end="max-h-40 opacity-100 translate-y-0" x-transition:leave="transition-all ease-in duration-[250ms]" x-transition:leave-start="max-h-40 opacity-100 translate-y-0" x-transition:leave-end="max-h-0 opacity-0 -translate-y-1" x-cloak class="overflow-hidden pb-4 text-xs leading-relaxed text-bank-gray">
                                Bisa. Namun kami menyarankan menghubungi pegawai yang dituju terlebih dahulu agar kunjungan Anda lebih cepat diproses oleh resepsionis.
                            </div>
                        </div>
                        <div class="rounded-xl px-4 py-1" :class="open[3] ? 'bg-bank-bg' : ''">
                            <button type="button" @click="toggle(3)" class="flex w-full items-center justify-between py-3.5 text-left text-sm font-semibold text-bank-navy">
                                Apa saja yang dilarang dibawa ke area pelabuhan?
                                <svg class="h-4 w-4 shrink-0 text-bank-gray transition-transform duration-200" :class="open[3] ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open[3]" x-transition:enter="transition-all ease-out duration-500" x-transition:enter-start="max-h-0 opacity-0 -translate-y-1" x-transition:enter-end="max-h-40 opacity-100 translate-y-0" x-transition:leave="transition-all ease-in duration-[250ms]" x-transition:leave-start="max-h-40 opacity-100 translate-y-0" x-transition:leave-end="max-h-0 opacity-0 -translate-y-1" x-cloak class="overflow-hidden pb-4 text-xs leading-relaxed text-bank-gray">
                                Sesuai ketentuan keamanan ISPS, senjata, bahan mudah terbakar, dan barang berbahaya lainnya dilarang dibawa ke area terminal. Petugas keamanan berhak melakukan pemeriksaan.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

{{-- ============ CTA + FORM (form muncul setelah tombol diklik) ============ --}}
        <div>
        <section class="bg-bank-bg px-4 py-10 text-center sm:px-6 sm:py-16">
            <div class="mx-auto w-full max-w-xl rounded-[28px] border border-bank-light bg-white/90 px-6 py-10 shadow-[0_18px_45px_rgba(15,23,42,0.05)] sm:px-10 sm:py-12">
                <span class="inline-flex items-center gap-2 rounded-full bg-bank-blue/5 px-4 py-1.5 text-[10px] font-semibold uppercase tracking-[0.18em] text-bank-blue">Ready to visit</span>
                <h2 class="mt-5 text-2xl font-bold tracking-tight text-bank-navy sm:text-3xl">Siap melakukan kunjungan?</h2>
                <p class="mx-auto mt-4 max-w-md text-sm leading-relaxed text-bank-gray sm:text-[15px]">
                    Lengkapi formulir kedatangan dengan cepat melalui beberapa langkah di layar kiosk ini.
                </p>
                <div class="mt-8 pb-2">
                    <button type="button" @click="openForm()" class="hero-cta inline-block rounded-xl bg-bank-blue px-8 py-3.5 text-sm font-semibold text-white shadow-[0_14px_30px_rgba(29,78,216,0.28)] transition-all hover:-translate-y-0.5 hover:bg-indigo-700 sm:px-10">Isi Formulir Kedatangan</button>
                </div>
            </div>
        </section>

        {{-- ============ FORM KIOSK ============ --}}
        <div id="formulir" x-show="formOpen" x-cloak class="mx-auto max-w-3xl scroll-mt-8 px-4 pb-16 pt-4">
            <form id="kiosk-form" class="arrival-form overflow-hidden rounded-3xl bg-white">
                @csrf
                <div class="space-y-5 px-5 py-5 sm:p-8">
                    <div id="kiosk-connection-status" class="{{ $databaseAvailable ? 'hidden' : '' }} rounded-xl border border-amber-300 bg-amber-50 p-4 text-sm text-amber-950" role="status" aria-live="polite">
                        {{ $databaseAvailable ? '' : 'Database belum tersedia. Formulir mungkin belum dapat dikirim; hubungi petugas untuk memastikan status sebelum mencoba lagi.' }}
                    </div>
                    <div class="flex items-center justify-between gap-3 border-b border-bank-light pb-4">
                        <h2 class="text-lg font-semibold text-bank-navy">Formulir Kedatangan</h2>
                        <span class="rounded-full bg-bank-blue/5 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.18em] text-bank-blue">Kiosk</span>
                    </div>

                    <div>
                        <label for="visitor-name" class="block text-sm font-medium text-bank-navy mb-1">Nama Lengkap</label>
                        <input id="visitor-name" type="text" name="visitor_name" required autocomplete="name" class="form-input w-full rounded-xl border border-bank-light px-3 py-2.5 text-sm text-bank-navy placeholder-bank-gray focus:border-bank-blue focus:ring-0 focus:outline-none" placeholder="Nama Anda">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="visitor-phone" class="block text-sm font-medium text-bank-navy mb-1">No. Telepon</label>
                            <input id="visitor-phone" type="tel" name="visitor_phone" required autocomplete="tel" inputmode="tel" class="form-input w-full rounded-xl border border-bank-light px-3 py-2.5 text-sm text-bank-navy placeholder-bank-gray focus:border-bank-blue focus:ring-0 focus:outline-none" placeholder="08xxxxxxxxxx">
                        </div>
                        <div>
                            <label for="visitor-institution" class="block text-sm font-medium text-bank-navy mb-1">Instansi / Perusahaan</label>
                            <input id="visitor-institution" type="text" name="visitor_institution" required autocomplete="organization" class="form-input w-full rounded-xl border border-bank-light px-3 py-2.5 text-sm text-bank-navy placeholder-bank-gray focus:border-bank-blue focus:ring-0 focus:outline-none" placeholder="Nama instansi">
                        </div>
                    </div>

                    <div>
                        <label for="employee-id" class="block text-sm font-medium text-bank-navy mb-1">Pegawai yang Dituju</label>
                        <select id="employee-id" name="employee_id" data-employee-select disabled class="form-input w-full rounded-xl border border-bank-light px-3 py-2.5 text-sm text-bank-navy bg-white focus:border-bank-blue focus:ring-0 focus:outline-none">
                            <option value="">Memuat daftar pegawai…</option>
                        </select>
                    </div>
<div>
                        <p id="visit-type-label" class="block text-sm font-medium text-bank-navy mb-2">Jenis Kunjungan</p>
                        <div role="group" aria-labelledby="visit-type-label" class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                            <label class="visit-choice flex items-center gap-2 rounded-xl border px-3 py-2.5 text-sm text-bank-navy cursor-pointer">
                                <input type="radio" name="visit_type" value="meet" checked class="accent-[#1814F3]" onchange="document.getElementById('delivery-options').classList.add('hidden')">
                                Menemui Pegawai
                            </label>
                            <label class="visit-choice flex items-center gap-2 rounded-xl border px-3 py-2.5 text-sm text-bank-navy cursor-pointer">
                                <input type="radio" name="visit_type" value="deliver" class="accent-[#1814F3]" onchange="document.getElementById('delivery-options').classList.remove('hidden')">
                                Mengantar Surat / Dokumen
                            </label>
                            <label class="visit-choice flex items-center gap-2 rounded-xl border px-3 py-2.5 text-sm text-bank-navy cursor-pointer">
                                <input type="radio" name="visit_type" value="meeting_invitation" class="accent-[#1814F3]" onchange="document.getElementById('delivery-options').classList.add('hidden')">
                                Undangan Rapat / Kegiatan
                            </label>
                        </div>
                        <div id="delivery-options" class="hidden mt-2 rounded-xl border border-amber-200 bg-amber-50 p-3">
                            <p id="delivery-pref-label" class="block text-sm font-medium text-amber-800 mb-2">Surat akan diserahkan bagaimana?</p>
                            <div role="group" aria-labelledby="delivery-pref-label">
                            <label class="flex items-center gap-2 text-sm text-amber-900 mb-1 cursor-pointer">
                                <input type="radio" name="delivery_pref" value="hand_in" class="accent-[#1814F3]">
                                Diantar langsung ke pegawai yang dituju
                            </label>
                            <label class="flex items-center gap-2 text-sm text-amber-900 cursor-pointer">
                                <input type="radio" name="delivery_pref" value="leave" checked class="accent-[#1814F3]">
                                Dititipkan ke resepsionis yang bertanggung jawab
                            </label>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="visit-purpose" class="block text-sm font-medium text-bank-navy mb-1">Keperluan Kunjungan</label>
                        <textarea id="visit-purpose" name="purpose" rows="3" required class="form-input w-full rounded-xl border border-bank-light px-3 py-2.5 text-sm text-bank-navy placeholder-bank-gray focus:border-bank-blue focus:ring-0 focus:outline-none" placeholder="Tuliskan keperluan kunjungan Anda"></textarea>
                    </div>

                    <div>
                        <p id="photo-label" class="block text-sm font-medium text-bank-navy mb-2">Foto Wajah (Wajib)</p>
                        <div id="camera-box" role="group" aria-labelledby="photo-label" class="camera-shell relative overflow-hidden rounded-2xl border bg-bank-bg">
                            <video id="video" aria-label="Pratinjau kamera untuk mengambil foto wajah" autoplay playsinline class="w-full aspect-video object-cover"></video>
                            <canvas id="canvas" class="hidden"></canvas>
                            <div id="camera-off" class="absolute inset-0 flex items-center justify-center text-sm text-bank-gray">Menginisialisasi kamera...</div>
                            <div id="capture-overlay" class="hidden absolute inset-0 bg-black/60 flex items-center justify-center">
                                <img id="captured" class="max-h-full" alt="Pratinjau foto wajah yang diambil">
                            </div>
                        </div>
                        <div class="mt-3 flex flex-col gap-2 sm:flex-row">
                            <button type="button" id="snap-btn" class="primary-action rounded-xl bg-bank-blue px-4 py-2.5 text-sm font-medium text-white shadow-lg shadow-bank-blue/25 hover:bg-indigo-700 disabled:opacity-50 transition-colors">Ambil Foto</button>
                            <button type="button" id="switch-camera-btn" class="secondary-action rounded-xl bg-white px-4 py-2.5 text-sm font-medium text-bank-navy ring-1 ring-bank-light hover:bg-bank-bg transition-colors">Switch Kamera</button>
                            <button type="button" id="retake-btn" class="ghost-action hidden rounded-xl bg-bank-light px-4 py-2.5 text-sm font-medium text-bank-navy hover:bg-bank-light/70 transition-colors">Ulangi</button>
                        </div>
                        <input type="hidden" id="photo" name="photo">
                    </div>

                    <label class="flex cursor-pointer items-start gap-2.5 text-xs leading-relaxed text-bank-gray">
                        <input type="checkbox" name="consent" value="1" required class="mt-0.5 h-4 w-4 shrink-0 rounded border-bank-light text-bank-blue focus:ring-bank-blue/30">
                        <span>Saya setuju data (nama, kontak, foto, keperluan) digunakan untuk pencatatan buku tamu Pelindo dan disimpan sesuai <a href="/privasi" target="_blank" class="font-medium text-bank-blue hover:underline">Kebijakan Privasi</a>. <span class="font-semibold text-red-500">*</span></span>
                    </label>

                    <button type="submit" id="submit-btn" class="primary-action w-full rounded-xl bg-bank-blue py-3 text-white font-semibold shadow-[0_14px_30px_rgba(29,78,216,0.28)] hover:bg-indigo-700 disabled:opacity-50 transition-colors">
                        <span id="submit-label">Kirim Kunjungan</span>
                    </button>
                    <p id="submit-status" class="hidden text-center text-sm text-bank-gray" role="status" aria-live="polite"></p>
                    <p id="form-error" class="hidden text-sm text-bank-red"></p>
                </div>
            </form>
<!-- Success modal -->
            <div id="success-modal" class="hidden fixed inset-0 bg-bank-navy/50 backdrop-blur-sm flex items-center justify-center p-4 z-50">
                <div class="success-modal-card bg-white text-bank-navy rounded-3xl max-w-md w-full p-6 text-center shadow-xl">
                    <div id="submission-success-icon" class="success-check mx-auto h-14 w-14 rounded-full bg-bank-bg flex items-center justify-center mb-3">
                        <svg class="h-8 w-8 text-bank-green" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                    </div>
                    <h2 id="submission-result-title" class="text-xl font-semibold text-bank-navy">Kunjungan Terkirim</h2>
                    <p id="success-msg" class="mt-2 text-sm text-bank-gray"></p>
                    <a id="badge-link" href="#" target="_blank" class="badge-link-entrance mt-5 inline-block rounded-xl bg-bank-blue px-5 py-2.5 text-sm font-medium text-white shadow-lg shadow-bank-blue/25 hover:bg-indigo-700 transition-colors">Lihat QR Badge</a>
                    <button type="button" onClick="location.reload()" class="mt-3 block w-full rounded-xl bg-bank-light px-5 py-2.5 text-sm font-medium text-bank-navy hover:bg-bank-light/70 transition-colors">Selesai</button>
                </div>
            </div>
        </div>
        </div><!-- /wrapper CTA + form -->

        {{-- ============ FOOTER ============ --}}
        <div id="toast-container" class="toast-container"></div>

        @if(!empty($waNumber) && strlen($waNumber) >= 10)
        <div class="fixed bottom-5 right-5 flex items-center">
            <span class="wa-tip">Chat Admin Resepsionis</span>
            <a href="https://wa.me/{{ $waNumber }}?text={{ rawurlencode($waMessage) }}" target="_blank" rel="noopener" class="wa-float" aria-label="Hubungi kami via WhatsApp">
                <span class="wa-ping" aria-hidden="true"></span>
                <svg viewBox="0 0 32 32" fill="currentColor" aria-hidden="true">
                    <path d="M16.05 3.5C9.05 3.5 3.35 9.2 3.35 16.2c0 2.24.58 4.41 1.7 6.33L3.4 28.4l6.08-1.6c1.83 1 3.93 1.53 6.1 1.53 7 0 12.7-5.7 12.7-12.7S23.05 3.5 16.05 3.5zm8.25 13.36c.1.28.1.58.12.68-.26 1.1-1.4 2.06-2.3 2.64-.66.43-1.5.35-2.2.15-.95-.28-2.14-.68-4.1-2.2-2.06-1.53-3.28-3.02-3.7-3.76-.13-.22-.76-1.13-.78-2.18-.02-1.53 1.3-1.86 1.7-1.94.2-.04.52-.06.88-.03.24.02.47.2.67.55.3.52.98 1.7 1.08 1.84.1.13.16.3.02.49-.14.18-.26.32-.42.5-.14.14-.3.32-.13.62.16.3.72 1.18 1.54 1.9 1.05.94 1.94 1.23 2.22 1.36.27.13.43.1.58-.06.15-.16.67-.78.85-1.04.18-.26.36-.22.6-.13.24.1 1.55.72 1.8.85l.05.03c.22.1.37.15.47.23.01.06.01.4-.22.8z"/>
                </svg>
            </a>
        </div>
        @endif

        <footer class="border-t border-white/10 bg-[#071631] text-slate-300">
            <div class="mx-auto grid max-w-6xl gap-8 px-5 py-10 sm:grid-cols-2 sm:px-8 lg:grid-cols-[1.5fr_1fr_1fr] lg:gap-12 lg:py-12">
                <div class="sm:col-span-2 lg:col-span-1">
                    <div class="flex items-center gap-2.5">
                        <span class="logo-tile flex h-10 w-10 items-center justify-center overflow-hidden rounded-xl bg-white p-1 ring-1 ring-white/25">
                            <img src="{{ asset('images/logo_pelindo_aja.png') }}" alt="Logo Pelindo" class="h-full w-full object-contain">
                        </span>
                        <span class="leading-tight text-white">
                            <span class="block text-sm font-bold tracking-widest">PELINDO</span>
                            <span class="block text-[10px] text-white/70">Regional 1 Dumai</span>
                        </span>
                    </div>
                    <p class="mt-4 max-w-sm text-sm leading-6">
                        Daftarkan kunjungan Anda ke Pelabuhan Dumai sebelum menemui petugas resepsionis.
                    </p>
                    <div class="mt-5 flex flex-wrap gap-2">
                        <button type="button" @click="openForm()" class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-bank-blue px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-indigo-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white">
                            Isi Formulir Kunjungan
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                        </button>
                        <a href="{{ route('gate.form') }}" class="inline-flex min-h-11 items-center rounded-xl border border-white/25 bg-white/10 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-white/20 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white">Form Gate</a>
                    </div>
                </div>
                <nav aria-label="Navigasi footer">
                    <h2 class="text-sm font-semibold text-white">Jelajahi</h2>
                    <ul class="mt-3 space-y-1 text-sm">
                        <li><a href="#layanan" class="inline-flex min-h-10 items-center rounded px-1 -ml-1 hover:text-white hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-white">Layanan dan fasilitas</a></li>
                        <li><a href="#tentang" class="inline-flex min-h-10 items-center rounded px-1 -ml-1 hover:text-white hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-white">Tentang pelabuhan</a></li>
                        <li><a href="#faq" class="inline-flex min-h-10 items-center rounded px-1 -ml-1 hover:text-white hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-white">Pertanyaan umum</a></li>
                    </ul>
                </nav>
                <div>
                    <h2 class="text-sm font-semibold text-white">Informasi kunjungan</h2>
                    <p class="mt-3 text-sm leading-6">Pelabuhan Dumai, Kota Dumai, Riau</p>
                    <ul class="mt-2 space-y-1 text-sm">
                        @if(!empty($waNumber) && strlen($waNumber) >= 10)
                            <li><a href="https://wa.me/{{ $waNumber }}?text={{ rawurlencode($waMessage) }}" target="_blank" rel="noopener" class="inline-flex min-h-10 items-center rounded px-1 -ml-1 hover:text-white hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-white">Hubungi Resepsionis</a></li>
                        @endif
                        <li><a href="https://pelindo.id/port/pelabuhan-dumai" target="_blank" rel="noopener" class="inline-flex min-h-10 items-center rounded px-1 -ml-1 hover:text-white hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-white">Profil resmi Pelabuhan Dumai</a></li>
                        <li><a href="{{ route('privacy') }}" class="inline-flex min-h-10 items-center rounded px-1 -ml-1 hover:text-white hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-white">Kebijakan Privasi</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-white/10">
                <div class="mx-auto flex max-w-6xl flex-col items-start gap-2 px-5 pb-20 pt-4 text-xs leading-5 text-slate-300 sm:flex-row sm:items-center sm:justify-between sm:px-8 sm:py-4">
                    <p>© {{ date('Y') }} PT Pelabuhan Indonesia (Persero), Regional 1 Dumai.</p>
                    <a href="#awal" class="inline-flex min-h-11 items-center gap-2 rounded-lg border border-white/20 px-3 text-sm font-medium text-white transition-colors hover:bg-white/10 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                        Kembali ke atas
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19V5m-6 6 6-6 6 6"/></svg>
                    </a>
                </div>
            </div>
        </footer>

        <script>
        (function () {
            const revealItems = document.querySelectorAll('.reveal');
            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.12 });

                revealItems.forEach((item) => observer.observe(item));
            } else {
                revealItems.forEach((item) => item.classList.add('is-visible'));
            }

            const video = document.getElementById('video');
            const canvas = document.getElementById('canvas');
            const camOff = document.getElementById('camera-off');
            const snapBtn = document.getElementById('snap-btn');
            const switchCameraBtn = document.getElementById('switch-camera-btn');
            const retakeBtn = document.getElementById('retake-btn');
            const captured = document.getElementById('captured');
            const captureOverlay = document.getElementById('capture-overlay');
            const photoInput = document.getElementById('photo');
            const form = document.getElementById('kiosk-form');
            const submitBtn = document.getElementById('submit-btn');
            const submitLabel = document.getElementById('submit-label');
            const submitStatus = document.getElementById('submit-status');
            const formError = document.getElementById('form-error');
            const successModal = document.getElementById('success-modal');
            const successMsg = document.getElementById('success-msg');
            const badgeLink = document.getElementById('badge-link');
            const pageLoadingOverlay = document.getElementById('page-loading-overlay');
            const connectionStatus = document.getElementById('kiosk-connection-status');
            const employeeSelect = document.querySelector('[data-employee-select]');

            const updateConnectionStatus = () => {
                if (!connectionStatus) return;
                if (!navigator.onLine) {
                    connectionStatus.textContent = 'Koneksi internet terputus. Formulir belum terkirim; periksa koneksi sebelum mencoba lagi.';
                    connectionStatus.classList.remove('hidden');
                } else if (connectionStatus.dataset.databaseDown === 'true') {
                    connectionStatus.textContent = 'Database belum tersedia. Hubungi petugas untuk memastikan status formulir sebelum mencoba lagi.';
                    connectionStatus.classList.remove('hidden');
                } else {
                    connectionStatus.classList.add('hidden');
                }
            };
            if (connectionStatus && @json(! $databaseAvailable)) {
                connectionStatus.dataset.databaseDown = 'true';
            }
            window.addEventListener('online', updateConnectionStatus);
            window.addEventListener('offline', updateConnectionStatus);
            updateConnectionStatus();

            const loadEmployees = async () => {
                if (!employeeSelect) return;

                const controller = new AbortController();
                const timeoutId = window.setTimeout(() => controller.abort(), 5000);
                try {
                    const response = await fetch(@json(route('kiosk.employees')), {
                        headers: { 'Accept': 'application/json' },
                        cache: 'no-store',
                        signal: controller.signal,
                    });
                    if (!response.ok) throw new Error('Daftar pegawai gagal dimuat.');

                    const data = await response.json();
                    employeeSelect.replaceChildren(new Option('Pilih Pegawai', ''));
                    data.employees.forEach(employee => {
                        const option = new Option(
                            `${employee.name} (${employee.department || 'Pegawai'})`,
                            employee.id
                        );
                        employeeSelect.append(option);
                    });
                    if (data.employees.length === 0) {
                        employeeSelect.options[0].textContent = 'Belum ada pegawai aktif';
                    }
                    employeeSelect.disabled = false;
                    if (connectionStatus) delete connectionStatus.dataset.databaseDown;
                    updateConnectionStatus();
                } catch (error) {
                    employeeSelect.replaceChildren(new Option('Daftar pegawai belum tersedia', ''));
                    employeeSelect.disabled = false;
                    if (connectionStatus) connectionStatus.dataset.databaseDown = 'true';
                    updateConnectionStatus();
                } finally {
                    window.clearTimeout(timeoutId);
                }
            };
            window.addEventListener('kiosk:form-opened', loadEmployees);

            const hidePageLoading = function () {
                if (pageLoadingOverlay) {
                    pageLoadingOverlay.hidden = true;
                    pageLoadingOverlay.setAttribute('aria-hidden', 'true');
                }
            };

            if (document.readyState === 'complete') {
                requestAnimationFrame(hidePageLoading);
            } else {
                document.addEventListener('DOMContentLoaded', hidePageLoading, { once: true });
            }

            window.addEventListener('pageshow', hidePageLoading);
            window.addEventListener('beforeunload', function () {
                if (pageLoadingOverlay) {
                    pageLoadingOverlay.hidden = false;
                    pageLoadingOverlay.setAttribute('aria-hidden', 'false');
                }
            });

            let stream = null;
            let currentFacingMode = 'user';

            function setMirror(el) {
                if (currentFacingMode === 'user') el.classList.add('mirror-y');
                else el.classList.remove('mirror-y');
            }

            function stopCamera() {
                if (stream) {
                    stream.getTracks().forEach(function (track) { track.stop(); });
                    stream = null;
                }
            }

            async function startCamera() {
                if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                    camOff.textContent = 'Browser ini belum mendukung akses kamera. Buka halaman melalui HTTPS atau localhost, atau gunakan browser yang lebih baru.';
                    camOff.classList.remove('hidden');
                    camOff.classList.add('text-red-600', 'font-medium');
                    snapBtn.disabled = true;
                    switchCameraBtn.disabled = true;
                    return;
                }

                try {
                    stopCamera();
                    camOff.textContent = 'Menginisialisasi kamera...';
                    camOff.classList.remove('hidden');
                    stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: { ideal: currentFacingMode } } });
                    video.srcObject = stream;
                    setMirror(video);
                    camOff.classList.add('hidden');
                    snapBtn.disabled = false;
                    switchCameraBtn.disabled = false;
                } catch (e) {
                    camOff.textContent = 'Kamera belum dapat diakses. Periksa izin kamera di browser dan pastikan kamera tidak sedang digunakan aplikasi lain.';
                    camOff.classList.remove('hidden');
                    camOff.classList.add('text-red-600', 'font-medium');
                    snapBtn.disabled = true;
                }
            }
            window.addEventListener('kiosk:form-opened', startCamera);
            window.addEventListener('pagehide', stopCamera);

            switchCameraBtn.addEventListener('click', function () {
                currentFacingMode = currentFacingMode === 'user' ? 'environment' : 'user';
                photoInput.value = '';
                captured.src = '';
                captureOverlay.classList.add('hidden');
                retakeBtn.classList.add('hidden');
                snapBtn.classList.remove('hidden');
                startCamera();
            });

            snapBtn.addEventListener('click', function () {
                if (!video.videoWidth) return;
                // Resize in the browser before sending the base64 data URL.
                // The server also compresses photos, but that happens only after
                // this request has passed Vercel's firewall.
                const maxPhotoSide = 640;
                const resizeRatio = Math.min(1, maxPhotoSide / Math.max(video.videoWidth, video.videoHeight));
                canvas.width = Math.round(video.videoWidth * resizeRatio);
                canvas.height = Math.round(video.videoHeight * resizeRatio);
                var ctx = canvas.getContext('2d');
                // Jika MIRROR, balik gambar agar hasil foto sesuai mode pratinjau.
                if (currentFacingMode === 'user') { ctx.translate(canvas.width, 0); ctx.scale(-1, 1); }
                ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
                const dataUrl = canvas.toDataURL('image/jpeg', 0.7);
                photoInput.value = dataUrl;
                captured.src = dataUrl;
                captureOverlay.classList.remove('hidden');
                snapBtn.classList.add('hidden');
                retakeBtn.classList.remove('hidden');
                stopCamera();
            });

            retakeBtn.addEventListener('click', function () {
                photoInput.value = '';
                captured.src = '';
                captureOverlay.classList.add('hidden');
                retakeBtn.classList.add('hidden');
                snapBtn.classList.remove('hidden');
                startCamera();
            });

            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                formError.classList.add('hidden');
                if (!photoInput.value) {
                    formError.textContent = 'Silakan ambil foto wajah sebelum mengirim formulir.';
                    formError.classList.remove('hidden');
                    return;
                }
                if (!navigator.onLine) {
                    formError.textContent = 'Koneksi internet terputus. Formulir belum terkirim; periksa koneksi sebelum mencoba lagi.';
                    formError.classList.remove('hidden');
                    updateConnectionStatus();
                    return;
                }
                submitBtn.disabled = true;
                submitBtn.setAttribute('aria-busy', 'true');
                form.setAttribute('aria-busy', 'true');
                submitLabel.textContent = 'Mengirim...';
                submitStatus.textContent = 'Mohon tunggu, formulir sedang dikirim.';
                submitStatus.classList.remove('hidden');

                const formData = new FormData(form);
                try {
                    // Keep the form submission on the exact host serving this page.
                    // An absolute URL generated from APP_URL/proxy headers can point
                    // to another Vercel alias, which separates the CSRF session cookie.
                    const res = await fetch('/kiosk', {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json',
                        },
                        body: formData,
                    });
                    const contentType = res.headers.get('content-type') || '';
                    const vercelId = res.headers.get('x-vercel-id');
                    const mitigated = res.headers.get('x-vercel-mitigated');
                    if (!contentType.includes('application/json')) {
                        // Non-JSON errors may be generated by Vercel before Laravel runs.
                        if (res.status >= 500) {
                            connectionStatus?.classList.remove('hidden');
                            if (connectionStatus) {
                                connectionStatus.dataset.databaseDown = 'true';
                                connectionStatus.textContent = 'Server/database tidak tersedia atau status penyimpanan belum dapat dipastikan. Jangan kirim berulang; minta petugas memeriksa kunjungan terlebih dahulu.';
                            }
                        }
                        const reason = mitigated === 'deny'
                            ? 'Permintaan ditolak oleh proteksi Vercel sebelum mencapai aplikasi.'
                            : 'Server mengembalikan halaman error di luar aplikasi.';
                        const reference = vercelId ? ` ID Vercel: ${vercelId}.` : '';
                        throw new Error(`${reason} (HTTP ${res.status}).${reference} Sampaikan waktu kejadian dan ID tersebut kepada administrator.`);
                    }
                    const data = await res.json();
                    if (!res.ok) {
                        const validationMessages = data.errors ? Object.values(data.errors).flat() : [];
                        const message = validationMessages.length
                            ? validationMessages.join(' ')
                            : (data.message || `Permintaan gagal (HTTP ${res.status}).`);
                        if (res.status >= 500) {
                            connectionStatus?.classList.remove('hidden');
                            if (connectionStatus) {
                                connectionStatus.dataset.databaseDown = 'true';
                                connectionStatus.textContent = 'Server/database tidak tersedia atau status penyimpanan belum dapat dipastikan. Jangan kirim berulang; minta petugas memeriksa kunjungan terlebih dahulu.';
                            }
                            throw new Error(`${message} Jangan kirim ulang sebelum petugas memeriksa status.`);
                        }
                        throw new Error(message);
                    }

                    window.BukuTamuToast?.show({
                        title: data.blacklisted ? 'Perlu pemeriksaan petugas' : 'Kunjungan berhasil dikirim',
                        description: data.message,
                        variant: data.blacklisted ? 'warning' : 'success',
                        duration: 3200,
                    });

                    successMsg.textContent = data.message;
                    badgeLink.href = '{{ url("badge") }}' + '/' + data.visit.qr_code_token;
                    document.getElementById('submission-result-title').textContent = data.blacklisted ? 'Perlu pemeriksaan petugas' : 'Kunjungan Terkirim';
                    document.getElementById('submission-success-icon').classList.toggle('hidden', data.blacklisted);
                    successModal.classList.remove('hidden');
                    form.reset();
                    photoInput.value = '';
                    captureOverlay.classList.add('hidden');
                    retakeBtn.classList.add('hidden');
                    snapBtn.classList.remove('hidden');
                } catch (err) {
                    if (!navigator.onLine) {
                        updateConnectionStatus();
                    } else if (err instanceof TypeError && connectionStatus) {
                        connectionStatus.dataset.databaseDown = 'true';
                        connectionStatus.textContent = 'Server tidak merespons. Status pengiriman belum dapat dipastikan; minta petugas memeriksa sebelum mencoba lagi.';
                        connectionStatus.classList.remove('hidden');
                    }
                    formError.textContent = err.message;
                    formError.classList.remove('hidden');
                    submitStatus.textContent = '';
                    submitStatus.classList.add('hidden');
                    window.BukuTamuToast?.show({
                        title: 'Gagal mengirim',
                        description: err.message,
                        variant: 'error',
                        duration: 4200,
                    });
                } finally {
                    submitBtn.disabled = false;
                    submitBtn.removeAttribute('aria-busy');
                    form.removeAttribute('aria-busy');
                    submitLabel.textContent = 'Kirim Kunjungan';
                    submitStatus.textContent = '';
                    submitStatus.classList.add('hidden');
                }
            });
        })();
        </script>
    </body>
</html>
