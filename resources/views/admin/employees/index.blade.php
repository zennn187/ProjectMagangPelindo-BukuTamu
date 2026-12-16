@extends('layouts.operator')

@section('page_title', 'Pegawai')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6 max-sm:mb-4">
        <p class="text-sm text-bank-gray">Master data pegawai Pelindo yang dapat menjadi tujuan kunjungan.</p>
@can('is-admin')
        <a href="{{ route('admin.employees.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-bank-blue px-5 py-2.5 text-sm font-medium text-white shadow-lg shadow-bank-blue/25 transition-all duration-200 hover:-translate-y-0.5 hover:bg-indigo-700 hover:shadow-xl hover:shadow-bank-blue/30">
            + Tambah Pegawai
        </a>
@endcan
    </div>

    @php
        $totalEmployees = $employees->total();
        $activeEmployees = \App\Models\Employee::where('is_active', true)->count();
        $departmentOptions = ['IT', 'Operasional', 'Umum', 'Keuangan', 'HRD', 'Administrasi', 'Logistik', 'Teknik'];
    @endphp

    <div class="mb-6 grid grid-cols-3 gap-2 max-sm:mb-4 sm:grid-cols-2 sm:gap-5 lg:grid-cols-3">
        <div class="min-w-0 rounded-2xl bg-white p-3 shadow-sm max-sm:rounded-xl max-sm:p-2 sm:rounded-3xl sm:p-5">
            <div class="flex h-8 w-8 max-sm:h-6 max-sm:w-6 items-center justify-center rounded-full bg-bank-light text-bank-blue sm:h-11 sm:w-11 sm:text-lg" aria-hidden="true">
                <svg class="h-4 w-4 sm:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m16 0v-2a4 4 0 00-3-3.87M14 3.13a4 4 0 010 7.75M14 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                <span class="hidden sm:inline">👥</span>
            </div>
            <p class="mt-2 text-[10px] font-medium leading-tight text-bank-gray max-sm:mt-1 max-sm:min-h-[2lh] sm:mt-4 sm:text-sm">Total Pegawai</p>
            <p class="mt-1 text-xl font-bold text-bank-navy max-sm:break-words max-sm:text-lg max-sm:leading-none max-sm:tabular-nums sm:text-2xl">{{ $totalEmployees }}</p>
        </div>
        <div class="min-w-0 rounded-2xl bg-white p-3 shadow-sm max-sm:rounded-xl max-sm:p-2 sm:rounded-3xl sm:p-5">
            <div class="flex h-8 w-8 max-sm:h-6 max-sm:w-6 items-center justify-center rounded-full bg-emerald-50 text-emerald-600 sm:h-11 sm:w-11 sm:text-lg" aria-hidden="true">
                <svg class="h-4 w-4 sm:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 12.5l2.5 2.5L16 9"/></svg>
                <span class="hidden sm:inline">✅</span>
            </div>
            <p class="mt-2 text-[10px] font-medium leading-tight text-bank-gray max-sm:mt-1 max-sm:min-h-[2lh] sm:mt-4 sm:text-sm">Pegawai Aktif</p>
            <p class="mt-1 text-xl font-bold text-bank-navy max-sm:break-words max-sm:text-lg max-sm:leading-none max-sm:tabular-nums sm:text-2xl">{{ $activeEmployees }}</p>
        </div>
        <div class="min-w-0 rounded-2xl bg-white p-3 shadow-sm max-sm:rounded-xl max-sm:p-2 sm:rounded-3xl sm:p-5">
            <div class="flex h-8 w-8 max-sm:h-6 max-sm:w-6 items-center justify-center rounded-full bg-amber-50 text-amber-600 sm:h-11 sm:w-11 sm:text-lg" aria-hidden="true">
                <svg class="h-4 w-4 sm:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h8"/></svg>
                <span class="hidden sm:inline">🌴</span>
            </div>
            <p class="mt-2 text-[10px] font-medium leading-tight text-bank-gray max-sm:mt-1 max-sm:min-h-[2lh] sm:mt-4 sm:text-sm">Non-aktif / Cuti</p>
            <p class="mt-1 text-xl font-bold text-bank-navy max-sm:break-words max-sm:text-lg max-sm:leading-none max-sm:tabular-nums sm:text-2xl">{{ max(0, $totalEmployees - $activeEmployees) }}</p>
        </div>
    </div>

    <div class="bg-white rounded-3xl overflow-hidden shadow-sm ring-1 ring-bank-light/70">
        <div class="px-5 py-4 border-b border-bank-light max-sm:px-3 max-sm:py-3">
            <form method="GET" action="{{ route('admin.employees.index') }}" class="grid grid-cols-2 md:grid-cols-4 gap-3 items-end max-sm:gap-2">
                <div class="col-span-2 md:col-span-2">
                    <label class="block text-xs uppercase tracking-wide text-bank-gray mb-1">Cari Nama / Divisi / Jabatan</label>
                    <div class="relative">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-bank-gray" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10.5a6.5 6.5 0 11-13 0 6.5 6.5 0 0113 0z"/></svg>
                        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari pegawai..." class="soft-search pl-9">
                    </div>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wide text-bank-gray mb-1">Divisi</label>
                    <select name="department" class="soft-select max-sm:min-w-0 max-sm:pl-2 max-sm:pr-8">
                        <option value="" {{ empty($department) ? 'selected' : '' }}>Semua</option>
                        @foreach($departmentOptions as $option)
                            <option value="{{ $option }}" {{ ($department ?? '') === $option ? 'selected' : '' }}>{{ $option }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs uppercase tracking-wide text-bank-gray mb-1">Status</label>
                    <select name="status" class="soft-select max-sm:min-w-0 max-sm:pl-2 max-sm:pr-8">
                        <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Semua</option>
                        <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Non-aktif / Cuti</option>
                    </select>
                </div>
                <div class="col-span-2 md:col-span-4 flex justify-end gap-2">
                    <button type="submit" class="rounded-xl bg-bank-blue px-4 py-2.5 text-sm font-medium text-white hover:bg-indigo-700">Filter</button>
                    <a href="{{ route('admin.employees.index') }}" class="rounded-xl bg-bank-light px-4 py-2.5 text-sm font-medium text-bank-navy hover:bg-bank-light/80">Reset</a>
                </div>
            </form>
        </div>

        <ul class="divide-y divide-bank-light md:hidden">
            @forelse($employees as $employee)
                <li class="flex items-center justify-between gap-3 px-4 py-3">
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                            <p class="min-w-0 break-words text-sm font-semibold text-bank-navy">{{ $employee->name }}</p>
                            <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-medium {{ $employee->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-bank-light text-bank-gray' }}">
                                {{ $employee->is_active ? 'Aktif' : 'Non-aktif' }}
                            </span>
                        </div>
                        <p class="mt-1 break-words text-xs text-bank-gray">{{ $employee->department }} · {{ $employee->position }}</p>
                        <p class="mt-0.5 break-words text-[11px] text-bank-gray">{{ $employee->phone_number ?? 'Telepon tidak dicantumkan' }}</p>
                    </div>
                    <div class="flex shrink-0 items-center gap-1.5">
@can('is-admin')
                        <a href="{{ route('admin.employees.edit', $employee) }}" class="inline-flex min-h-11 items-center justify-center rounded-lg bg-bank-light px-2.5 text-xs font-medium text-bank-navy transition-colors hover:bg-bank-light/80" aria-label="Edit {{ $employee->name }}">Edit</a>
                        <form method="POST" action="{{ route('admin.employees.destroy', $employee) }}" data-confirm="Hapus pegawai ini? Data akan dihapus secara permanen dari sistem." data-confirm-title="Hapus pegawai" data-confirm-action="Ya, hapus" data-confirm-variant="danger">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-lg bg-bank-red/10 px-2.5 text-xs font-medium text-bank-red transition-colors hover:bg-bank-red/20">Hapus</button>
                        </form>
@endcan
                    </div>
                </li>
            @empty
                <li class="px-5 py-10 text-center text-sm text-bank-gray">Belum ada data pegawai.</li>
            @endforelse
        </ul>

        <div class="hidden overflow-x-auto md:block">
            <table class="min-w-full divide-y divide-bank-light text-sm">
                <thead class="bg-bank-bg text-left text-xs uppercase text-bank-gray">
                    <tr>
                        <th class="px-5 py-3">Nama</th>
                        <th class="px-5 py-3">Divisi</th>
                        <th class="px-5 py-3">Jabatan</th>
                        <th class="px-5 py-3">Telepon</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-bank-light">
                    @forelse($employees as $employee)
                        <tr class="transition-colors duration-200 hover:bg-bank-bg/70">
                            <td class="px-5 py-3 font-medium text-bank-navy">{{ $employee->name }}</td>
                            <td class="px-5 py-3 text-bank-navy">{{ $employee->department }}</td>
                            <td class="px-5 py-3 text-bank-navy">{{ $employee->position }}</td>
                            <td class="px-5 py-3 text-bank-navy">{{ $employee->phone_number ?? '-' }}</td>
                            <td class="px-5 py-3">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium {{ $employee->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-bank-light text-bank-gray' }}">
                                    {{ $employee->is_active ? 'Aktif' : 'Non-aktif' }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-right">
                                <div class="inline-flex items-center gap-2">
@can('is-admin')
                                    <a href="{{ route('admin.employees.edit', $employee) }}" class="rounded-lg bg-bank-light px-3 py-1.5 text-xs font-medium text-bank-navy transition-colors hover:bg-bank-light/80">Edit</a>
                                    <form method="POST" action="{{ route('admin.employees.destroy', $employee) }}" data-confirm="Hapus pegawai ini? Data akan dihapus secara permanen dari sistem." data-confirm-title="Hapus pegawai" data-confirm-action="Ya, hapus" data-confirm-variant="danger">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg bg-bank-red/10 px-3 py-1.5 text-xs font-medium text-bank-red transition-colors hover:bg-bank-red/20">Hapus</button>
                                    </form>
@endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-bank-gray">Belum ada data pegawai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($employees->hasPages())
            <div class="px-5 py-3 border-t border-bank-light">{{ $employees->links() }}</div>
        @endif
    </div>
@endsection
