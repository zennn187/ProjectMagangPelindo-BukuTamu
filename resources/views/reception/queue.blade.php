@extends('layouts.operator')

@section('title', 'Antrean Buku Tamu — Buku Tamu Digital')
@section('page_title', 'Antrean Buku Tamu')

@section('content')
    @php
        $blacklistNames = auth()->user()->isAdmin() ? \App\Models\Blacklist::names() : [];
    @endphp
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
        $openVisitStatusLabel = [
            'pending' => 'Belum direspons',
            'waiting' => 'Sudah direspons · menunggu',
            'active' => 'Sudah check-in · belum check-out',
        ];
    @endphp

    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-slate-600">Kelola antrean kunjungan yang belum selesai dan pantau riwayat selesai atau ditolak.</p>
    </div>

    {{-- Card 1: Antrean Belum Selesai --}}
    <section id="open-visits" class="mb-6 overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-bank-light/70" aria-labelledby="open-visits-heading">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-bank-light px-5 py-4 max-sm:px-3 max-sm:py-3 sm:px-6">
            <div>
                <h2 id="open-visits-heading" class="text-base font-semibold text-bank-navy">Antrean Buku Tamu Belum Selesai</h2>
                <p class="mt-0.5 text-xs text-slate-600">Semua tanggal · tetap tercatat sampai kunjungan selesai atau ditolak.</p>
            </div>
            <span class="text-xs font-medium text-slate-600">{{ $openVisitCounts['total'] }} belum selesai</span>
        </div>

        <div class="grid grid-cols-3 gap-2 max-sm:gap-1.5 max-sm:px-3 max-sm:py-2 border-b border-bank-light px-4 py-3 sm:gap-3 sm:px-6 sm:py-4">
            <div class="min-w-0 rounded-2xl bg-bank-bg px-2 py-2.5 max-sm:rounded-xl max-sm:py-2 sm:px-4 sm:py-3">
                <p class="text-[10px] leading-tight text-slate-600 max-sm:min-h-[2lh] sm:text-xs">Belum direspons</p>
                <p class="mt-1 text-lg font-bold text-bank-navy max-sm:break-words max-sm:leading-none max-sm:tabular-nums sm:text-xl">{{ $openVisitCounts['pending'] }}</p>
            </div>
            <div class="min-w-0 rounded-2xl bg-bank-bg px-2 py-2.5 max-sm:rounded-xl max-sm:py-2 sm:px-4 sm:py-3">
                <p class="text-[10px] leading-tight text-slate-600 max-sm:min-h-[2lh] sm:text-xs">Menunggu</p>
                <p class="mt-1 text-lg font-bold text-bank-navy max-sm:break-words max-sm:leading-none max-sm:tabular-nums sm:text-xl">{{ $openVisitCounts['waiting'] }}</p>
            </div>
            <div class="min-w-0 rounded-2xl bg-bank-bg px-2 py-2.5 max-sm:rounded-xl max-sm:py-2 sm:px-4 sm:py-3">
                <p class="text-[10px] leading-tight text-slate-600 max-sm:min-h-[2lh] sm:text-xs">Sedang di dalam</p>
                <p class="mt-1 text-lg font-bold text-bank-navy max-sm:break-words max-sm:leading-none max-sm:tabular-nums sm:text-xl">{{ $openVisitCounts['active'] }}</p>
            </div>
        </div>

        <div class="border-b border-bank-light px-5 py-4 max-sm:px-3 max-sm:py-3 sm:px-6">
            <form method="GET" action="{{ route('visits.queue') }}" class="grid grid-cols-2 items-end gap-3 max-sm:gap-2 lg:flex lg:items-end sm:max-lg:items-stretch">
                <input type="hidden" name="history_search" value="{{ $historySearch }}">
                <input type="hidden" name="history_status" value="{{ $historyStatus }}">
                <input type="hidden" name="history_day" value="{{ $historyDay }}">
                <div class="col-span-2 min-w-0 lg:flex-1">
                    <label for="open-search" class="mb-1 block text-xs font-medium uppercase tracking-wide text-slate-600">Cari Antrean</label>
                    <input id="open-search" type="text" name="open_search" value="{{ $openSearch }}" placeholder="Cari nama, instansi, atau pegawai..." class="soft-search">
                </div>
                <div class="min-w-0 lg:w-56">
                    <label for="open-status" class="mb-1 block text-xs font-medium uppercase tracking-wide text-slate-600">Status</label>
                    <x-combobox
                        id="open-status"
                        name="open_status"
                        :value="$openStatus"
                        placeholder="Semua status aktif"
                        search-placeholder="Cari status..."
                        :options="[
                            ['value' => '', 'label' => 'Semua status aktif'],
                            ['value' => 'pending', 'label' => 'Belum Verifikasi'],
                            ['value' => 'waiting', 'label' => 'Disuruh Menunggu'],
                            ['value' => 'active', 'label' => 'Di Dalam'],
                        ]"
                    />
                </div>
                <div class="flex min-w-0 items-end gap-2">
                    <button type="submit" class="min-h-11 flex-1 rounded-xl bg-bank-blue px-2 text-xs font-medium text-white hover:bg-indigo-700 sm:px-3 sm:text-sm lg:min-h-0 lg:flex-none lg:px-4 lg:py-2.5">Filter</button>
                    <a href="{{ route('visits.queue', array_filter(['history_search' => $historySearch, 'history_status' => $historyStatus, 'history_day' => $historyDay])) }}" class="inline-flex min-h-11 flex-1 items-center justify-center rounded-xl bg-bank-light px-2 text-xs font-medium text-bank-navy hover:bg-bank-light/80 sm:px-3 sm:text-sm lg:min-h-0 lg:flex-none lg:px-4 lg:py-2.5">Reset</a>
                </div>
            </form>
        </div>

        <ul id="open-visit-list" class="divide-y divide-bank-light">
            @forelse($openVisits as $openVisit)
                @php
                    $openPhotoUrl = ($openVisit->photo_exists || ($openVisit->photo_path && Storage::disk('public')->exists($openVisit->photo_path)))
                        ? route('visits.photo', ['visit' => $openVisit], false)
                        : '';
                @endphp
                <li class="grid grid-cols-[minmax(0,1fr)_auto] items-center gap-x-3 gap-y-1 px-4 py-3 sm:flex sm:flex-wrap sm:justify-between sm:gap-3 sm:px-6 sm:py-4">
                    <div class="min-w-0 sm:flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="truncate text-sm font-semibold text-bank-navy">{{ $openVisit->visitor_name }}</p>
                            <span class="rounded-full bg-bank-bg px-2.5 py-1 text-[11px] font-medium text-bank-navy">
                                {{ $openVisitStatusLabel[$openVisit->status] ?? $openVisit->status }}
                            </span>
                        </div>
                        <p class="mt-1 truncate text-[11px] leading-tight text-slate-600 sm:text-xs">
                            {{ $openVisit->visitor_institution ?: 'Instansi tidak dicantumkan' }}
                            @if (\App\Models\Blacklist::matches($blacklistNames, $openVisit->visitor_name, $openVisit->visitor_institution)) <x-blacklist-badge /> @endif
                            @if (in_array($openVisit->status, [\App\Models\Visit::STATUS_PENDING, \App\Models\Visit::STATUS_WAITING], true) && $openVisit->gate_review_exists) <x-gate-review-badge /> @endif
                            · ke {{ $openVisit->employee->name ?? '—' }}
                        </p>
                        <p class="mt-1 break-words text-[11px] leading-tight text-slate-600 sm:text-xs">
                            Masuk {{ $openVisit->created_at->format('d M Y, H:i') }}
                            · {{ $openVisit->purpose }}
                        </p>
                    </div>
                    <button
                        type="button"
                        data-visit-id="{{ $openVisit->id }}"
                        data-visitor-name="{{ $openVisit->visitor_name }}"
                        data-visitor-institution="{{ $openVisit->visitor_institution }}"
                        data-blacklist-match="{{ \App\Models\Blacklist::matches($blacklistNames, $openVisit->visitor_name, $openVisit->visitor_institution) ? 1 : 0 }}"
                        data-gate-review-required="{{ in_array($openVisit->status, [\App\Models\Visit::STATUS_PENDING, \App\Models\Visit::STATUS_WAITING], true) && $openVisit->gate_review_exists ? 1 : 0 }}"
                        data-visitor-phone="{{ $openVisit->visitor_phone }}"
                        data-purpose="{{ $openVisit->purpose }}"
                        data-status="{{ $openVisit->status }}"
                        data-employee-name="{{ $openVisit->employee->name ?? '—' }}"
                        data-visit-type="{{ $openVisit->visit_type }}"
                        data-photo-url="{{ $openPhotoUrl }}"
                        class="detail-visit-btn inline-flex min-h-11 items-center justify-center rounded-xl bg-bank-blue px-3 py-2 text-[11px] font-semibold text-white hover:bg-indigo-700 sm:min-h-10 sm:px-4 sm:text-xs"
                    >Detail &amp; proses</button>
                </li>
            @empty
                <li class="px-5 py-8 text-center text-sm text-slate-600 sm:px-6">
                    Tidak ada antrean buku tamu yang belum selesai.
                </li>
            @endforelse
        </ul>

        @if($openVisits->hasPages())
            <div class="border-t border-bank-light px-4 py-3 sm:px-6 sm:py-4">
                {{ $openVisits->links('vendor.pagination.queue-bubbles') }}
            </div>
        @endif
    </section>

    {{-- Card 2: Riwayat Kunjungan (Selesai & Ditolak) --}}
    <section id="history-visits" class="overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-bank-light/70" aria-labelledby="history-visits-heading">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-bank-light px-5 py-4 max-sm:px-3 max-sm:py-3 sm:px-6">
            <div>
                <h2 id="history-visits-heading" class="text-base font-semibold text-bank-navy">Riwayat Kunjungan (Selesai &amp; Ditolak)</h2>
                <p class="mt-0.5 text-xs text-slate-600">Data kunjungan yang telah selesai atau ditolak (hanya baca).</p>
            </div>
            <span class="text-xs font-medium text-slate-600">{{ $historyVisits->total() }} riwayat</span>
        </div>

        <div class="border-b border-bank-light px-5 py-4 max-sm:px-3 max-sm:py-3 sm:px-6">
            <form method="GET" action="{{ route('visits.queue') }}" class="grid grid-cols-2 items-end gap-3 max-sm:gap-2 lg:flex lg:items-end sm:max-lg:items-stretch">
                <input type="hidden" name="open_search" value="{{ $openSearch }}">
                <input type="hidden" name="open_status" value="{{ $openStatus }}">
                <div class="col-span-2 min-w-0 lg:flex-1">
                    <label for="history-search" class="mb-1 block text-xs font-medium uppercase tracking-wide text-slate-600">Cari Riwayat</label>
                    <input id="history-search" type="text" name="history_search" value="{{ $historySearch }}" placeholder="Cari nama, instansi, atau pegawai..." class="soft-search">
                </div>
                <div class="min-w-0 lg:w-48">
                    <label for="history-status" class="mb-1 block text-xs font-medium uppercase tracking-wide text-slate-600">Status</label>
                    <x-combobox
                        id="history-status"
                        name="history_status"
                        :value="$historyStatus"
                        placeholder="Selesai & Ditolak"
                        search-placeholder="Cari status..."
                        :options="[
                            ['value' => '', 'label' => 'Selesai & Ditolak'],
                            ['value' => 'completed', 'label' => 'Selesai'],
                            ['value' => 'rejected', 'label' => 'Ditolak'],
                        ]"
                    />
                </div>
                <div class="min-w-0 lg:w-48">
                    <label for="history-day" class="mb-1 block text-xs font-medium uppercase tracking-wide text-slate-600">Tanggal</label>
                    <input id="history-day" type="date" name="history_day" value="{{ $historyDay }}" class="soft-date max-sm:min-w-0 max-sm:px-1.5">
                </div>
                <div class="col-span-2 flex justify-end gap-2 lg:col-span-1">
                    <button type="submit" class="min-h-11 rounded-xl bg-bank-blue px-4 text-xs font-medium text-white hover:bg-indigo-700 sm:text-sm lg:min-h-0 lg:py-2.5">Filter</button>
                    <a href="{{ route('visits.queue', array_filter(['open_search' => $openSearch, 'open_status' => $openStatus])) }}" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-bank-light px-4 text-xs font-medium text-bank-navy hover:bg-bank-light/80 sm:text-sm lg:min-h-0 lg:py-2.5">Reset</a>
                </div>
            </form>
        </div>

        <ul id="history-visit-list" class="divide-y divide-bank-light">
            @forelse($historyVisits as $historyVisit)
                @php
                    $historyPhotoUrl = ($historyVisit->photo_exists || ($historyVisit->photo_path && Storage::disk('public')->exists($historyVisit->photo_path)))
                        ? route('visits.photo', ['visit' => $historyVisit], false)
                        : '';
                @endphp
                <li class="grid grid-cols-[minmax(0,1fr)_auto] items-center gap-x-3 gap-y-1 px-4 py-3 sm:flex sm:flex-wrap sm:justify-between sm:gap-3 sm:px-6 sm:py-4">
                    <div class="min-w-0 sm:flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="truncate text-sm font-semibold text-bank-navy">{{ $historyVisit->visitor_name }}</p>
                            <span class="rounded-full bg-bank-bg px-2.5 py-1 text-[11px] font-medium text-bank-navy">
                                {{ $statusLabel[$historyVisit->status] ?? $historyVisit->status }}
                            </span>
                        </div>
                        <p class="mt-1 truncate text-[11px] leading-tight text-slate-600 sm:text-xs">
                            {{ $historyVisit->visitor_institution ?: 'Instansi tidak dicantumkan' }}
                            @if (\App\Models\Blacklist::matches($blacklistNames, $historyVisit->visitor_name, $historyVisit->visitor_institution)) <x-blacklist-badge /> @endif
                            · ke {{ $historyVisit->employee->name ?? '—' }}
                        </p>
                        <p class="mt-1 break-words text-[11px] leading-tight text-slate-600 sm:text-xs">
                            {{ $historyVisit->created_at->format('d M Y, H:i') }}
                            · {{ $historyVisit->purpose }}
                        </p>
                    </div>
                    <button
                        type="button"
                        data-visit-id="{{ $historyVisit->id }}"
                        data-visitor-name="{{ $historyVisit->visitor_name }}"
                        data-visitor-institution="{{ $historyVisit->visitor_institution }}"
                        data-blacklist-match="{{ \App\Models\Blacklist::matches($blacklistNames, $historyVisit->visitor_name, $historyVisit->visitor_institution) ? 1 : 0 }}"
                        data-visitor-phone="{{ $historyVisit->visitor_phone }}"
                        data-purpose="{{ $historyVisit->purpose }}"
                        data-status="{{ $historyVisit->status }}"
                        data-employee-name="{{ $historyVisit->employee->name ?? '—' }}"
                        data-visit-type="{{ $historyVisit->visit_type }}"
                        data-photo-url="{{ $historyPhotoUrl }}"
                        class="detail-visit-btn inline-flex min-h-11 items-center justify-center rounded-xl bg-bank-light px-3 py-2 text-[11px] font-semibold text-bank-navy hover:bg-bank-light/80 sm:min-h-10 sm:px-4 sm:text-xs"
                    >Detail</button>
                </li>
            @empty
                <li class="px-5 py-8 text-center text-sm text-slate-600 sm:px-6">
                    Belum ada riwayat kunjungan selesai atau ditolak.
                </li>
            @endforelse
        </ul>

        @if($historyVisits->hasPages())
            <div class="border-t border-bank-light px-4 py-3 sm:px-6 sm:py-4">
                {{ $historyVisits->links('vendor.pagination.queue-bubbles') }}
            </div>
        @endif
    </section>

    {{-- Modal Preview Foto --}}
    <div id="photo-modal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-950/80 p-4 backdrop-blur-md" role="dialog" aria-modal="true" aria-label="Pratinjau foto tamu">
        <div class="photo-modal-card relative w-full max-w-4xl rounded-[24px] border border-white/20 bg-white/10 p-2 shadow-[0_30px_90px_rgba(2,6,23,0.55)] backdrop-blur-xl">
            <button type="button" class="glass-modal-close inline-flex h-10 w-10 items-center justify-center rounded-full text-xl font-light text-white transition hover:scale-105 focus:outline-none focus:ring-4 focus:ring-white/30" id="close-photo-modal" aria-label="Tutup foto">✕</button>
            <div class="photo-modal-frame overflow-hidden rounded-[18px] border border-white/25 bg-slate-950/30 p-1 shadow-inner">
                <img id="photo-modal-image" src="" alt="Foto tamu besar" class="block max-h-[78vh] w-full rounded-[14px] object-contain bg-slate-100">
            </div>
        </div>
    </div>

    {{-- Modal Detail Tamu --}}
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
                            <p id="detail-employee" class="mt-1 text-sm text-bank-gray">Bertemu dengan —</p>
                        </div>

                        <dl class="mt-3 grid gap-2 sm:grid-cols-2">
                            <div class="min-w-0 rounded-lg border border-bank-light bg-bank-bg p-3">
                                <dt class="text-[10px] font-semibold uppercase tracking-[0.14em] text-bank-gray">Instansi</dt>
                                <dd id="detail-institution" class="mt-1 break-words text-sm font-semibold text-bank-navy">—</dd>
                                <dd id="detail-blacklist" hidden><x-blacklist-badge /></dd>
                                <dd id="detail-gate-review" hidden><x-gate-review-badge /></dd>
                            </div>
                            <div class="min-w-0 rounded-lg border border-bank-light bg-bank-bg p-3">
                                <dt class="text-[10px] font-semibold uppercase tracking-[0.14em] text-bank-gray">Telepon</dt>
                                <dd id="detail-phone" class="mt-1 break-words text-sm font-semibold text-bank-navy">—</dd>
                            </div>
                            <div class="min-w-0 rounded-lg border border-bank-light bg-bank-bg border-l-2 p-3 sm:col-span-2">
                                <dt class="text-[10px] font-semibold uppercase tracking-[0.14em] text-bank-gray">Keperluan</dt>
                                <dd id="detail-purpose" class="mt-1 whitespace-pre-line break-words text-sm leading-5 text-bank-navy">—</dd>
                            </div>
                        </dl>

                        <div id="detail-actions" class="mt-3 grid grid-cols-3 items-stretch gap-2 border-t border-bank-light pt-3">
                            <form id="detail-check-in-form" method="POST" action="" class="hidden" data-async-action="true">
                                @csrf
                                <button type="submit" class="detail-action-button inline-flex h-full min-h-[42px] w-full items-center justify-center rounded-xl bg-bank-blue px-3 py-2 text-center text-xs font-semibold text-white hover:bg-indigo-700">Check-in</button>
                            </form>
                            <form id="detail-wait-form" method="POST" action="" class="hidden" data-async-action="true" data-confirm="Minta tamu menunggu karena orang yang dituju tidak ada atau sedang cuti?" data-confirm-title="Suruh menunggu" data-confirm-action="Ya, lanjutkan" data-confirm-variant="warning">
                                @csrf
                                <button type="submit" class="detail-action-button inline-flex h-full min-h-[42px] w-full items-center justify-center rounded-xl bg-amber-500 px-3 py-2 text-center text-xs font-semibold text-white hover:bg-amber-600">Suruh Tunggu</button>
                            </form>
                            <form id="detail-reject-form" method="POST" action="" class="hidden" data-async-action="true" data-confirm="Tolak kunjungan ini? Status tamu akan berubah menjadi ditolak." data-confirm-title="Tolak kunjungan" data-confirm-action="Ya, tolak" data-confirm-variant="danger">
                                @csrf
                                <button type="submit" class="detail-action-button inline-flex h-full min-h-[42px] w-full items-center justify-center rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-center text-xs font-semibold text-rose-700 hover:bg-rose-100">Tolak</button>
                            </form>
                            <form id="detail-check-out-form" method="POST" action="" class="hidden col-span-3" data-async-action="true" data-confirm="Lakukan check-out untuk tamu ini?" data-confirm-title="Check-out" data-confirm-action="Ya, check-out" data-confirm-variant="success">
                                @csrf
                                <button type="submit" class="detail-action-button inline-flex h-full min-h-[42px] w-full items-center justify-center rounded-xl bg-slate-700 px-3 py-2 text-center text-xs font-semibold text-white hover:bg-slate-800">Check-out</button>
                            </form>
                            <p id="detail-no-actions" class="col-span-3 hidden text-xs text-bank-gray">Kunjungan ini sudah selesai atau ditolak.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const statusLabel = @json($statusLabel);
            const typeLabel = @json($typeLabel);
            const photoModal = document.getElementById('photo-modal');
            const photoModalImage = document.getElementById('photo-modal-image');
            const closePhotoModal = document.getElementById('close-photo-modal');

            const detailModal = document.getElementById('detail-modal');
            const closeDetailModal = document.getElementById('close-detail-modal');
            const detailModalImage = document.getElementById('detail-modal-image');
            const detailModalPhotoTrigger = document.getElementById('detail-modal-photo-trigger');
            const detailModalPlaceholder = document.getElementById('detail-modal-placeholder');
            const detailVisitorName = document.getElementById('detail-visitor-name');
            const detailEmployee = document.getElementById('detail-employee');
            const detailInstitution = document.getElementById('detail-institution');
            const detailPhone = document.getElementById('detail-phone');
            const detailPurpose = document.getElementById('detail-purpose');
            const detailStatus = document.getElementById('detail-status');
            const detailVisitType = document.getElementById('detail-visit-type');
            const detailCheckInForm = document.getElementById('detail-check-in-form');
            const detailWaitForm = document.getElementById('detail-wait-form');
            const detailRejectForm = document.getElementById('detail-reject-form');
            const detailCheckOutForm = document.getElementById('detail-check-out-form');
            const detailNoActions = document.getElementById('detail-no-actions');
            let previousModalOverflow = null;
            const syncModalScroll = () => {
                const hasOpenModal = !photoModal.classList.contains('hidden') || !detailModal.classList.contains('hidden');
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
                photoModalImage.src = src;
                photoModal.classList.remove('hidden');
                photoModal.classList.add('flex');
                syncModalScroll();
            };
            const hidePhotoModal = () => {
                photoModal.classList.add('hidden');
                photoModal.classList.remove('flex');
                photoModalImage.src = '';
                syncModalScroll();
            };
            const hideDetailModal = () => {
                detailModal.classList.add('hidden');
                detailModal.classList.remove('flex');
                syncModalScroll();
            };

            const openDetail = (btn) => {
                const visitId = btn.dataset.visitId;
                const status = btn.dataset.status || '';
                const photo = btn.dataset.photoUrl || '';

                detailModal.dataset.visitId = String(visitId);
                if (photo) detailModalImage.src = photo;
                else detailModalImage.removeAttribute('src');
                detailModalPhotoTrigger.classList.toggle('hidden', !photo);
                detailModalPlaceholder.classList.toggle('hidden', Boolean(photo));
                detailVisitorName.textContent = btn.dataset.visitorName || '—';
                detailInstitution.textContent = btn.dataset.visitorInstitution || '—';
                document.getElementById('detail-blacklist').hidden = btn.dataset.blacklistMatch !== '1';
                document.getElementById('detail-gate-review').hidden = btn.dataset.gateReviewRequired !== '1';
                detailPhone.textContent = btn.dataset.visitorPhone || '—';
                detailPurpose.textContent = btn.dataset.purpose || '—';
                detailStatus.textContent = statusLabel[status] || status || '—';
                detailEmployee.textContent = btn.dataset.employeeName || '—';
                detailVisitType.textContent = typeLabel[btn.dataset.visitType] || 'Kunjungan';

                [detailCheckInForm, detailWaitForm, detailRejectForm, detailCheckOutForm].forEach((form) => {
                    form.classList.add('hidden');
                    form.action = '';
                });
                detailNoActions.classList.add('hidden');

                if (status === 'pending' || status === 'waiting') {
                    detailCheckInForm.action = `{{ url('/visits') }}/${visitId}/check-in`;
                    detailRejectForm.action = `{{ url('/visits') }}/${visitId}/reject`;
                    detailCheckInForm.classList.remove('hidden');
                    detailRejectForm.classList.remove('hidden');
                }
                if (status === 'pending') {
                    detailWaitForm.action = `{{ url('/visits') }}/${visitId}/wait`;
                    detailWaitForm.classList.remove('hidden');
                }
                if (status === 'active') {
                    detailCheckOutForm.action = `{{ url('/visits') }}/${visitId}/check-out`;
                    detailCheckOutForm.classList.remove('hidden');
                }
                if (['pending', 'waiting', 'active'].indexOf(status) === -1) {
                    detailNoActions.classList.remove('hidden');
                }

                detailModal.classList.remove('hidden');
                detailModal.classList.add('flex');
                syncModalScroll();
            };

            document.addEventListener('click', (event) => {
                if (!(event.target instanceof Element)) return;

                if (event.target.closest('#detail-modal-photo-trigger') && detailModalImage?.getAttribute('src')) {
                    showPhotoModal(detailModalImage.src);
                    return;
                }

                const btn = event.target.closest('.detail-visit-btn');
                if (btn) openDetail(btn);
            });

            closePhotoModal?.addEventListener('click', hidePhotoModal);
            photoModal?.addEventListener('click', (e) => {
                if (e.target === photoModal) {
                    hidePhotoModal();
                }
            });

            closeDetailModal?.addEventListener('click', hideDetailModal);
            detailModal?.addEventListener('click', (e) => {
                if (e.target === detailModal) {
                    hideDetailModal();
                }
            });
            document.addEventListener('keydown', (event) => {
                if (event.key !== 'Escape') return;
                if (!photoModal.classList.contains('hidden')) {
                    hidePhotoModal();
                    event.preventDefault();
                } else if (!detailModal.classList.contains('hidden')) {
                    hideDetailModal();
                    event.preventDefault();
                }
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

                form.dataset.submitting = 'true';
                const submitButton = form.querySelector('button[type="submit"]');
                if (submitButton) {
                    submitButton.disabled = true;
                    submitButton.setAttribute('aria-busy', 'true');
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

                    if (!response.ok) {
                        const data = await response.json().catch(() => ({}));
                        alert(data.message || 'Status kunjungan telah berubah. Halaman akan dimuat ulang.');
                        window.location.reload();
                        return;
                    }

                    window.location.reload();
                } catch (err) {
                    alert('Gagal memperbarui status. Silakan coba lagi.');
                } finally {
                    form.dataset.submitting = 'false';
                    if (submitButton) {
                        submitButton.disabled = false;
                        submitButton.removeAttribute('aria-busy');
                    }
                }
            });
        });
    </script>
@endsection
