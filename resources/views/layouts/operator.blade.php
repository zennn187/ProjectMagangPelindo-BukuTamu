<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) ?: 'id' }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="robots" content="noindex, nofollow">
        <meta name="description" content="@yield('meta_description', 'Panel operasional Buku Tamu Digital PT Pelabuhan Indonesia (Persero) Regional 1 Dumai.')">
        <title>@yield('title', config('app.name', 'BukuTamu'))</title>
        @include('partials.pwa-head')
        <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" media="print" onload="this.media='all'" />
        <noscript><link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" /></noscript>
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
        @stack('styles')
    </head>
    <body
        class="operator-shell font-sans antialiased text-bank-navy min-h-screen relative"
        x-data="{
            open: false,
            isDesktop: window.matchMedia('(min-width: 1280px)').matches,
            previousOverflow: null,
            drawerTouchStart: null,
            drawerSwipeDismissed: false,
            darkMode: document.documentElement.dataset.theme === 'dark',
            init() {
                window.addEventListener('resize', () => {
                    this.isDesktop = window.matchMedia('(min-width: 1280px)').matches;
                    if (this.isDesktop && this.open) this.setMobileMenu(false);
                });
            },
            setMobileMenu(isOpen) {
                if (this.open === isOpen) return;
                this.open = isOpen;
                if (isOpen) {
                    this.previousOverflow = {
                        body: document.body.style.overflow,
                        root: document.documentElement.style.overflow,
                    };
                    document.body.style.overflow = 'hidden';
                    document.documentElement.style.overflow = 'hidden';
                    this.$nextTick(() => this.$refs.firstMenuItem?.focus());
                    return;
                }
                if (this.previousOverflow !== null) {
                    document.body.style.overflow = this.previousOverflow.body;
                    document.documentElement.style.overflow = this.previousOverflow.root;
                    this.previousOverflow = null;
                }
                if (!this.isDesktop) this.$nextTick(() => this.$refs.mobileMenuButton?.focus());
            },
            startDrawerSwipe(event) {
                if (!this.open || this.isDesktop || event.touches.length !== 1) return;
                this.drawerTouchStart = {
                    x: event.touches[0].clientX,
                    y: event.touches[0].clientY,
                };
            },
            endDrawerSwipe(event) {
                if (!this.drawerTouchStart || event.changedTouches.length !== 1) return;
                const deltaX = event.changedTouches[0].clientX - this.drawerTouchStart.x;
                const deltaY = event.changedTouches[0].clientY - this.drawerTouchStart.y;
                this.drawerTouchStart = null;
                if (deltaX < -64 && Math.abs(deltaX) > Math.abs(deltaY)) {
                    this.drawerSwipeDismissed = true;
                    this.setMobileMenu(false);
                    window.setTimeout(() => this.drawerSwipeDismissed = false, 500);
                }
            },
            trapMenuFocus(event) {
                if (!this.open || event.key !== 'Tab') return;
                const focusable = Array.from(this.$refs.mobileDrawer.querySelectorAll('a[href], button:not([disabled])'))
                    .filter((element) => element.getClientRects().length > 0);
                if (focusable.length === 0) return;
                const first = focusable[0];
                const last = focusable[focusable.length - 1];
                if (event.shiftKey && document.activeElement === first) {
                    last.focus();
                    event.preventDefault();
                } else if (!event.shiftKey && document.activeElement === last) {
                    first.focus();
                    event.preventDefault();
                }
            },
            toggleTheme() {
                this.darkMode = !this.darkMode;
                const theme = this.darkMode ? 'dark' : 'light';
                document.documentElement.dataset.theme = theme;
                try {
                    localStorage.setItem('bukutamu-theme', theme);
                } catch (error) {
                    console.warn('Preferensi tema tidak dapat disimpan.', error);
                }
            }
        }"
        @keydown.escape.window="if (open) setMobileMenu(false)"
    >
        <div
            data-page-skeleton="dashboard"
            @if(!request()->routeIs('dashboard')) hidden aria-hidden="true" @endif
            class="fixed inset-0 z-[120] overflow-y-auto bg-bank-bg text-bank-navy"
            role="status"
            aria-label="Dashboard sedang dimuat"
        >
            @include('components.dashboard-skeleton')
        </div>
        <script>
            (() => {
                const skeleton = document.querySelector('[data-page-skeleton="dashboard"]');
                const hide = () => {
                    if (skeleton) {
                        skeleton.hidden = true;
                        skeleton.setAttribute('aria-hidden', 'true');
                    }
                };

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', hide, { once: true });
                } else {
                    requestAnimationFrame(hide);
                }
                window.addEventListener('pageshow', hide);
            })();
        </script>
        <div class="min-h-screen">
            <div class="pointer-events-none fixed inset-0 -z-10 bg-bank-bg"></div>

            <div class="operator-mobile-header xl:hidden sticky top-0 z-30 flex items-center gap-3 bg-white border-b border-bank-light text-bank-navy px-4 h-14">
                <button x-ref="mobileMenuButton" @click="setMobileMenu(true)" class="p-2 -ml-2 rounded-md hover:bg-bank-light" aria-label="Buka menu" aria-controls="operator-mobile-drawer" :aria-expanded="open.toString()">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                </button>
                <div class="flex min-w-0 items-center gap-2">
                    <img src="{{ asset('images/logo_pelindo_transparan_HD.png') }}" alt="Logo Pelindo" class="h-7 w-20 object-contain">
                    <span class="font-semibold text-sm">Buku Tamu</span>
                </div>
                <button type="button" @click="toggleTheme()" :aria-label="darkMode ? 'Aktifkan mode terang' : 'Aktifkan mode gelap'" :title="darkMode ? 'Mode terang' : 'Mode gelap'" class="ml-auto flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-bank-bg text-bank-navy ring-1 ring-bank-light transition-colors hover:bg-bank-light">
                    <svg x-show="!darkMode" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/></svg>
                    <svg x-show="darkMode" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M20.2 15.3A8.5 8.5 0 0 1 8.7 3.8 8.5 8.5 0 1 0 20.2 15.3Z"/></svg>
                </button>
            </div>

            <div x-show="open" @click="setMobileMenu(false)" x-transition.opacity.duration.300ms class="operator-mobile-backdrop fixed inset-0 z-30 xl:hidden transition-opacity duration-300 motion-reduce:!transition-none" x-cloak></div>

            <div id="operator-mobile-drawer" x-ref="mobileDrawer" :inert="!open && !isDesktop" :aria-hidden="(!open && !isDesktop).toString()" :role="isDesktop ? 'complementary' : 'dialog'" :aria-modal="!isDesktop && open ? 'true' : null" @keydown.tab="trapMenuFocus($event)" @click.capture="if (drawerSwipeDismissed) { $event.preventDefault(); $event.stopPropagation(); drawerSwipeDismissed = false; }" @touchstart.passive="startDrawerSwipe($event)" @touchend.passive="endDrawerSwipe($event)" aria-label="Menu navigasi" class="operator-sidebar fixed inset-y-0 left-0 z-40 flex w-[clamp(14rem,68vw,19rem)] touch-pan-y flex-col bg-white shadow-2xl transition-transform duration-300 ease-[cubic-bezier(.32,.72,0,1)] motion-reduce:transition-none xl:w-64 xl:shadow-none xl:duration-200 -translate-x-full xl:translate-x-0" :class="open ? 'translate-x-0' : '-translate-x-full xl:translate-x-0'">
                <div class="pointer-events-none absolute inset-y-0 right-1 z-10 flex w-1 items-center justify-center xl:hidden" aria-hidden="true">
                    <span class="h-12 w-1 rounded-full bg-bank-gray/35"></span>
                </div>
                <div class="relative flex min-h-[104px] shrink-0 items-center gap-3 border-b border-bank-light/70 px-5 py-5">
                    <div class="operator-brand-tile flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-white ring-1 ring-bank-light">
                        <img src="{{ asset('images/logo_pelindo_aja.png') }}" alt="Logo Pelindo" class="h-full w-full object-contain p-1">
                    </div>
                    <div class="min-w-0 pr-5">
                        <p class="text-[15px] font-bold leading-tight text-bank-navy">Buku Tamu</p>
                        <p class="mt-1 text-[11px] leading-4 tracking-wide text-bank-gray">Pelindo Regional 1 Dumai</p>
                    </div>
                    <button @click="setMobileMenu(false)" class="absolute right-3 top-3 z-20 inline-flex h-11 w-11 items-center justify-center rounded-md hover:bg-bank-light focus-visible:outline focus-visible:outline-2 focus-visible:outline-bank-blue xl:hidden" aria-label="Tutup menu">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <nav class="flex-1 overflow-y-auto py-4 space-y-1">
                    @php
                        $bankMenu = fn (string $label, bool $active) => 'relative flex items-center py-3 pr-3 text-sm font-medium transition-colors group ' . ($active ? 'text-bank-blue' : 'text-bank-gray hover:text-bank-navy');
                        $bankBar  = fn (bool $active) => 'absolute left-0 top-1 bottom-1 w-1 rounded-r-full ' . ($active ? 'bg-bank-blue' : 'bg-transparent group-hover:bg-bank-light');
                        $queueActive = request()->routeIs('visits.queue');
                        $dashboardActive = request()->routeIs('dashboard');
                    @endphp

                    <a x-ref="firstMenuItem" href="{{ route('dashboard') }}" class="{{ $bankMenu('Dashboard', $dashboardActive) }}"><span class="{{ $bankBar($dashboardActive) }}"></span><span class="pl-6">Dashboard</span></a>
                    @can('operate-kiosk')
                    <a href="{{ route('visits.queue') }}" class="{{ $bankMenu('Antrean Buku Tamu', $queueActive) }}"><span class="{{ $bankBar($queueActive) }}"></span><span class="pl-6">Antrean Buku Tamu</span></a>
                    @endcan
                    @can('operate-gate')
                    <a href="{{ route('gate.scanner') }}" class="{{ $bankMenu('Scan Gate', request()->routeIs('gate.scanner') || request()->routeIs('gate.scan')) }}"><span class="{{ $bankBar(request()->routeIs('gate.scanner') || request()->routeIs('gate.scan')) }}"></span><span class="pl-6">Scan Gate</span></a>
                    @endcan
                    @can('operate-gate')
                    <a href="{{ route('gate-reports.index') }}" class="{{ $bankMenu('Antrean Gate', request()->routeIs('gate-reports*')) }}"><span class="{{ $bankBar(request()->routeIs('gate-reports*')) }}"></span><span class="pl-6">Antrean Gate</span></a>
                    @endcan
                    @can('is-admin')
                        <a href="{{ route('admin.users.index') }}" class="{{ $bankMenu('Pengguna', request()->routeIs('admin.users*')) }}"><span class="{{ $bankBar(request()->routeIs('admin.users*')) }}"></span><span class="pl-6">Pengguna</span></a>
                    @endcan
                    <a href="{{ route('admin.status-history.index') }}" class="{{ $bankMenu('Riwayat Status', request()->routeIs('admin.status-history*')) }}"><span class="{{ $bankBar(request()->routeIs('admin.status-history*')) }}"></span><span class="pl-6">Riwayat Status</span></a>
                    @can('operate-kiosk')
                        <a href="{{ route('admin.reports.index') }}" class="{{ $bankMenu('Laporan Buku Tamu', request()->routeIs('admin.reports.index')) }}"><span class="{{ $bankBar(request()->routeIs('admin.reports.index')) }}"></span><span class="pl-6">Laporan Buku Tamu</span></a>
                    @endcan
                    @can('operate-gate')
                        <a href="{{ route('admin.reports.gate.index') }}" class="{{ $bankMenu('Laporan Gate', request()->routeIs('admin.reports.gate.*')) }}"><span class="{{ $bankBar(request()->routeIs('admin.reports.gate.*')) }}"></span><span class="pl-6">Laporan Gate</span></a>
                    @endcan
                    @can('is-admin')
                        <a href="{{ route('admin.data.index') }}" class="{{ $bankMenu('Pengelolaan Data', request()->routeIs('admin.data*')) }}"><span class="{{ $bankBar(request()->routeIs('admin.data*')) }}"></span><span class="pl-6">Pengelolaan Data</span></a>
                    @endcan
                    @can('operate-kiosk')
                        <a href="{{ route('admin.employees.index') }}" class="{{ $bankMenu('Pegawai', request()->routeIs('admin.employees*')) }}"><span class="{{ $bankBar(request()->routeIs('admin.employees*')) }}"></span><span class="pl-6">Pegawai</span></a>
                    @endcan
                    @can('is-admin')
                        <a href="{{ route('admin.departments.index') }}" class="{{ $bankMenu('Manajemen Divisi', request()->routeIs('admin.departments.*')) }}"><span class="{{ $bankBar(request()->routeIs('admin.departments.*')) }}"></span><span class="pl-6">Manajemen Divisi</span></a>
                    @endcan
                    <a href="{{ route('admin.blacklists.index') }}" class="{{ $bankMenu('Daftar Hitam', request()->routeIs('admin.blacklists*')) }}"><span class="{{ $bankBar(request()->routeIs('admin.blacklists*')) }}"></span><span class="pl-6">Daftar Hitam</span></a>

                    <a href="{{ route('profile.edit') }}" class="{{ $bankMenu('Setting', request()->routeIs('profile*')) }}"><span class="{{ $bankBar(request()->routeIs('profile*')) }}"></span><span class="pl-6">Setting</span></a>
                </nav>

                <div class="mt-auto shrink-0 border-t border-bank-light p-4">
                    <button type="button" @click="toggleTheme()" class="mb-4 flex w-full items-center gap-3 rounded-xl bg-bank-bg px-3 py-2.5 text-left text-sm font-medium text-bank-navy transition-colors hover:bg-bank-light">
                        <span class="operator-brand-tile flex h-8 w-8 items-center justify-center rounded-lg bg-white ring-1 ring-bank-light" :class="darkMode ? 'text-bank-blue' : 'text-bank-navy'">
                            <svg x-show="!darkMode" class="operator-theme-sun h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="#091a3a" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/></svg>
                            <svg x-show="darkMode" x-cloak class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M20.2 15.3A8.5 8.5 0 0 1 8.7 3.8 8.5 8.5 0 1 0 20.2 15.3Z"/></svg>
                        </span>
                        <span x-text="darkMode ? 'Mode terang' : 'Mode gelap'"></span>
                    </button>
                    <div class="flex items-center gap-3">
                        <div class="operator-brand-tile flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-full bg-white ring-1 ring-bank-light">
                            <img src="{{ asset('images/logo_pelindo_aja.png') }}" alt="" class="h-full w-full object-contain p-1">
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold truncate text-bank-navy">{{ auth()->user()->name }}</p>
                            <p class="text-[11px] text-bank-gray capitalize">{{ auth()->user()->role }}</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="mt-4">
                        @csrf
                        <button type="submit" class="flex min-h-11 w-full items-center justify-center gap-2 rounded-xl border border-bank-light px-4 py-2 text-sm font-semibold text-bank-gray hover:border-red-200 hover:bg-red-50 hover:text-bank-red focus:outline-none focus-visible:ring-2 focus-visible:ring-bank-blue" aria-label="Keluar dari akun petugas">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/></svg>
                            Keluar
                        </button>
                        <button type="submit" name="switch_account" value="1" class="mt-2 min-h-11 w-full rounded-xl bg-bank-light px-4 text-sm font-semibold text-bank-navy hover:bg-bank-light/80 focus-visible:ring-2 focus-visible:ring-bank-blue">
                            Ganti akun
                        </button>
                    </form>
                </div>
            </div>

            <main class="operator-main p-4 sm:p-6 2xl:p-8 transition-all xl:ml-64 min-h-screen">
                @hasSection('page_title')
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
                        <h1 class="text-2xl sm:text-[26px] font-medium text-bank-navy">@yield('page_title')</h1>
                        @stack('header_actions')
                    </div>
                @endif

                @if (request()->routeIs('admin.employees.*', 'admin.blacklists.*') && $errors->any())
                    <ul class="mb-4 list-disc rounded-xl border border-bank-red/40 px-8 py-3 text-sm" aria-label="Kesalahan formulir">
                        @foreach ($errors->all() as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                @endif
                @yield('content')
            </main>
        </div>
        <div id="toast-container" class="toast-container"
            @if (request()->routeIs('admin.employees.*', 'admin.blacklists.*'))
                data-success="{{ session('success') }}"
                data-error="{{ session('error') }}"
                data-invalid="{{ $errors->any() ? 'true' : 'false' }}"
            @endif
        ></div>
        @stack('scripts')
    </body>
</html>
