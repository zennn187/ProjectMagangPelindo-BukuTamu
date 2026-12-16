@extends('layouts.operator')

@section('page_title', 'Manajemen Divisi')

@section('content')
    <div x-data="{ adding: @js($errors->has('name')) }">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3 max-sm:mb-4">
            <p class="text-sm text-bank-gray">Kelola pilihan divisi pada form Pegawai.</p>
            <button type="button" class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-bank-blue px-5 py-2.5 text-sm font-medium text-white shadow-lg shadow-bank-blue/25 transition-colors hover:bg-indigo-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-bank-blue" aria-controls="add-department-panel" :aria-expanded="adding.toString()" @click="adding = !adding; if (adding) $nextTick(() => $refs.departmentName.focus())">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
                Tambah Divisi
            </button>
        </div>

        @if (session('success'))
            <p class="mb-4 rounded-xl border border-bank-light bg-bank-bg px-4 py-3 text-sm text-bank-navy" role="status">{{ session('success') }}</p>
        @endif
        @if (session('error'))
            <p class="mb-4 rounded-xl border border-bank-light bg-bank-bg px-4 py-3 text-sm text-bank-navy" role="alert">{{ session('error') }}</p>
        @endif

        <section id="add-department-panel" x-show="adding" @unless($errors->has('name')) style="display: none" @endunless class="mb-6 overflow-hidden rounded-3xl bg-white px-5 py-4 shadow-sm ring-1 ring-bank-light/70 max-sm:mb-4 max-sm:px-3 max-sm:py-3">
            <form method="POST" action="{{ route('admin.departments.store') }}" class="grid items-start gap-3 sm:grid-cols-[minmax(0,1fr)_auto]">
                @csrf
                <div>
                    <label for="department-name" class="mb-1 block text-sm font-medium text-bank-navy">Nama Divisi</label>
                    <input id="department-name" x-ref="departmentName" name="name" value="{{ old('name') }}" required maxlength="255" class="soft-field" @error('name') aria-invalid="true" aria-describedby="department-name-error" @enderror>
                    @error('name')
                        <p id="department-name-error" class="mt-1 text-sm text-red-700" role="alert">{{ $message }}</p>
                    @enderror
                </div>
                <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-xl bg-bank-blue px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 sm:mt-6">Simpan Divisi</button>
            </form>
        </section>

        <section class="overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-bank-light/70" aria-labelledby="department-list">
            <div class="flex flex-col gap-3 border-b border-bank-light px-5 py-4 max-sm:px-3 max-sm:py-3 sm:flex-row sm:items-center sm:justify-between">
                <h2 id="department-list" class="text-lg font-semibold text-bank-navy">Daftar Divisi <span class="ml-1 rounded-full bg-bank-bg px-2 py-0.5 text-xs font-medium tabular-nums">{{ $total }}</span></h2>
                <form method="GET" action="{{ route('admin.departments.index') }}" class="flex flex-wrap items-center gap-2 sm:w-auto">
                    <label for="department-search" class="sr-only">Cari nama divisi</label>
                    <div class="relative min-w-0 flex-1 sm:w-52">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-bank-gray" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10.5a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z"/></svg>
                        <input id="department-search" type="search" name="search" value="{{ $search }}" placeholder="Cari nama divisi" class="soft-search pl-9">
                    </div>
                    <button type="submit" class="inline-flex min-h-11 items-center rounded-xl bg-bank-blue px-4 py-2.5 text-sm font-medium text-white hover:bg-indigo-700">Cari</button>
                    @if ($search !== '')
                        <a href="{{ route('admin.departments.index') }}" class="text-sm font-medium text-bank-navy underline">Reset</a>
                    @endif
                </form>
            </div>
            @if ($departments->isEmpty())
                <p class="px-5 py-10 text-center text-sm text-bank-navy">{{ $search === '' ? 'Belum ada divisi.' : 'Divisi yang dicari tidak ditemukan.' }}</p>
            @else
                <ul class="divide-y divide-bank-light">
                    @foreach ($departments as $name)
                        @php
                            $department = $managed->get($name);
                            $employeeCount = $counts->get($name, 0);
                            $isActive = $department?->is_active ?? true;
                        @endphp
                        <li class="grid gap-2 px-5 py-4 text-sm text-bank-navy max-sm:px-3 max-sm:py-3 sm:grid-cols-[minmax(0,1fr)_auto] sm:items-center sm:gap-4">
                            <div class="min-w-0">
                                <p class="break-words font-semibold">{{ $name }}</p>
                                <div class="mt-1 flex flex-wrap items-center gap-2 text-xs">
                                    <span>{{ $employeeCount }} pegawai</span>
                                    <span class="rounded-full border border-bank-light bg-bank-bg px-2 py-0.5 font-medium">{{ $isActive ? 'Aktif' : 'Nonaktif' }}</span>
                                </div>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                @if ($department)
                                    <a href="{{ route('admin.departments.edit', $department) }}" class="inline-flex min-h-10 items-center rounded-lg bg-bank-light px-3 py-1.5 font-medium text-bank-navy" aria-label="Edit divisi {{ $name }}">Edit</a>
                                @else
                                    <form method="POST" action="{{ route('admin.departments.adopt') }}">
                                        @csrf
                                        <input type="hidden" name="name" value="{{ $name }}">
                                        <button type="submit" class="inline-flex min-h-10 items-center rounded-lg bg-bank-light px-3 py-1.5 font-medium text-bank-navy" aria-label="Edit divisi {{ $name }}">Edit</button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ $department ? route('admin.departments.status', $department) : route('admin.departments.adopt') }}">
                                    @csrf
                                    @if ($department)
                                        @method('PATCH')
                                    @else
                                        <input type="hidden" name="name" value="{{ $name }}">
                                    @endif
                                    <input type="hidden" name="is_active" value="{{ $isActive ? '0' : '1' }}">
                                    <button type="submit" class="min-h-10 rounded-lg px-2 py-1.5 font-medium text-bank-navy hover:bg-bank-bg" aria-label="{{ $isActive ? 'Nonaktifkan' : 'Aktifkan kembali' }} divisi {{ $name }}">
                                        {{ $isActive ? 'Nonaktifkan' : 'Aktifkan Kembali' }}
                                    </button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>
                <p class="border-t border-bank-light px-5 py-3 text-xs text-bank-navy max-sm:px-3">Divisi nonaktif tidak tersedia untuk pegawai baru. Data pegawai lama tetap tersimpan.</p>
            @endif
        </section>
    </div>
@endsection
