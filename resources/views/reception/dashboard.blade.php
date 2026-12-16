@extends('layouts.operator')

@section('title', 'Dashboard — Buku Tamu Digital')
@section('page_title', 'Dashboard')

@push('header_actions')
    <a href="{{ route('kiosk') }}" target="_blank" class="inline-flex items-center gap-2 rounded-xl bg-bank-blue px-5 py-2.5 text-sm font-medium text-white shadow-lg shadow-bank-blue/25 hover:bg-indigo-700 transition-colors">
        Buka Kiosk
    </a>
@endpush

@section('content')
    @php
        $blacklistNames = auth()->user()->isAdmin() ? \App\Models\Blacklist::names() : [];
    @endphp
    <template id="blacklist-badge-template"><x-blacklist-badge /></template>
    <template id="gate-review-badge-template"><x-gate-review-badge /></template>
    @php
        $statusLabel = [
            'pending' => 'Belum Verifikasi',
            'waiting' => 'Disuruh Menunggu',
            'active' => 'Di Dalam',
            'completed' => 'Selesai',
            'rejected' => 'Ditolak',
        ];
        $typeLabel = [
            'meet' => 'Kunjungan',
            'deliver' => 'Pengantaran Surat',
            'meeting_invitation' => 'Undangan Rapat / Kegiatan',
        ];
        $prefLabel = ['hand_in' => 'Diantar langsung ke yang dituju', 'leave' => 'Dititipkan ke resepsionis'];
        $openVisitStatusLabel = [
            'pending' => 'Belum direspons',
            'waiting' => 'Sudah direspons · menunggu',
            'active' => 'Sudah check-in · belum check-out',
        ];
        $cards = [
            ['status' => 'pending', 'label' => 'Menunggu Verifikasi', 'value' => $counts['pending'], 'icon' => '⏳'],
            ['status' => 'waiting', 'label' => 'Disuruh Menunggu', 'value' => $counts['waiting'], 'icon' => '🕐'],
            ['status' => 'active', 'label' => 'Di Dalam', 'value' => $counts['active'], 'icon' => '🧍'],
            ['status' => 'completed', 'label' => 'Selesai', 'value' => $counts['completed'], 'icon' => '✓'],
            ['status' => 'rejected', 'label' => 'Ditolak', 'value' => $counts['rejected'], 'icon' => '—'],
        ];
    @endphp

    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <p class="text-sm text-slate-600">Pantau tamu secara real-time dan lakukan verifikasi.</p>
    </div>
    <div id="operator-connection-status" class="mb-5 hidden rounded-xl border border-amber-300 bg-amber-50 p-4 text-sm text-amber-950" role="status" aria-live="polite"></div>

    <div class="grid grid-cols-2 md:grid-cols-3 2xl:grid-cols-5 gap-4 sm:gap-5 mb-6">
        @foreach($cards as $card)
            <div class="bg-white rounded-3xl p-5 shadow-sm ring-1 ring-bank-light/70 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md">
                <div class="flex items-center justify-center h-11 w-11 rounded-full bg-slate-100 text-slate-600" aria-hidden="true">
                    @switch($card['status'])
                        @case('pending')
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/></svg>
                            @break
                        @case('waiting')
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M10 9v6m4-6v6"/></svg>
                            @break
                        @case('active')
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.118a7.5 7.5 0 0115 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.5-1.632z"/></svg>
                            @break
                        @case('completed')
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            @break
                        @default
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    @endswitch
                </div>
                <p class="mt-4 text-sm font-medium text-slate-600 truncate">{{ $card['label'] }}</p>
                <p id="status-count-{{ $card['status'] }}" class="mt-1 text-2xl font-bold text-bank-navy">{{ $card['value'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="grid min-w-0 lg:grid-cols-3 gap-4 sm:gap-5 mb-6">
        <div class="min-w-0 lg:col-span-2">
            <x-visit-particle-chart
                :data="$monthly"
                :active-week="$chartWeek"
                aria-label="Jumlah kunjungan per hari pada minggu bulan ini"
            />
        </div>

        <div class="min-w-0 rounded-3xl border border-bank-light/70 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-semibold text-bank-navy">Kunjungan Terbaru</h2>
            </div>
            <ul class="space-y-4">
                @forelse($recentVisits as $visit)
                    <li class="flex items-center gap-3">
                        <div class="h-10 w-10 shrink-0 rounded-full grid place-items-center bg-slate-100 text-slate-600 font-semibold uppercase">
                            {{ strtoupper(substr($visit->visitor_name, 0, 1)) }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-bank-navy truncate">{{ $visit->visitor_name }}</p>
                            <p class="text-xs text-bank-navy truncate">ke {{ $visit->employee->name ?? '—' }}</p>
                        </div>
                        <div class="text-right shrink-0">
                            <p class="text-xs text-bank-navy">{{ $visit->created_at->format('H:i') }}</p>
                            <span class="inline-block h-2 w-2 rounded-full mt-1 bg-slate-400"></span>
                        </div>
                    </li>
                @empty
                    <li class="text-sm text-bank-navy py-6 text-center">Belum ada kunjungan.</li>
                @endforelse
            </ul>
        </div>
    </div>

    <div class="bg-white rounded-3xl overflow-hidden shadow-sm ring-1 ring-bank-light/70">
        <div class="px-5 sm:px-6 py-5 flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-semibold text-bank-navy">Daftar Kunjungan</h2>
            <span class="text-xs text-bank-navy"><span id="visit-total">{{ $visits->total() }}</span> total</span>
        </div>

        <div class="px-5 sm:px-6 pb-5">
            <form method="GET" action="{{ route('dashboard') }}" class="flex flex-col lg:flex-row gap-3 items-stretch lg:items-end">
                <div class="flex-1">
                    <label for="dashboard-search" class="block text-xs font-medium uppercase tracking-wide text-bank-navy mb-1">Cari</label>
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-bank-navy" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10.5a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z"/></svg>
                        <input id="dashboard-search" type="text" name="search" value="{{ $search }}" placeholder="Cari nama, instansi, atau pegawai..." class="soft-search pl-9">
                    </div>
                </div>
                <div class="w-full lg:w-56">
                    <label for="dashboard-day" class="block text-xs font-medium uppercase tracking-wide text-bank-navy mb-1">Tanggal</label>
                    <input id="dashboard-day" type="date" name="day" value="{{ $selectedDay }}" class="soft-date">
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="rounded-xl bg-bank-blue px-4 py-2.5 text-sm font-medium text-white transition-all duration-200 hover:-translate-y-0.5 hover:bg-indigo-700">Filter</button>
                    <a href="{{ route('dashboard') }}" class="rounded-xl bg-bank-light px-4 py-2.5 text-sm font-medium text-bank-navy transition-all duration-200 hover:-translate-y-0.5 hover:bg-bank-light/80">Reset</a>
                </div>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-bank-light text-sm">
                <caption class="sr-only">Daftar kunjungan tamu pada tanggal yang dipilih</caption>
                <thead id="visit-table-header" @if($visits->isEmpty()) hidden @endif class="bg-bank-bg text-left text-xs uppercase text-slate-600">
                    <tr>
                        <th scope="col" class="px-4 py-3 w-12">No</th>
                        <th scope="col" class="px-4 sm:px-5 py-3">Tamu</th>
                        <th scope="col" class="px-4 py-3">Foto</th>
                        <th scope="col" class="px-4 py-3">Jenis</th>
                        <th scope="col" class="px-4 py-3 hidden sm:table-cell">Jam</th>
                        <th scope="col" class="px-4 py-3">Status</th>
                        <th scope="col" class="px-4 py-3 hidden md:table-cell">Keperluan / Catatan</th>
                        <th scope="col" class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-bank-light">
                    @forelse($visits as $index => $visit)
                        <tr data-visit-id="{{ $visit->id }}" class="hover:bg-bank-bg/60 align-top">
                            <td class="px-4 py-3 text-bank-navy text-center font-medium">{{ $visits->firstItem() + $index }}</td>
                            <td class="px-4 sm:px-5 py-3">
                                <div class="font-medium text-bank-navy">{{ $visit->visitor_name }}</div>
                                <div class="text-xs text-bank-navy">{{ $visit->visitor_institution }}</div>
                                @if (\App\Models\Blacklist::matches($blacklistNames, $visit->visitor_name, $visit->visitor_institution)) <x-blacklist-badge /> @endif
                                @if (in_array($visit->status, [\App\Models\Visit::STATUS_PENDING, \App\Models\Visit::STATUS_WAITING], true) && $visit->gate_review_exists) <x-gate-review-badge /> @endif
                                <div class="text-xs text-bank-navy">{{ $visit->visitor_phone }}</div>
                                <div class="text-xs text-bank-navy mt-1">ke: <span class="font-medium">{{ $visit->employee->name ?? '—' }}</span></div>
                            </td>
                            <td class="px-4 py-3">
                                @php
                                    $photoUrl = ($visit->photo_exists || ($visit->photo_path && Storage::disk('public')->exists($visit->photo_path)))
                                        ? route('visits.photo', ['visit' => $visit], false)
                                        : null;
                                @endphp
                                @if($photoUrl)
                                    <button type="button" data-photo="{{ $photoUrl }}" class="photo-preview inline-flex h-12 w-12 items-center justify-center overflow-hidden rounded-lg border border-bank-light bg-bank-light/30 shadow-sm hover:shadow-md transition" aria-label="Lihat foto tamu">
                                        <img src="{{ $photoUrl }}" alt="Foto tamu" loading="lazy" decoding="async" class="h-full w-full object-cover">
                                    </button>
                                @else
                                    <div class="flex h-12 w-12 items-center justify-center rounded-lg border border-dashed border-bank-light bg-bank-bg text-bank-navy text-xs">Foto</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-bank-navy">
                                <div>{{ $typeLabel[$visit->visit_type] ?? 'Kunjungan' }}</div>
                                @if($visit->visit_type === 'deliver')
                                    <div class="text-[11px] text-bank-navy mt-0.5">{{ $prefLabel[$visit->delivery_pref] ?? '' }}</div>
                                    @if($visit->delivery_pref === 'leave' && $visit->received_by_name)
                                        <div class="text-[11px] text-emerald-600 font-medium mt-0.5">Diterima oleh: {{ $visit->received_by_name }}</div>
                                    @endif
                                @endif
                            </td>
                            <td class="px-4 py-3 text-bank-navy hidden sm:table-cell whitespace-nowrap">{{ $visit->created_at->format('H:i') }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700">{{ $statusLabel[$visit->status] ?? $visit->status }}</span>
                            </td>
                            <td class="px-4 py-3 text-bank-navy hidden md:table-cell max-w-[240px]">
                                <div class="truncate" title="{{ $visit->purpose }}">{{ $visit->purpose }}</div>
                                @if($visit->status_note)
                                    <div class="text-[11px] text-amber-600 mt-1" title="{{ $visit->status_note }}">✎ {{ $visit->status_note }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap justify-center gap-1.5">
                                    <button
                                        type="button"
                                        data-visit-id="{{ $visit->id }}"
                                        data-visitor-name="{{ $visit->visitor_name }}"
                                        data-visitor-institution="{{ $visit->visitor_institution }}"
                                        data-blacklist-match="{{ \App\Models\Blacklist::matches($blacklistNames, $visit->visitor_name, $visit->visitor_institution) ? 1 : 0 }}"
                                        data-gate-review-required="{{ in_array($visit->status, [\App\Models\Visit::STATUS_PENDING, \App\Models\Visit::STATUS_WAITING], true) && $visit->gate_review_exists ? 1 : 0 }}"
                                        data-visitor-phone="{{ $visit->visitor_phone }}"
                                        data-purpose="{{ $visit->purpose }}"
                                        data-status="{{ $visit->status }}"
                                        data-employee-name="{{ $visit->employee->name ?? '—' }}"
                                        data-visit-type="{{ $visit->visit_type }}"
                                        data-photo-url="{{ $photoUrl ?? '' }}"
                                        class="detail-visit-btn rounded-lg bg-sky-100 px-3 py-1.5 text-xs font-medium text-sky-700 hover:bg-sky-200"
                                    >Detail</button>
                                    <a href="{{ route('badge', $visit->qr_code_token) }}" target="_blank" class="rounded-lg bg-bank-light px-3 py-1.5 text-xs font-medium text-bank-navy hover:bg-bank-light/70">Badge QR</a>
                                    @if($visit->visitor_phone)
                                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $visit->visitor_phone) }}?text={{ rawurlencode('Salam, kami dari PT Pelindo Regional 1 Dumai. Terkait kunjungan Anda ke ' . ($visit->employee->name ?? 'staff kami') . ': ' . ($visit->status_note ?: 'status kunjungan Anda saat ini adalah ' . ($statusLabel[$visit->status] ?? $visit->status) . '.')) }}" target="_blank" class="rounded-lg bg-green-100 px-3 py-1.5 text-xs font-medium text-green-700 hover:bg-green-200">WA</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-10 text-center text-bank-navy">Belum ada tamu pada tanggal yang dipilih.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($visits->hasPages())
            <div class="px-5 py-3 border-t border-bank-light">
                {{ $visits->links() }}
            </div>
        @endif
    </div>

    <div id="photo-modal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-950/75 p-4 backdrop-blur-md" role="dialog" aria-modal="true" aria-label="Pratinjau foto tamu">
        <div class="photo-modal-card relative w-full max-w-4xl rounded-[24px] border border-white/20 bg-white/10 p-2 shadow-[0_30px_90px_rgba(2,6,23,0.55)] backdrop-blur-xl">
            <button type="button" class="glass-modal-close inline-flex h-10 w-10 items-center justify-center rounded-full text-xl font-light text-white transition hover:scale-105 focus:outline-none focus:ring-4 focus:ring-white/30" id="close-photo-modal" aria-label="Tutup foto">&times;</button>
            <div class="photo-modal-frame overflow-hidden rounded-[18px] border border-white/25 bg-slate-950/30 p-1 shadow-inner">
                <img id="photo-modal-image" src="" alt="Foto tamu besar" class="block max-h-[78vh] w-full rounded-[14px] object-contain bg-slate-100">
            </div>
        </div>
    </div>

    <div id="detail-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/75 p-3 backdrop-blur-md sm:p-6" role="dialog" aria-modal="true" aria-labelledby="detail-visitor-name">
        <div class="detail-modal-card relative w-full max-w-2xl overflow-hidden rounded-2xl border border-bank-light bg-white shadow-xl">
            <button type="button" class="detail-modal-close absolute right-3 top-3 z-10 inline-flex h-11 w-11 items-center justify-center rounded-full border border-white/40 bg-slate-950/45 text-white transition hover:bg-slate-950/65 focus:outline-none focus-visible:ring-2 focus-visible:ring-white" id="close-detail-modal" aria-label="Tutup detail tamu">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
            <div class="detail-modal-body overflow-y-auto overscroll-contain">
                <div class="detail-modal-grid">
                    <div class="flex items-center gap-3 bg-bank-navy p-3 pr-16 sm:gap-5 sm:p-4 sm:pr-16">
                        <div class="detail-modal-photo relative flex h-24 w-20 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-slate-950/40 sm:h-28 sm:w-36">
                            <button id="detail-modal-photo-trigger" type="button" class="absolute inset-0 hidden cursor-zoom-in focus:outline-none focus-visible:ring-4 focus-visible:ring-inset focus-visible:ring-white" aria-label="Perbesar foto tamu">
                                <img id="detail-modal-image" src="" alt="Foto tamu detail" title="Klik untuk perbesar foto" class="h-full w-full object-contain object-center">
                            </button>
                            <span id="detail-modal-placeholder" class="flex flex-col items-center gap-1 px-1 text-center text-xs font-medium text-white/80">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4-4a2 2 0 012.828 0L14 15m-1-1l1.172-1.172a2 2 0 012.828 0L20 16M5 20h14a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v14a1 1 0 001 1z"/><circle cx="8.5" cy="8.5" r="1.5"/></svg>
                                Foto belum tersedia
                            </span>

                        </div>
                        <div class="flex min-w-0 flex-wrap items-center gap-x-4 gap-y-2 [overflow-wrap:anywhere]">
                            <div>
                                <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-white/60">Data kunjungan</p>
                                <p id="detail-visit-type" class="mt-1 text-sm font-semibold text-white">—</p>
                            </div>
                            <span id="detail-status" class="inline-flex max-w-full rounded-full border border-white/30 bg-white/10 px-2.5 py-1 text-xs font-semibold text-white">—</span>
                        </div>
                    </div>

                    <div class="min-w-0 p-4 [overflow-wrap:anywhere] sm:p-5">
                        <div class="border-b border-bank-light pb-3">
                            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-bank-blue">Detail tamu</p>
                            <h3 id="detail-visitor-name" class="mt-1 break-words text-xl font-bold tracking-tight text-bank-navy">—</h3>
                            <p id="detail-employee" class="mt-1 text-sm text-bank-navy">Bertemu dengan —</p>
                        </div>

                        <dl class="mt-3 grid gap-2 sm:grid-cols-2">
                            <div class="min-w-0 rounded-lg border border-bank-light bg-bank-bg p-3">
                                <dt class="text-[10px] font-semibold uppercase tracking-[0.14em] text-bank-navy">Instansi</dt>
                                <dd id="detail-institution" class="mt-1 break-words text-sm font-semibold text-bank-navy">—</dd>
                                <dd id="detail-blacklist" hidden><x-blacklist-badge /></dd>
                                <dd id="detail-gate-review" hidden><x-gate-review-badge /></dd>
                            </div>
                            <div class="min-w-0 rounded-lg border border-bank-light bg-bank-bg p-3">
                                <dt class="text-[10px] font-semibold uppercase tracking-[0.14em] text-bank-navy">Telepon</dt>
                                <dd id="detail-phone" class="mt-1 break-words text-sm font-semibold text-bank-navy">—</dd>
                            </div>
                            <div class="min-w-0 rounded-lg border border-bank-light bg-bank-bg border-l-2 p-3 sm:col-span-2">
                                <dt class="text-[10px] font-semibold uppercase tracking-[0.14em] text-bank-navy">Keperluan</dt>
                                <dd id="detail-purpose" class="mt-1 whitespace-pre-line break-words text-sm leading-5 text-bank-navy">—</dd>
                            </div>
                        </dl>

                        <div id="detail-actions" class="mt-3 grid grid-cols-3 items-stretch gap-2 border-t border-bank-light pt-3">
                        <form id="detail-check-in-form" method="POST" action="" class="hidden" data-async-action="true">
                            @csrf
                            <button type="submit" class="detail-action-button flex min-h-10 w-full items-center justify-center rounded-lg bg-bank-blue px-2 py-2.5 text-xs font-bold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-indigo-700 hover:shadow-md sm:text-sm">Check-in</button>
                        </form>
                        <form id="detail-wait-form" method="POST" action="" class="hidden" data-async-action="true" data-confirm="Minta tamu menunggu karena orang yang dituju tidak ada atau sedang cuti?" data-confirm-title="Suruh menunggu" data-confirm-action="Ya, lanjutkan" data-confirm-variant="warning">
                            @csrf
                            <button type="submit" class="detail-action-button flex min-h-10 w-full items-center justify-center rounded-lg bg-orange-500 px-2 py-2.5 text-xs font-bold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-orange-600 hover:shadow-md sm:text-sm">Suruh Tunggu</button>
                        </form>
                        <form id="detail-reject-form" method="POST" action="" class="hidden" data-async-action="true" data-confirm="Tolak kunjungan ini? Status tamu akan berubah menjadi ditolak." data-confirm-title="Tolak kunjungan" data-confirm-action="Ya, tolak" data-confirm-variant="danger">
                            @csrf
                            <button type="submit" class="detail-action-button flex min-h-10 w-full items-center justify-center rounded-lg border border-red-200 bg-red-50 px-2 py-2.5 text-xs font-bold text-red-600 shadow-sm transition hover:-translate-y-0.5 hover:bg-red-100 hover:shadow-md sm:text-sm">Tolak</button>
                        </form>
                        <form id="detail-check-out-form" method="POST" action="" class="hidden" data-async-action="true" data-confirm="Lakukan check-out untuk tamu ini?" data-confirm-title="Check-out" data-confirm-action="Ya, check-out" data-confirm-variant="success">
                            @csrf
                            <button type="submit" class="detail-action-button flex min-h-10 w-full items-center justify-center rounded-lg bg-emerald-600 px-2 py-2.5 text-xs font-bold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-emerald-700 hover:shadow-md sm:text-sm">Check-out</button>
                        </form>
                        <span id="detail-no-actions" class="col-span-3 hidden text-xs text-bank-navy">Tidak ada aksi untuk status ini.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
        <style>
            .visit-row-new {
                background: rgba(16, 185, 129, 0.08);
                box-shadow: inset 0 0 0 1px rgba(16, 185, 129, 0.2);
                transition: all 0.35s ease;
            }

            .live-toast {
                position: fixed;
                right: 1.25rem;
                bottom: 1.25rem;
                z-index: 60;
                min-width: 320px;
                max-width: 380px;
                padding: 0.85rem 1rem;
                border-radius: 1rem;
                background: rgba(15, 23, 42, 0.92);
                color: white;
                box-shadow: 0 20px 50px rgba(15, 23, 42, 0.25);
                border: 1px solid rgba(148, 163, 184, 0.3);
                display: flex;
                gap: 0.75rem;
                align-items: flex-start;
                transform: translateY(18px);
                opacity: 0;
                pointer-events: none;
                transition: all 0.25s ease;
            }

            .live-toast.show {
                opacity: 1;
                transform: translateY(0);
                pointer-events: auto;
            }

            .live-toast-icon {
                width: 2rem;
                height: 2rem;
                border-radius: 9999px;
                background: rgba(16, 185, 129, 0.2);
                color: #bbf7d0;
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: 700;
                flex-shrink: 0;
            }

            .live-toast-title {
                font-size: 0.8rem;
                font-weight: 700;
                margin-bottom: 0.15rem;
            }

            .live-toast-message {
                font-size: 0.75rem;
                line-height: 1.35;
                color: rgba(255, 255, 255, 0.82);
            }

            .live-toast-action {
                display: inline-flex;
                align-items: center;
                margin-top: 0.5rem;
                background: rgba(59, 130, 246, 0.2);
                color: #dbeafe;
                border: 1px solid rgba(96, 165, 250, 0.3);
                border-radius: 0.75rem;
                padding: 0.35rem 0.55rem;
                font-size: 0.7rem;
                font-weight: 600;
                text-decoration: none;
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const modal = document.getElementById('photo-modal');
                const modalImage = document.getElementById('photo-modal-image');
                const detailModal = document.getElementById('detail-modal');
                const detailModalImage = document.getElementById('detail-modal-image');
                const detailModalPhotoTrigger = document.getElementById('detail-modal-photo-trigger');
                const detailModalPlaceholder = document.getElementById('detail-modal-placeholder');
                const detailVisitorName = document.getElementById('detail-visitor-name');
                const detailInstitution = document.getElementById('detail-institution');
                const detailPhone = document.getElementById('detail-phone');
                const detailPurpose = document.getElementById('detail-purpose');
                const detailStatus = document.getElementById('detail-status');
                const detailEmployee = document.getElementById('detail-employee');
                const detailVisitType = document.getElementById('detail-visit-type');
                const detailCheckInForm = document.getElementById('detail-check-in-form');
                const detailWaitForm = document.getElementById('detail-wait-form');
                const detailRejectForm = document.getElementById('detail-reject-form');
                const detailCheckOutForm = document.getElementById('detail-check-out-form');
                const detailNoActions = document.getElementById('detail-no-actions');
                const closeButton = document.getElementById('close-photo-modal');
                const closeDetailButton = document.getElementById('close-detail-modal');
                const tableBody = document.querySelector('table tbody');
                const latestVisitsMap = new Map();
                const actionToast = @json(session('visit_action'));
                const lastVisitStates = new Map();
                let previousModalOverflow = null;
                let lastVisitIds = [];
                let hasLoadedVisits = false;
                let actionToastShown = false;
                const syncModalScroll = () => {
                    const hasOpenModal = !modal.classList.contains('hidden') || !detailModal.classList.contains('hidden');
                    if (hasOpenModal && previousModalOverflow === null) {
                        previousModalOverflow = {
                            body: document.body.style.overflow,
                            root: document.documentElement.style.overflow,
                        };
                        document.body.style.overflow = 'hidden';
                        document.documentElement.style.overflow = 'hidden';
                    } else if (!hasOpenModal && previousModalOverflow !== null) {
                        document.body.style.overflow = previousModalOverflow.body;
                        document.documentElement.style.overflow = previousModalOverflow.root;
                        previousModalOverflow = null;
                    }
                };
                const showPhotoModal = (src) => {
                    if (!src) return;
                    modalImage.src = src;
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                    syncModalScroll();
                };
                const hidePhotoModal = () => {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                    modalImage.src = '';
                    syncModalScroll();
                };
                const hideDetailModal = () => {
                    detailModal.classList.add('hidden');
                    detailModal.classList.remove('flex');
                    syncModalScroll();
                };
                const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (character) => ({
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;',
                })[character]);

                const toast = document.createElement('div');
                toast.className = 'live-toast';
                toast.innerHTML = `
                    <div class="live-toast-icon">✓</div>
                    <div>
                        <div class="live-toast-title">Tamu Baru Masuk</div>
                        <div class="live-toast-message">Data kunjungan baru telah ditambahkan.</div>
                        <a href="#" class="live-toast-action">Lihat detail</a>
                    </div>
                `;
                document.body.appendChild(toast);

                const openVisitDetail = (visit) => {
                    if (!visit) return;

                    detailModal.dataset.visitId = String(visit.id);
                    detailModal.dataset.visitStatus = visit.status || '';
                    const photo = visit.photo_url || '';
                    if (photo) detailModalImage.src = photo;
                    else detailModalImage.removeAttribute('src');
                    detailModalPhotoTrigger.classList.toggle('hidden', !photo);
                    detailModalPlaceholder.classList.toggle('hidden', Boolean(photo));
                    detailVisitorName.textContent = visit.visitor_name || '—';
                    detailInstitution.textContent = visit.visitor_institution || '—';
                    document.getElementById('detail-blacklist').hidden = !visit.blacklist_match;
                    document.getElementById('detail-gate-review').hidden = !visit.gate_review_required;
                    detailPhone.textContent = visit.visitor_phone || '—';
                    detailPurpose.textContent = visit.purpose || '—';
                    detailStatus.textContent = statusLabel[visit.status] || visit.status || '—';
                    detailEmployee.textContent = visit.employee_name || '—';
                    detailVisitType.textContent = typeLabel[visit.visit_type] || 'Kunjungan';

                    [detailCheckInForm, detailWaitForm, detailRejectForm, detailCheckOutForm].forEach((form) => {
                        form.classList.add('hidden');
                        form.action = '';
                    });
                    detailNoActions.classList.add('hidden');

                    if (visit.status === 'pending' || visit.status === 'waiting') {
                        detailCheckInForm.action = `{{ url('/visits') }}/${visit.id}/check-in`;
                        detailRejectForm.action = `{{ url('/visits') }}/${visit.id}/reject`;
                        detailCheckInForm.classList.remove('hidden');
                        detailRejectForm.classList.remove('hidden');
                    }

                    if (visit.status === 'pending') {
                        detailWaitForm.action = `{{ url('/visits') }}/${visit.id}/wait`;
                        detailWaitForm.classList.remove('hidden');
                    }

                    if (visit.status === 'active') {
                        detailCheckOutForm.action = `{{ url('/visits') }}/${visit.id}/check-out`;
                        detailCheckOutForm.classList.remove('hidden');
                    }

                    if (['pending', 'waiting', 'active'].indexOf(visit.status) === -1) {
                        detailNoActions.classList.remove('hidden');
                    }

                    detailModal.classList.remove('hidden');
                    detailModal.classList.add('flex');
                    syncModalScroll();
                };

                const showToast = (titleText, messageText, visitId = null, photoUrl = '') => {
                    const title = toast.querySelector('.live-toast-title');
                    const message = toast.querySelector('.live-toast-message');
                    const action = toast.querySelector('.live-toast-action');
                    if (title) title.textContent = titleText || 'Pembaruan Kunjungan';
                    if (message) message.textContent = messageText || 'Data kunjungan telah diperbarui.';
                    if (action) {
                        action.href = '#';
                        action.textContent = 'Lihat detail';
                        action.onclick = (event) => {
                            event.preventDefault();

                            const visit = visitId ? latestVisitsMap.get(String(visitId)) : null;

                            if (visitId) {
                                const row = tableBody.querySelector('tr[data-visit-id="' + visitId + '"]');
                                if (row) {
                                    row.scrollIntoView({ behavior: 'smooth', block: 'center' });
                                    row.classList.add('visit-row-new');
                                    setTimeout(() => row.classList.remove('visit-row-new'), 4000);
                                }
                            }

                            if (visit) {
                                openVisitDetail(visit);
                                return;
                            }

                            if (photoUrl) {
                                showPhotoModal(photoUrl);
                            }
                        };
                    }

                    toast.classList.add('show');
                    clearTimeout(showToast.timeoutId);
                    showToast.timeoutId = setTimeout(() => toast.classList.remove('show'), 5000);
                };

                const notifyVisitEvent = (title = '', message = '', visitId = null, photoUrl = '') => {
                    showToast(title, message, visitId, photoUrl);

                    try {
                        const AudioContext = window.AudioContext || window.webkitAudioContext;
                        if (!AudioContext) return;

                        const context = new AudioContext();
                        const oscillator = context.createOscillator();
                        const gain = context.createGain();

                        oscillator.type = 'sine';
                        oscillator.frequency.value = 780;
                        gain.gain.value = 0.035;

                        oscillator.connect(gain);
                        gain.connect(context.destination);

                        oscillator.start();
                        oscillator.stop(context.currentTime + 0.12);
                    } catch (error) {
                        console.warn('Browser sound notification tidak tersedia:', error);
                    }
                };

                const showActionToast = () => {
                    if (actionToastShown || !actionToast || !actionToast.visitor_name) return;

                    const actionMessages = {
                        'check-in': ['Check-in Berhasil', `${actionToast.visitor_name} telah melakukan check-in.`],
                        'check-out': ['Check-out Berhasil', `${actionToast.visitor_name} telah melakukan checkout.`],
                        waiting: ['Tamu Menunggu', `${actionToast.visitor_name} diminta untuk menunggu.`],
                        rejected: ['Kunjungan Ditolak', `${actionToast.visitor_name} kunjungannya telah ditolak.`],
                    };
                    const actionMessage = actionMessages[actionToast.type] || ['Status Diperbarui', `${actionToast.visitor_name} status kunjungannya telah diperbarui.`];
                    const visit = actionToast.visit_id ? latestVisitsMap.get(String(actionToast.visit_id)) : null;

                    notifyVisitEvent(actionMessage[0], actionMessage[1], actionToast.visit_id || null, visit ? visit.photo_url : '');
                    actionToastShown = true;
                };

                const statusLabel = {
                    pending: 'Belum Verifikasi',
                    waiting: 'Disuruh Menunggu',
                    active: 'Di Dalam',
                    completed: 'Selesai',
                    rejected: 'Ditolak',
                };

                const openVisitStatusLabel = {
                    pending: 'Belum direspons',
                    waiting: 'Sudah direspons · menunggu',
                    active: 'Sudah check-in · belum check-out',
                };
                const unresolvedStatuses = ['pending', 'waiting', 'active'];

                const updateOpenVisitQueue = (visitId, previousStatus, nextStatus) => {
                    const wasUnresolved = unresolvedStatuses.includes(previousStatus);
                    const isUnresolved = unresolvedStatuses.includes(nextStatus);
                    const queueTotal = document.getElementById('open-visit-total');

                    if (previousStatus !== nextStatus) {
                        const adjustCount = (status, amount) => {
                            const count = document.querySelector(`[data-open-status-count="${status}"]`);
                            if (!count) return;

                            const nextCount = Math.max(0, Number(count.dataset.count || 0) + amount);
                            count.dataset.count = String(nextCount);
                            count.textContent = nextCount.toLocaleString('id-ID');
                        };

                        if (wasUnresolved) adjustCount(previousStatus, -1);
                        if (isUnresolved) adjustCount(nextStatus, 1);

                        if (queueTotal && wasUnresolved !== isUnresolved) {
                            const nextTotal = Math.max(0, Number(queueTotal.dataset.count || 0) + (isUnresolved ? 1 : -1));
                            queueTotal.dataset.count = String(nextTotal);
                            queueTotal.textContent = nextTotal.toLocaleString('id-ID');
                        }
                    }

                    const row = Array.from(document.querySelectorAll('[data-open-visit-id]'))
                        .find((item) => item.dataset.openVisitId === String(visitId));
                    if (row && isUnresolved) {
                        row.dataset.openStatus = nextStatus;
                        const label = row.querySelector('[data-open-status-label]');
                        if (label) label.textContent = openVisitStatusLabel[nextStatus] || nextStatus;
                    } else if (row) {
                        row.remove();
                    }

                    const list = document.getElementById('open-visit-list');
                    if (list && !list.querySelector('[data-open-visit-id]')) {
                        let empty = document.getElementById('open-visit-empty');
                        if (!empty || !list.contains(empty)) {
                            empty = document.createElement('li');
                            empty.id = 'open-visit-empty';
                            empty.className = 'px-5 py-8 text-center text-sm text-bank-navy sm:px-6';
                            list.appendChild(empty);
                        }

                        if (Number(queueTotal?.dataset.count || 0) === 0) {
                            empty.textContent = 'Semua kunjungan sudah selesai atau ditolak.';
                        } else {
                            empty.textContent = 'Antrean halaman ini berubah. Muat ulang dashboard untuk melihat antrean berikutnya.';
                        }
                    }
                };

                const typeLabel = {
                    meet: 'Kunjungan',
                    deliver: 'Pengantaran Surat',
                    meeting_invitation: 'Undangan Rapat / Kegiatan',
                };

                const prefLabel = {
                    hand_in: 'Diantar langsung ke yang dituju',
                    leave: 'Dititipkan ke resepsionis',
                };

                const renderVisitRow = (visit, index) => {
                    const photoCell = visit.photo_url
                        ? `<button type="button" data-photo="${escapeHtml(visit.photo_url)}" class="photo-preview inline-flex h-12 w-12 items-center justify-center overflow-hidden rounded-lg border border-bank-light bg-bank-light/30 shadow-sm hover:shadow-md transition" aria-label="Lihat foto tamu"><img src="${escapeHtml(visit.photo_url)}" alt="Foto tamu" loading="lazy" decoding="async" class="h-full w-full object-cover"></button>`
                        : `<div class="flex h-12 w-12 items-center justify-center rounded-lg border border-dashed border-bank-light bg-bank-bg text-bank-navy text-xs">Foto</div>`;

                    const typeCell = visit.visit_type === 'deliver'
                        ? `<div>${typeLabel[visit.visit_type] ?? 'Kunjungan'}</div><div class="text-[11px] text-bank-navy mt-0.5">${prefLabel[visit.delivery_pref] ?? ''}</div>${visit.received_by_name ? '<div class="text-[11px] text-emerald-600 font-medium mt-0.5">Diterima oleh: ' + escapeHtml(visit.received_by_name) + '</div>' : ''}`
                        : `<div>${typeLabel[visit.visit_type] ?? 'Kunjungan'}</div>`;

                    const statusBadge = `<span class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700">${statusLabel[visit.status] ?? visit.status}</span>`;

                    const waDigits = (visit.visitor_phone || '').replace(/[^0-9]/g, '');
                    const waMessage = `Salam, kami dari PT Pelindo Regional 1 Dumai. Terkait kunjungan Anda ke ${visit.employee_name}: ${visit.status_note || 'status kunjungan Anda saat ini adalah ' + (statusLabel[visit.status] ?? visit.status) + '.'}`;
                    const waBadge = waDigits
                        ? `<a href="https://wa.me/${waDigits}?text=${encodeURIComponent(waMessage)}" target="_blank" class="rounded-lg bg-green-100 px-3 py-1.5 text-xs font-medium text-green-700 hover:bg-green-200">WA</a>`
                        : '';

                    return `
                        <tr data-visit-id="${visit.id}" class="hover:bg-bank-bg/60 align-top">
                            <td class="px-4 py-3 text-bank-navy text-center font-medium">${index}</td>
                            <td class="px-4 sm:px-5 py-3">
                                <div class="font-medium text-bank-navy">${escapeHtml(visit.visitor_name)}</div>
                                <div class="text-xs text-bank-navy">${escapeHtml(visit.visitor_institution)}</div>
                                ${visit.blacklist_match ? document.getElementById('blacklist-badge-template').innerHTML : ''}
                                ${visit.gate_review_required ? document.getElementById('gate-review-badge-template').innerHTML : ''}
                                <div class="text-xs text-bank-navy">${escapeHtml(visit.visitor_phone)}</div>
                                <div class="text-xs text-bank-navy mt-1">ke: <span class="font-medium">${escapeHtml(visit.employee_name)}</span></div>
                            </td>
                            <td class="px-4 py-3">${photoCell}</td>
                            <td class="px-4 py-3 text-bank-navy">${typeCell}</td>
                            <td class="px-4 py-3 text-bank-navy hidden sm:table-cell whitespace-nowrap">${visit.created_at}</td>
                            <td class="px-4 py-3">${statusBadge}</td>
                            <td class="px-4 py-3 text-bank-navy hidden md:table-cell max-w-[240px]">
                                <div class="truncate" title="${escapeHtml(visit.purpose)}">${escapeHtml(visit.purpose)}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap justify-center gap-1.5">
                                    <button type="button" data-visit-id="${visit.id}" class="detail-visit-btn rounded-lg bg-sky-100 px-3 py-1.5 text-xs font-medium text-sky-700 hover:bg-sky-200">Detail</button>
                                    <a href="/badge/${escapeHtml(visit.qr_code_token || '')}" target="_blank" class="rounded-lg bg-bank-light px-3 py-1.5 text-xs font-medium text-bank-navy hover:bg-bank-light/70">Badge QR</a>
                                    ${waBadge}
                                </div>
                            </td>
                        </tr>
                    `;
                };

                document.addEventListener('click', (event) => {
                    if (!(event.target instanceof Element)) return;

                    if (event.target.closest('#detail-modal-photo-trigger') && detailModalImage?.getAttribute('src')) {
                        showPhotoModal(detailModalImage.src);
                        return;
                    }

                    const photoButton = event.target.closest('.photo-preview');
                    if (photoButton && tableBody?.contains(photoButton)) {
                        const src = photoButton.dataset.photo;
                        if (!src) return;
                        showPhotoModal(src);
                        return;
                    }

                    const detailButton = event.target.closest('.detail-visit-btn');
                    const isQueueButton = Boolean(detailButton?.closest('#open-visit-list'));
                    const isTableButton = Boolean(detailButton && tableBody?.contains(detailButton));
                    if (!detailButton || (!isQueueButton && !isTableButton)) return;

                    const visitId = detailButton.dataset.visitId;
                    const visit = latestVisitsMap.get(String(visitId)) || {
                        id: visitId,
                        visitor_name: detailButton.dataset.visitorName,
                        visitor_institution: detailButton.dataset.visitorInstitution,
                        blacklist_match: detailButton.dataset.blacklistMatch === '1',
                        gate_review_required: detailButton.dataset.gateReviewRequired === '1',
                        visitor_phone: detailButton.dataset.visitorPhone,
                        purpose: detailButton.dataset.purpose,
                        status: detailButton.dataset.status,
                        employee_name: detailButton.dataset.employeeName,
                        visit_type: detailButton.dataset.visitType,
                        photo_url: detailButton.dataset.photoUrl,
                    };
                    if (visit) openVisitDetail(visit);
                });

                document.addEventListener('submit', async (event) => {
                    const form = event.target;
                    if (!(form instanceof HTMLFormElement) || form.dataset.asyncAction !== 'true') return;

                    event.preventDefault();
                    if (form.dataset.submitting === 'true') return;

                    if (form.dataset.confirm && window.BukuTamuDialog) {
                        const confirmed = await window.BukuTamuDialog.confirm({
                            title: form.dataset.confirmTitle || 'Konfirmasi',
                            description: form.dataset.confirm,
                            confirmText: form.dataset.confirmAction || 'Ya, lanjutkan',
                            variant: form.dataset.confirmVariant || 'default',
                        });
                        if (!confirmed) return;
                    }

                    const button = form.querySelector('button[type="submit"]');
                    const originalText = button?.textContent;
                    form.dataset.submitting = 'true';
                    if (button) {
                        button.disabled = true;
                        button.setAttribute('aria-busy', 'true');
                        button.textContent = 'Memproses...';
                    }

                    try {
                        const response = await fetch(form.action, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                            body: new FormData(form),
                        });
                        const result = await response.json().catch(() => ({}));

                        if (!response.ok) {
                            throw new Error(result.message || `Status tamu gagal diperbarui (HTTP ${response.status}).`);
                        }

                        if (result.visit_id && result.status) {
                            lastVisitStates.set(String(result.visit_id), result.status);
                            updateOpenVisitQueue(
                                result.visit_id,
                                detailModal?.dataset.visitStatus || '',
                                result.status
                            );
                            if (detailModal?.dataset.visitId === String(result.visit_id)) {
                                detailModal.dataset.visitStatus = result.status;
                            }
                        }

                        if (detailModal && !detailModal.classList.contains('hidden')) {
                            hideDetailModal();
                        }

                        if (window.BukuTamuToast) {
                            window.BukuTamuToast.show({
                                title: 'Status diperbarui',
                                description: result.message,
                                variant: 'success',
                            });
                        }

                        await loadLatestVisits(true);
                    } catch (error) {
                        const statusBanner = document.getElementById('operator-connection-status');
                        if (statusBanner) {
                            statusBanner.textContent = !navigator.onLine
                                ? 'Koneksi internet terputus. Status tamu tidak diperbarui.'
                                : 'Server/database tidak merespons. Jika aksi baru saja dikirim, periksa status tamu sebelum mengulang.';
                            statusBanner.classList.remove('hidden');
                        }
                        if (window.BukuTamuToast) {
                            window.BukuTamuToast.show({
                                title: 'Gagal memperbarui status',
                                description: error.message || 'Koneksi bermasalah. Periksa status tamu sebelum mengulang aksi.',
                                variant: 'error',
                            });
                        }
                    } finally {
                        form.dataset.submitting = 'false';
                        if (button) {
                            button.disabled = false;
                            button.removeAttribute('aria-busy');
                            button.textContent = originalText;
                        }
                    }
                });

                const loadLatestVisits = async (isBackground = false) => {
                    // Jangan menumpuk request: lewati jika request sebelumnya belum selesai.
                    if (loadLatestVisits.running) return;
                    loadLatestVisits.running = true;
                    try {
                        // Kirim filter aktif (search & tanggal) ke endpoint polling,
                        // supaya hasil filter tidak tertimpa data default.
                        const url = new URL('{{ route('dashboard.latest') }}', window.location.origin);
                        const params = new URLSearchParams(window.location.search);
                        const searchValue = params.get('search');
                        const dayValue = params.get('day');
                        if (searchValue) url.searchParams.set('search', searchValue);
                        if (dayValue) url.searchParams.set('day', dayValue);
                        const pageValue = params.get('page');
                        if (pageValue) url.searchParams.set('page', pageValue);

                        const controller = new AbortController();
                        const timeoutId = setTimeout(() => controller.abort(), 5000);
                        const response = await fetch(url.toString(), { headers: { 'X-Requested-With': 'XMLHttpRequest' }, signal: controller.signal });
                        clearTimeout(timeoutId);
                        if (!response.ok) {
                            const statusBanner = document.getElementById('operator-connection-status');
                            if (statusBanner && response.status >= 500) {
                                statusBanner.textContent = 'Server/database tidak tersedia. Data dashboard mungkin belum terbaru.';
                                statusBanner.classList.remove('hidden');
                            }
                            return;
                        }

                        const data = await response.json();
                        if (data.blacklist_alerts > 0) {
                            window.BukuTamuToast?.show({
                                title: 'Peringatan daftar hitam',
                                description: `${data.blacklist_alerts} pendaftaran kunjungan cocok dengan daftar hitam. Periksa daftar kunjungan.`,
                                variant: 'danger',
                                duration: 6500,
                            });
                        }
                        if (!data.visits || !tableBody) return;
                        document.getElementById('operator-connection-status')?.classList.add('hidden');

                        const totalEl = document.getElementById('visit-total');
                        if (totalEl && typeof data.total !== 'undefined') {
                            totalEl.textContent = data.total;
                        }
                        if (data.counts) {
                            Object.entries(data.counts).forEach(([status, count]) => {
                                const countElement = document.getElementById(`status-count-${status}`);
                                if (countElement) countElement.textContent = count;
                            });
                        }

                        const currentIds = data.visits.map((visit) => String(visit.id));
                        const newVisits = data.visits.filter((visit) => !lastVisitIds.includes(String(visit.id)));
                        const changedVisits = data.visits.filter((visit) => {
                            const previousStatus = lastVisitStates.get(String(visit.id));
                            return previousStatus && previousStatus !== visit.status;
                        });

                        latestVisitsMap.clear();
                        data.visits.forEach((visit) => {
                            latestVisitsMap.set(String(visit.id), visit);
                            lastVisitStates.set(String(visit.id), visit.status);
                        });

                        document.getElementById('visit-table-header').hidden = data.visits.length === 0;
                        tableBody.innerHTML = data.visits.length
                            ? data.visits.map((visit, index) => renderVisitRow(visit, index + 1)).join('')
                            : '<tr><td colspan="8" class="px-5 py-10 text-center text-bank-navy">Belum ada tamu pada tanggal yang dipilih.</td></tr>';
                        showActionToast();

                        if (hasLoadedVisits && newVisits.length > 0) {
                            const newestVisit = newVisits[0];

                            newVisits.forEach((visit) => {
                                const row = tableBody.querySelector('tr[data-visit-id="' + visit.id + '"]');
                                if (!row) return;

                                row.classList.add('visit-row-new');
                                setTimeout(() => row.classList.remove('visit-row-new'), 6000);
                            });

                            notifyVisitEvent('Tamu Baru Masuk', `${newestVisit.visitor_name} telah mendaftar kunjungan.`, newestVisit.id, newestVisit.photo_url);
                        } else if (hasLoadedVisits && changedVisits.length > 0) {
                            const changedVisit = changedVisits[0];
                            const eventMessages = {
                                active: 'telah melakukan check-in.',
                                completed: 'telah melakukan checkout.',
                                waiting: 'diminta untuk menunggu.',
                                rejected: 'kunjungannya telah ditolak.',
                            };
                            const message = eventMessages[changedVisit.status] || 'status kunjungannya telah diperbarui.';
                            notifyVisitEvent('Status Kunjungan Diperbarui', `${changedVisit.visitor_name} ${message}`, changedVisit.id, changedVisit.photo_url);
                        }

                        lastVisitIds = currentIds;
                        hasLoadedVisits = true;
                    } catch (error) {
                        if (error?.name !== 'AbortError') {
                            const statusBanner = document.getElementById('operator-connection-status');
                            if (statusBanner) {
                                statusBanner.textContent = !navigator.onLine
                                    ? 'Koneksi internet terputus. Data dashboard yang terlihat mungkin sudah lama.'
                                    : 'Server/database tidak merespons. Data dashboard yang terlihat mungkin sudah lama.';
                                statusBanner.classList.remove('hidden');
                            }
                        }
                    } finally {
                        loadLatestVisits.running = false;
                    }
                };

                closeButton.addEventListener('click', hidePhotoModal);
                closeDetailButton.addEventListener('click', hideDetailModal);
                modal.addEventListener('click', function (event) {
                    if (event.target === modal) {
                        hidePhotoModal();
                    }
                });
                detailModal.addEventListener('click', function (event) {
                    if (event.target === detailModal) {
                        hideDetailModal();
                    }
                });
                document.addEventListener('keydown', function (event) {
                    if (event.key !== 'Escape') return;
                    if (!modal.classList.contains('hidden')) {
                        hidePhotoModal();
                        event.preventDefault();
                    } else if (!detailModal.classList.contains('hidden')) {
                        hideDetailModal();
                        event.preventDefault();
                    }
                });

                loadLatestVisits();
                let pollTimer = setInterval(() => {
                    // Hemat resource: pause polling saat tab tidak terlihat.
                    if (document.visibilityState === 'visible') loadLatestVisits(true);
                }, 8000);
                document.addEventListener('visibilitychange', () => {
                    if (document.visibilityState === 'visible') loadLatestVisits(true);
                });
            });
        </script>
    @endpush
@endsection
