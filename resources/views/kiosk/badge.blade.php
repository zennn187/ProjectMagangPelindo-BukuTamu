<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Badge Kunjungan</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        @vite('resources/js/badge.js')
        <style>
            :root { --navy: #343c6a; --blue: #1814f3; --ink: #19264a; --muted: #536483; --line: #e6eff5; --canvas: #f5f7fa; }
            * { box-sizing: border-box; }
            body { min-height: 100vh; margin: 0; font-family: Figtree, ui-sans-serif, system-ui, sans-serif; color: var(--ink); background: var(--canvas); display: grid; grid-template-columns: minmax(0, 1fr); justify-items: center; align-content: start; padding: clamp(16px, 4vw, 32px) 16px; }
            .page-shell { width: min(100%, 400px); }
            .actions { display: flex; flex-wrap: wrap; gap: 8px; justify-content: center; margin-bottom: 16px; }
            .btn { display: inline-flex; align-items: center; justify-content: center; min-height: 44px; padding: 8px 14px; border: 1px solid transparent; border-radius: 10px; color: #fff; background: var(--blue); font: 700 13px Figtree, sans-serif; cursor: pointer; transition: transform .2s ease, background .2s ease; }
            .btn:hover { transform: translateY(-1px); background: #3730a3; }
            .btn.secondary { color: var(--navy); background: #fff; border-color: var(--line); }
            .btn.secondary:hover { background: var(--line); }
            .badge { width: 100%; overflow: hidden; border: 1px solid var(--line); border-radius: 20px; background: #fff; box-shadow: 0 12px 30px rgba(25,38,74,.08); }
            .badge-head { position: relative; padding: 22px clamp(18px, 5vw, 24px); color: #fff; background: linear-gradient(120deg, #091a3a, #123b78); border-bottom: 1px solid var(--line); }
            .brand-line { display: flex; align-items: center; gap: 10px; }
            .brand-mark { display: grid; width: 38px; height: 38px; flex: none; place-items: center; padding: 5px; border: 1px solid rgba(255,255,255,.6); border-radius: 10px; background: #fff; }
            .brand-mark img { display: block; width: 100%; height: 100%; object-fit: contain; }
            .eyebrow { font-size: 11px; font-weight: 600; letter-spacing: .07em; color: #e6eff5; text-transform: uppercase; }
            .badge-title { margin: 16px 0 0; font-size: 25px; line-height: 1.12; letter-spacing: -.025em; }
            .badge-subtitle { margin: 7px 0 0; color: #e6eff5; font-size: 12px; line-height: 1.5; }
            .qr { display: flex; flex-direction: column; align-items: center; padding: 18px 16px 14px; }
            .qr-frame { display: grid; width: min(100%, 214px); aspect-ratio: 1; place-items: center; padding: 16px; border: 1px solid var(--line); border-radius: 14px; background: #fff; cursor: zoom-in; transition: transform .2s ease, box-shadow .2s ease; }
            .qr-frame:hover { transform: translateY(-2px); box-shadow: 0 8px 18px rgba(25,38,74,.1); }
            button:focus-visible { outline: 2px solid var(--blue); outline-offset: 3px; }
            .qr-frame svg { display: block; width: 100%; height: auto; max-width: 180px; }
            .qr-note { margin: 10px 0 0; color: var(--muted); font-size: 12px; text-align: center; }
            .qr-modal { position: fixed; inset: 0; z-index: 20; display: flex; align-items: center; justify-content: center; padding: 20px; background: rgba(9,26,58,.72); backdrop-filter: blur(12px); }
            .qr-modal[hidden] { display: none; }
            .qr-modal-card { position: relative; width: min(100%, 440px); padding: 18px; border: 1px solid rgba(255,255,255,.3); border-radius: 28px; background: rgba(255,255,255,.92); box-shadow: 0 30px 90px rgba(2,6,23,.42); text-align: center; }
            .qr-modal-title { margin: 2px 0 4px; color: var(--navy); font-size: 18px; font-weight: 700; }
            .qr-modal-copy { margin: 0 0 16px; color: var(--muted); font-size: 12px; }
            .qr-modal-frame { display: flex; min-height: min(70vh, 360px); align-items: center; justify-content: center; padding: 24px; border: 1px solid var(--line); border-radius: 22px; background: #fff; }
            .qr-modal-frame svg { width: min(100%, 300px); height: auto; max-height: min(60vh, 300px); }
            .qr-modal-close { position: absolute; top: -14px; right: -14px; display: inline-flex; width: 42px; height: 42px; align-items: center; justify-content: center; border: 1px solid rgba(255,255,255,.8); border-radius: 999px; color: var(--navy); background: #fff; box-shadow: 0 10px 24px rgba(2,6,23,.24); font-size: 22px; line-height: 1; cursor: pointer; }
            .meta { margin: 0; padding: 0 clamp(16px, 5vw, 24px) 14px; }
            .meta .row { display: grid; grid-template-columns: minmax(64px, 1fr) minmax(0, 2fr); gap: 10px; align-items: baseline; padding: 8px 0; font-size: 13px; line-height: 1.35; }
            .meta .row + .row { border-top: 1px solid var(--line); }
            .meta dt { color: var(--muted); }
            .meta dd { margin: 0; font-weight: 600; text-align: right; overflow-wrap: anywhere; }
            .meta .row:first-child dd { font-size: 15px; font-weight: 700; }
            .badge-footer { padding: 10px 16px; border-top: 1px solid var(--line); color: var(--muted); background: var(--canvas); font-size: 11px; text-align: center; }
            @media (prefers-reduced-motion: reduce) { *, *::before, *::after { animation: none !important; transition: none !important; } }
            @media print { body { min-height: auto; padding: 0; background: #fff; } .noprint { display: none !important; } .badge { border-radius: 0; box-shadow: none; break-inside: avoid; } }
        </style>
    </head>
    <body>
        <div class="page-shell">
            <div class="actions noprint">
                <button onclick="window.print()" class="btn">Cetak Badge</button>
                <button onclick="window.close()" class="btn secondary">Tutup</button>
            </div>
            <div class="badge">
                <div class="badge-head">
                    <div class="brand-line">
                        <span class="brand-mark"><img src="{{ asset('images/logo_pelindo_aja.png') }}" alt=""></span>
                        <div class="eyebrow">Pelindo Regional 1 Dumai</div>
                    </div>
                    <h1 class="badge-title">Badge Tamu</h1>
                    <p class="badge-subtitle">Tunjukkan QR ini kepada petugas saat tiba.</p>
                </div>
                <div class="qr">
                    <button type="button" class="qr-frame" id="qr-zoom-trigger" aria-label="Perbesar QR code untuk dipindai">
                        {!! $visit->qrCodeSvg() !!}
                    </button>
                    <p class="qr-note">Ketuk QR untuk memperbesar</p>
                </div>
                <dl class="meta">
                    <div class="row"><dt>Nama</dt><dd>{{ $visit->visitor_name }}</dd></div>
                    <div class="row"><dt>Instansi</dt><dd>{{ $visit->visitor_institution }}</dd></div>
                    <div class="row"><dt>Tujuan</dt><dd>{{ $visit->employee?->name ?? '-' }}</dd></div>
                    <div class="row"><dt>Keperluan</dt><dd>{{ Str::limit($visit->purpose, 40) }}</dd></div>
                    <div class="row"><dt>Tanggal</dt><dd>{{ $visit->created_at?->format('d/m/Y H:i') }}</dd></div>
                </dl>
                <div class="badge-footer">Buku Tamu Digital · PT. Pelindo Regional 1 Dumai</div>
            </div>
        </div>
        <div class="qr-modal" id="qr-modal" hidden role="dialog" aria-modal="true" aria-labelledby="qr-modal-title">
            <div class="qr-modal-card">
                <button type="button" class="qr-modal-close" id="qr-modal-close" aria-label="Tutup QR code">&times;</button>
                <h2 class="qr-modal-title" id="qr-modal-title">QR Badge Tamu</h2>
                <p class="qr-modal-copy">Arahkan kamera petugas ke QR code ini.</p>
                <div class="qr-modal-frame" id="qr-modal-frame"></div>
            </div>
        </div>
    </body>
</html>
