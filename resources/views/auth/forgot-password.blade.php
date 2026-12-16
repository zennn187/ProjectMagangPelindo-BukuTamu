<x-guest-layout>
    <main class="grid min-h-screen place-items-center bg-bank-bg px-4 py-8 sm:px-6">
        <div class="w-full max-w-md">
            <a href="{{ route('login') }}" class="mb-4 inline-flex min-h-11 items-center gap-2 rounded-lg text-sm font-semibold text-bank-navy hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-bank-blue">
                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m7 7-7-7 7-7" />
                </svg>
                Kembali ke halaman masuk
            </a>

            <section aria-labelledby="password-reset-title" class="rounded-3xl border border-bank-light bg-white p-6 shadow-sm sm:p-8">
                <div class="mb-6 flex items-center gap-3">
                    <img src="{{ asset('images/logo_pelindo_aja.png') }}" alt="" width="40" height="40" class="h-10 w-10 object-contain">
                    <span class="text-sm font-semibold text-bank-navy">Buku Tamu Digital Pelindo</span>
                </div>

                <h1 id="password-reset-title" class="text-2xl font-semibold text-bank-navy">Lupa Password</h1>
                <p id="password-reset-help" class="mt-2 text-sm leading-6 text-slate-600">
                    Masukkan email akun petugas untuk menerima tautan pengaturan ulang password.
                </p>

                @if (session('status'))
                    <div role="status" class="mt-5 rounded-xl border border-bank-light bg-bank-bg px-4 py-3 text-sm text-bank-navy">
                        {{ __(session('status')) }}
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-semibold text-bank-navy">Email akun</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required
                            aria-describedby="password-reset-help{{ $errors->has('email') ? ' password-reset-error' : '' }}"
                            @error('email') aria-invalid="true" @enderror
                            class="mt-2 block min-h-12 w-full rounded-xl border border-bank-light bg-white px-4 py-3 text-base text-bank-navy focus:border-bank-blue focus:ring-bank-blue">
                        @error('email')
                            <p id="password-reset-error" class="mt-2 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="min-h-12 w-full rounded-xl bg-bank-blue px-4 py-3 text-sm font-semibold text-white hover:brightness-90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-bank-blue">
                        Kirim Tautan Reset Password
                    </button>
                </form>
            </section>
        </div>
    </main>
</x-guest-layout>
