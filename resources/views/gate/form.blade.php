<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="description" content="Formulir pendaftaran tamu untuk proses keamanan dan kunjungan Pelindo Regional 1 Dumai.">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Form Kedatangan Tamu – Pelindo Regional 1 Dumai</title>
    @include('partials.pwa-head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy: #091a3a;
            --blue: #2563eb;
            --blue-dark: #1e40af;
            --ink: #1e293b;
            --muted: #64748b;
            --line: #e2e8f0;
            --line-soft: #eef2f7;
            --ok: #16a34a;
            --ok-bg: #f0fdf4;
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Figtree, ui-sans-serif, system-ui, sans-serif;
            color: var(--ink);
            background: #f4f6fa;
            padding: 0 16px 32px;
            overflow-x: hidden;
        }

        body::before, body::after {
            display: none;
        }

        .band {
            margin: 0 -16px;
            padding: 28px 16px 66px;
            background: #0c2348;
            position: relative;
        }

        .band-inner {
            max-width: 640px;
            margin: 0 auto;
            text-align: center;
            color: #fff;
            position: relative;
            z-index: 1;
        }

        .band .logo {
            width: 148px; height: 52px;
            border-radius: 12px;
            background: #fff;
            object-fit: contain;
            padding: 8px 14px;
            margin: 0 auto 14px;
            display: block;
        }

        .band h1 {
            margin: 0;
            font-size: 23px;
            letter-spacing: -.025em;
            font-weight: 700;
        }

        .band p {
            margin: 8px 0 0;
            font-size: 13px;
            color: rgba(255,255,255,.75);
        }

        .stepper {
            max-width: 640px;
            margin: -30px auto 18px;
            position: relative;
        }

        .stepper-card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 14px;
            box-shadow: 0 5px 16px rgba(9,26,58,.06);
            padding: 12px 20px;
        }

        .steps { display: flex; align-items: center; justify-content: center; }
        .step  { display: flex; align-items: center; gap: 10px; }

        .step-dot {
            width: 32px; height: 32px;
            border-radius: 50%;
            border: 2px solid var(--line);
            background: #fff;
            color: var(--muted);
            display: grid;
            place-items: center;
            font-size: 13px; font-weight: 700;
            transition: all .3s cubic-bezier(.22,1,.36,1);
        }

        .step.done .step-dot   { border-color: var(--ok);   background: var(--ok);   color: #fff; }
        .step.active .step-dot { border-color: var(--blue); color: var(--blue); box-shadow: 0 0 0 3px rgba(37,99,235,.10); }
        .step-label { font-size: 12px; font-weight: 600; color: var(--muted); }
        .step.done .step-label, .step.active .step-label { color: var(--navy); }

        .step-line {
            width: 42px; height: 2px;
            background: var(--line);
            border-radius: 2px;
            margin: 0 12px;
            position: relative; overflow: hidden;
        }

        .step-line.done::after {
            content: '';
            position: absolute; inset: 0;
            background: var(--ok);
            animation: line-fill .35s ease forwards;
        }

        @keyframes line-fill { from { transform: scaleX(0); transform-origin: left; } to { transform: scaleX(1); } }

        .shell {
            max-width: 640px;
            margin: 0 auto;
        }

        .card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 18px;
            box-shadow: 0 12px 30px rgba(15,23,42,.07);
            overflow: hidden;
        }

        .section-head {
            margin: -24px -26px 22px;
            padding: 16px 24px;
            border-bottom: 1px solid var(--line-soft);
            display: flex; align-items: center; gap: 14px;
            background: #f8fafc;
            border-radius: 17px 17px 0 0;
        }

        .section-icon {
            width: 38px; height: 38px;
            border-radius: 12px;
            background: rgba(37,99,235,.08);
            color: var(--blue);
            display: grid; place-items: center; flex-shrink: 0;
        }

        .section-head h2 { margin: 0; font-size: 15.5px; font-weight: 800; color: var(--navy); }
        .section-head p  { margin: 3px 0 0; font-size: 12px; color: var(--muted); }

        .card-body { padding: 24px 26px 28px; }

        .grid-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px 18px;
        }

        .grid-form .full { grid-column: 1 / -1; }
        .field { display: flex; flex-direction: column; }

        label {
            font-size: 12.5px; font-weight: 700;
            color: var(--navy); margin-bottom: 7px; letter-spacing: -.01em;
        }

        label .req { color: #dc2626; }

        input, textarea {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid rgba(148,163,184,.3);
            border-radius: 12px;
            font: inherit; font-size: 14px;
            color: var(--ink);
            background: rgba(255,255,255,.85);
            outline: none;
            transition: border-color .18s, box-shadow .18s, background .18s;
            box-shadow: inset 0 1px 2px rgba(9,26,58,.04);
        }

        input::placeholder, textarea::placeholder { color: #b0bfcc; }

        input:focus, textarea:focus {
            border-color: var(--blue);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(37,99,235,.10);
        }

        input:hover:not(:focus), textarea:hover:not(:focus) { border-color: rgba(148,163,184,.55); }

        input:valid:not(:placeholder-shown):not(:focus) {
            border-color: rgba(22,163,74,.4);
        }

        textarea { resize: vertical; min-height: 88px; }

        .cam-box {
            display: flex; flex-direction: column; align-items: center; gap: 14px;
            border: 1px dashed #cbd5e1;
            border-radius: 14px; padding: 14px;
            background: #f8fafc;
            transition: border-color .2s, background .2s;
        }

        .cam-box video, .cam-box canvas {
            width: 100%; max-width: 240px; height: auto;
            aspect-ratio: 4/3; object-fit: cover;
            border-radius: 14px; background: #0f172a;
            box-shadow: 0 5px 14px rgba(9,26,58,.12);
        }

        .cam-placeholder {
            width: 100%; max-width: 240px; aspect-ratio: 4/3;
            border-radius: 14px; background: #0f172a;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            gap: 8px; color: rgba(255,255,255,.38); font-size: 12px;
        }

        .cam-placeholder svg { width: 2.2rem; height: 2.2rem; }
        .cam-placeholder span { font-weight: 600; letter-spacing: .06em; text-transform: uppercase; font-size: 10px; }

        .cam-actions { display: flex; gap: 10px; flex-wrap: wrap; justify-content: center; }

        .btn-mini {
            padding: 10px 18px; border-radius: 12px;
            background: #fff; color: var(--ink);
            font: inherit; font-size: 13px; font-weight: 600;
            cursor: pointer; border: 1.5px solid var(--line);
            transition: background .15s, border-color .15s, transform .18s, box-shadow .18s;
            display: inline-flex; align-items: center; gap: 6px;
        }

        .btn-mini:hover { transform: translateY(-1px); box-shadow: 0 6px 16px rgba(9,26,58,.09); }
        .btn-mini:active { transform: translateY(0); }

        .btn-mini.primary {
            background: var(--blue); color: #fff;
            border-color: var(--blue);
        }

        .btn-mini.primary:hover { background: var(--blue-dark); }

        .card-foot {
            padding: 18px 24px;
            border-top: 1px solid rgba(148,163,184,.15);
            background: #fff;
        }

        .btn-submit {
            display: flex; align-items: center; justify-content: center; gap: 10px;
            width: 100%; padding: 13px;
            border: 0; border-radius: 12px;
            background: var(--blue);
            color: #fff; font: inherit; font-size: 15px; font-weight: 700;
            cursor: pointer;
            transition: transform .18s, box-shadow .18s, opacity .18s, background .18s;
            box-shadow: 0 5px 14px rgba(37,99,235,.18);
            position: relative; overflow: hidden;
        }

        .btn-submit:hover            { background: var(--blue-dark); transform: translateY(-1px); box-shadow: 0 8px 18px rgba(37,99,235,.22); }
        .btn-submit:active           { transform: translateY(0); }
        .btn-submit:disabled         { opacity: .6; cursor: not-allowed; transform: none; }

        .btn-submit .arrow-icon      { transition: transform .2s; }
        .btn-submit:hover .arrow-icon { transform: translateX(4px); }

        .spinner {
            display: none; width: 18px; height: 18px;
            border: 2.5px solid rgba(255,255,255,.4);
            border-top-color: #fff; border-radius: 50%;
            animation: spin .7s linear infinite;
        }

        .btn-submit.loading .spinner    { display: inline-block; }
        .btn-submit.loading .arrow-icon { display: none; }

        @keyframes spin { to { transform: rotate(360deg); } }

        .foot-note { margin-top: 14px; text-align: center; font-size: 11.5px; color: var(--muted); }

        .result { display: none; text-align: center; padding: 36px 24px; }
        .result.show { display: block; }

        .result .ok-ring {
            width: 56px; height: 56px; margin: 0 auto 16px;
            border-radius: 50%; background: var(--ok-bg); color: var(--ok);
            display: grid; place-items: center; font-size: 26px;
        }

        .result h2    { margin: 0 0 8px; color: var(--navy); font-size: 20px; font-weight: 700; }
        .result p     { margin: 0 auto; max-width: 440px; color: var(--muted); font-size: 14px; line-height: 1.6; }

        .result .again {
            margin-top: 20px; padding: 11px 18px;
            border-radius: 10px; background: #fff;
            color: var(--navy); font-size: 13px; font-weight: 700;
            cursor: pointer; border: 1px solid var(--line); display: inline-block;
            transition: background .15s, transform .15s;
        }

        .result .again:hover { background: #f8fafc; transform: translateY(-1px); }

        .err {
            display: none; margin: 0 0 18px;
            padding: 12px 16px; border-radius: 13px;
            background: #fef2f2; border: 1.5px solid #fecaca;
            color: #b91c1c; font-size: 13px;
            animation: shake .4s ease;
        }

        .err.show { display: flex; align-items: flex-start; gap: 10px; }

        .connection-status {
            margin-bottom: 18px;
            padding: 12px 16px;
            border: 1.5px solid #fcd34d;
            border-radius: 13px;
            background: #fffbeb;
            color: #78350f;
            font-size: 13px;
        }

        .foot-bottom { margin-top: 16px; text-align: center; font-size: 11px; line-height: 1.5; color: var(--muted); }

        @keyframes shake    { 0%, 100% { transform: translateX(0); } 25% { transform: translateX(-6px); } 75% { transform: translateX(6px); } }

        @media (max-width: 560px) {
            .grid-form   { grid-template-columns: 1fr; }
            body { padding: 0 12px 24px; }
            .band { margin: 0 -12px; padding: 22px 12px 56px; }
            .band .logo { width: 128px; height: 46px; margin-bottom: 12px; }
            .band h1 { font-size: 21px; }
            .band p { font-size: 12px; }
            .stepper { margin: -22px auto 16px; }
            .stepper-card { padding: 11px 12px; }
            .step { gap: 6px; }
            .step-dot { width: 28px; height: 28px; }
            .step-label { display: inline; font-size: 10px; }
            .step-line { width: 24px; margin: 0 6px; }
            .card { border-radius: 16px; }
            .card-body { padding: 20px 18px 22px; }
            .card-foot { padding: 16px 18px; }
            .section-head { margin: -20px -18px 18px; padding: 14px 16px; border-radius: 15px 15px 0 0; }
            .result { padding: 28px 18px; }
            input, textarea { font-size: 16px; }
        }

        @media (max-width: 360px) {
            .step-label { font-size: 9px; }
            .step-line { width: 18px; margin: 0 4px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation-duration: .01ms !important; transition-duration: .01ms !important; }
        }
    </style>
</head>
<body>
    <div class="band">
        <div class="band-inner">
            <img src="{{ asset('images/logo_pelindo_transparan_HD.png') }}" alt="Pelindo" class="logo">
            <h1>Form Kedatangan Tamu</h1>
            <p>Security Post · PT. Pelindo (Persero) Regional 1 Dumai</p>
        </div>
    </div>

    <div class="stepper">
        <div class="stepper-card">
            <div class="steps">
                <div class="step active" id="step-1">
                    <span class="step-dot" id="dot-1">1</span>
                    <span class="step-label">Data Kedatangan</span>
                </div>
                <div class="step-line" id="line-1"></div>
                <div class="step" id="step-2">
                    <span class="step-dot" id="dot-2">2</span>
                    <span class="step-label">Checkout Barcode</span>
                </div>
            </div>
        </div>
    </div>

    <div class="shell">
        <div class="card">
            <div class="card-body" id="form-wrap">
                <div id="gate-connection-status" class="connection-status" role="status" aria-live="polite" hidden></div>
                <div class="err" id="form-error">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:1px"><circle cx="12" cy="12" r="9"/><path d="M12 8v4m0 4h.01" stroke-linecap="round"/></svg>
                    <span id="form-error-text"></span>
                </div>

                <div class="section-head">
                    <span class="section-icon">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.25a7.5 7.5 0 0115 0"/></svg>
                    </span>
                    <div>
                        <h2>Data Kedatangan</h2>
                        <p>Lengkapi informasi Anda untuk dicatat petugas.</p>
                    </div>
                </div>

                <form id="gate-form" novalidate>
                    <div class="grid-form">
                        <div class="field">
                            <label for="visitor-name">Nama Lengkap <span class="req">*</span></label>
                            <input id="visitor-name" type="text" name="visitor_name" required maxlength="255" autocomplete="name" placeholder="Nama sesuai identitas">
                        </div>

                        <div class="field">
                            <label for="person-to-meet">Ingin Menemui <span class="req">*</span></label>
                            <input id="person-to-meet" type="text" name="person_to_meet" required maxlength="255" placeholder="Nama pegawai yang dituju">
                        </div>

                        <div class="field">
                            <label for="visitor-institution">Asal Instansi <span class="req">*</span></label>
                            <input id="visitor-institution" type="text" name="visitor_institution" required maxlength="255" autocomplete="organization" placeholder="Perusahaan / instansi">
                        </div>

                        <div class="field">
                            <label for="visitor-phone">No. WhatsApp <span class="req">*</span></label>
                            <input id="visitor-phone" type="tel" name="visitor_phone" required maxlength="20" autocomplete="tel" inputmode="tel" placeholder="081234567890">
                        </div>

                        <div class="field">
                            <label for="identity-number">NIK (16 Digit) <span class="req">*</span></label>
                            <input id="identity-number" type="text" name="identity_number" required inputmode="numeric" maxlength="16" pattern="[0-9]{16}" autocomplete="off" placeholder="3174xxxxxxxxxxxx">
                        </div>

                        <div class="field">
                            <label>Foto Tamu <span style="font-weight:400;color:var(--muted);font-size:11px;">(opsional)</span></label>
                            <div class="cam-box" id="cam-box">
                                <video id="cam" autoplay playsinline muted style="display:none;"></video>
                                <canvas id="cam-shot" hidden></canvas>
                                <div class="cam-placeholder" id="cam-placeholder">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z"/><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z"/></svg>
                                    <span>Kamera belum aktif</span>
                                </div>
                                <div class="cam-actions">
                                    <button type="button" class="btn-mini primary" id="cam-start">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M23 7l-7 5 7 5V7z"/><rect x="1" y="5" width="15" height="14" rx="2"/></svg>
                                        Nyalakan Kamera
                                    </button>
                                    <button type="button" class="btn-mini" id="cam-capture" hidden>Ambil Foto</button>
                                    <button type="button" class="btn-mini" id="cam-retake" hidden>Ulangi</button>
                                </div>
                            </div>
                        </div>

                        <div class="field full">
                            <label for="visit-purpose">Keperluan <span class="req">*</span></label>
                            <textarea id="visit-purpose" name="purpose" required maxlength="1000" placeholder="Jelaskan keperluan kunjungan Anda"></textarea>
                        </div>

                        <div class="field full">
                            <label style="display:flex;gap:8px;align-items:flex-start;font-weight:400;font-size:12.5px;color:var(--ink);cursor:pointer;">
                                <input type="checkbox" name="consent" value="1" required style="width:auto;margin-top:3px;">
                                <span>Saya setuju data (nama, NIK, kontak, foto) digunakan untuk pencatatan buku tamu Pelindo dan disimpan sesuai <a href="/privasi" target="_blank" style="color:var(--blue);">Kebijakan Privasi</a>. <span class="req">*</span></span>
                            </label>
                        </div>
                    </div>
                </form>
            </div>

            <div class="card-foot">
                <button type="button" class="btn-submit" id="btn-submit" onclick="submitForm()">
                    <span>Daftar Kedatangan</span>
                    <svg class="arrow-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                    <span class="spinner"></span>
                </button>
                <p class="foot-note">Data Anda aman &amp; hanya digunakan untuk keperluan pencatatan kunjungan.</p>
            </div>

            <div class="result" id="result">
                <div class="ok-ring">✓</div>
                <h2>Pendaftaran Berhasil</h2>
                <p id="result-text"></p>
                <p id="result-notice" role="status" hidden></p>
                <button type="button" class="again" onclick="resetForm()">Daftarkan Tamu Lain</button>
            </div>
        </div>

        <p class="foot-bottom">Buku Tamu Digital · PT. Pelindo Regional 1 Dumai · <a href="/privasi" style="color:var(--blue);">Kebijakan Privasi</a> · Cookie yang digunakan hanya session esensial (laravel_session, XSRF-TOKEN).</p>
    </div>

    <script>
        const camVideo = document.getElementById('cam');
        const camShot  = document.getElementById('cam-shot');
        const camPH    = document.getElementById('cam-placeholder');
        let stream = null, photoData = null;

        function setStep(done) {
            const dot1  = document.getElementById('dot-1');
            const line1 = document.getElementById('line-1');
            const step2 = document.getElementById('step-2');
            if (done) {
                document.getElementById('step-1').classList.replace('active','done');
                line1.classList.add('done');
                dot1.textContent = '✓';
                step2.classList.add('active');
            } else {
                document.getElementById('step-1').classList.add('active');
                document.getElementById('step-1').classList.remove('done');
                line1.classList.remove('done');
                dot1.textContent = '1';
                step2.classList.remove('active');
                step2.classList.remove('done');
                document.getElementById('dot-2').textContent = '2';
            }
        }

        document.getElementById('cam-start').addEventListener('click', async () => {
            try {
                stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } });
                camVideo.srcObject = stream;
                camVideo.style.display = '';
                camPH.style.display = 'none';
                document.getElementById('cam-start').hidden   = true;
                document.getElementById('cam-capture').hidden = false;
            } catch {
                showError('Kamera tidak dapat diakses. Lanjutkan tanpa foto atau izinkan kamera di browser.');
            }
        });

        document.getElementById('cam-capture').addEventListener('click', () => {
            const c = camShot.getContext('2d');
            camShot.width  = camVideo.videoWidth  || 640;
            camShot.height = camVideo.videoHeight || 480;
            c.drawImage(camVideo, 0, 0, camShot.width, camShot.height);
            photoData = camShot.toDataURL('image/jpeg', 0.85);
            camVideo.style.display = 'none';
            camShot.hidden = false;
            stopStream();
            document.getElementById('cam-capture').hidden = true;
            document.getElementById('cam-retake').hidden  = false;
        });

        document.getElementById('cam-retake').addEventListener('click', async () => {
            photoData = null;
            camShot.hidden = true;
            camPH.style.display = 'none';
            document.getElementById('cam-retake').hidden  = true;
            document.getElementById('cam-capture').hidden = false;
            try {
                stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } });
                camVideo.srcObject = stream;
                camVideo.style.display = '';
            } catch {}
        });

        function stopStream() {
            if (stream) { stream.getTracks().forEach(t => t.stop()); stream = null; }
        }
        window.addEventListener('pagehide', stopStream);

        function showError(msg) {
            const el   = document.getElementById('form-error');
            const text = document.getElementById('form-error-text');
            text.textContent = msg;
            el.classList.add('show');
            const behavior = window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth';
            el.scrollIntoView({ behavior, block: 'center' });
        }

        function validateForm() {
            const form = document.getElementById('gate-form');
            for (const el of form.querySelectorAll('[required]')) {
                if (el.type === 'checkbox') {
                    if (!el.checked) {
                        showError('Centang persetujuan penggunaan data untuk melanjutkan.');
                        el.focus();
                        return false;
                    }
                    continue;
                }
                if (!el.value.trim()) {
                    showError('Lengkapi kolom wajib sebelum mendaftar.');
                    el.focus();
                    return false;
                }
            }
            const nik = form.querySelector('[name="identity_number"]');
            if (nik && !/^[0-9]{16}$/.test(nik.value.trim())) {
                showError('NIK harus 16 digit angka.');
                nik.focus();
                return false;
            }
            return true;
        }

        const connectionStatus = document.getElementById('gate-connection-status');
        function updateConnectionStatus() {
            if (!navigator.onLine) {
                connectionStatus.textContent = 'Koneksi internet terputus. Formulir belum terkirim; periksa koneksi sebelum mencoba lagi.';
                connectionStatus.hidden = false;
            } else {
                connectionStatus.hidden = true;
            }
        }
        window.addEventListener('online', updateConnectionStatus);
        window.addEventListener('offline', updateConnectionStatus);
        updateConnectionStatus();

        async function submitForm() {
            document.getElementById('form-error').classList.remove('show');
            if (!validateForm()) return;
            if (!navigator.onLine) {
                updateConnectionStatus();
                showError('Koneksi internet terputus. Formulir belum terkirim; periksa koneksi sebelum mencoba lagi.');
                return;
            }

            const form    = document.getElementById('gate-form');
            const btn     = document.getElementById('btn-submit');
            const payload = Object.fromEntries(new FormData(form).entries());
            if (photoData) payload.photo = photoData;

            btn.disabled = true;
            btn.classList.add('loading');
            setStep(true);

            try {
                const res  = await fetch('{{ route('gate.store') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload),
                });
                const data = await res.json();
                if (!res.ok) {
                    setStep(false);
                    const message = data.message || (data.errors ? Object.values(data.errors).flat().join(' ') : 'Terjadi kesalahan. Periksa kembali data Anda.');
                    if (res.status >= 500) {
                        connectionStatus.textContent = 'Server/database tidak tersedia atau status penyimpanan belum dapat dipastikan. Periksa status kepada petugas sebelum mengulang.';
                        connectionStatus.hidden = false;
                    }
                    showError(res.status >= 500 ? `${message} Minta petugas memastikan status sebelum mengulang.` : message);
                    return;
                }
                stopStream();
                document.getElementById('form-wrap').style.display  = 'none';
                document.querySelector('.card-foot').style.display   = 'none';
                document.getElementById('result-text').textContent   = data.message;
                const notice = document.getElementById('result-notice');
                notice.textContent = data.notice || '';
                notice.hidden = !data.notice;
                window.BukuTamuToast?.show({
                    title: data.notice ? 'Perlu pemeriksaan petugas' : 'Pendaftaran berhasil',
                    description: data.notice || data.message,
                    variant: data.notice ? 'warning' : 'success',
                });
                document.getElementById('result').classList.add('show');
                setStep(true);
                document.getElementById('step-2').classList.remove('active');
                document.getElementById('step-2').classList.add('done');
                document.getElementById('dot-2').textContent = '✓';
            } catch {
                setStep(false);
                if (!navigator.onLine) {
                    updateConnectionStatus();
                } else {
                    connectionStatus.textContent = 'Server/database tidak merespons. Status pendaftaran belum dapat dipastikan; minta petugas memeriksa sebelum mencoba lagi.';
                    connectionStatus.hidden = false;
                }
                showError('Tidak dapat memastikan pengiriman ke server. Jangan kirim berulang; minta petugas memastikan status pendaftaran.');
            } finally {
                btn.disabled = false;
                btn.classList.remove('loading');
            }
        }

        function resetForm() {
            document.getElementById('gate-form').reset();
            photoData      = null;
            camShot.hidden = true;
            camVideo.style.display = 'none';
            camPH.style.display    = '';
            document.getElementById('cam-capture').hidden = true;
            document.getElementById('cam-retake').hidden  = true;
            document.getElementById('cam-start').hidden   = false;
            setStep(false);
            document.getElementById('form-wrap').style.display  = '';
            document.querySelector('.card-foot').style.display   = '';
            document.getElementById('result').classList.remove('show');
            const behavior = window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth';
            window.scrollTo({ top: 0, behavior });
        }
    </script>
    <div id="toast-container" class="toast-container"></div>
</body>
</html>
