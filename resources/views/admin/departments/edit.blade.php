@extends('layouts.operator')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-bank-navy">Edit Divisi</h1>
        <p class="mt-1 text-sm text-bank-navy">Nama baru akan berlaku juga untuk pegawai yang memakai divisi ini.</p>
    </div>

    <form method="POST" action="{{ route('admin.departments.update', $department) }}" class="max-w-2xl space-y-4 rounded-2xl border border-bank-light bg-white p-5 shadow-sm sm:p-6">
        @csrf
        @method('PUT')
        <div>
            <label for="department-name" class="mb-1 block text-sm font-medium text-bank-navy">Nama Divisi</label>
            <input id="department-name" name="name" value="{{ old('name', $department->name) }}" required maxlength="255" class="soft-field" @error('name') aria-invalid="true" aria-describedby="department-name-error" @enderror>
            @error('name')
                <p id="department-name-error" class="mt-1 text-sm text-red-700" role="alert">{{ $message }}</p>
            @enderror
        </div>
        <div class="flex flex-wrap gap-2">
            <button type="submit" class="min-h-11 rounded-xl bg-bank-blue px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Simpan Perubahan</button>
            <a href="{{ route('admin.departments.index') }}" class="inline-flex min-h-11 items-center rounded-xl bg-bank-light px-4 py-2 text-sm font-semibold text-bank-navy">Batal</a>
        </div>
    </form>

    <section class="mt-4 max-w-2xl rounded-2xl border border-bank-light bg-white p-5 shadow-sm sm:p-6" aria-labelledby="delete-department">
        <h2 id="delete-department" class="font-semibold text-bank-navy">Hapus Divisi</h2>
        @if ($inUse)
            <p class="mt-1 text-sm text-bank-navy">Divisi ini masih dipakai. Pindahkan pegawainya terlebih dahulu, atau nonaktifkan divisi dari daftar Manajemen Divisi.</p>
        @else
            <p class="mt-1 text-sm text-bank-navy">Penghapusan mengeluarkan divisi dari daftar pilihan pegawai.</p>
            <form method="POST" action="{{ route('admin.departments.destroy', $department) }}" class="mt-3" data-confirm="Hapus divisi ini dari daftar pilihan pegawai?" data-confirm-title="Hapus divisi" data-confirm-action="Ya, hapus" data-confirm-variant="danger">
                @csrf
                @method('DELETE')
                <button type="submit" class="min-h-11 rounded-xl border border-bank-light px-4 py-2 text-sm font-semibold text-bank-navy hover:bg-bank-light/80">Hapus Divisi</button>
            </form>
        @endif
    </section>
@endsection
