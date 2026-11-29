<x-auth-layout title="Atur ulang kata sandi">
    <div class="mb-8">
        <span class="inline-flex items-center rounded-full bg-indigo-50 px-3 py-1 text-xs font-bold uppercase tracking-wider text-indigo-700">
            Keamanan akun
        </span>
        <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-slate-950 sm:text-4xl">Buat kata sandi baru</h1>
        <p class="mt-3 text-sm leading-6 text-slate-600">
            Gunakan kata sandi baru untuk mengamankan akun FinPredict Anda.
        </p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <label for="email" class="block text-sm font-semibold text-slate-700">Alamat email</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email', $request->email) }}"
                required
                autocomplete="username"
                placeholder="nama@email.com"
                @class([
                    'mt-2 block w-full rounded-xl border bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-4',
                    'border-rose-300 focus:border-rose-400 focus:ring-rose-500/10' => $errors->has('email'),
                    'border-slate-200 focus:border-indigo-500 focus:ring-indigo-500/10' => ! $errors->has('email'),
                ])
            >
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-rose-600" />
        </div>

        <div>
            <label for="password" class="block text-sm font-semibold text-slate-700">Kata sandi baru</label>
            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="new-password"
                placeholder="Buat kata sandi baru"
                @class([
                    'mt-2 block w-full rounded-xl border bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-4',
                    'border-rose-300 focus:border-rose-400 focus:ring-rose-500/10' => $errors->has('password'),
                    'border-slate-200 focus:border-indigo-500 focus:ring-indigo-500/10' => ! $errors->has('password'),
                ])
            >
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-rose-600" />
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-semibold text-slate-700">Konfirmasi kata sandi baru</label>
            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                placeholder="Ulangi kata sandi baru"
                @class([
                    'mt-2 block w-full rounded-xl border bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-4',
                    'border-rose-300 focus:border-rose-400 focus:ring-rose-500/10' => $errors->has('password_confirmation'),
                    'border-slate-200 focus:border-indigo-500 focus:ring-indigo-500/10' => ! $errors->has('password_confirmation'),
                ])
            >
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-sm text-rose-600" />
        </div>

        <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-3.5 text-sm font-bold text-white shadow-lg shadow-indigo-600/20 transition hover:-translate-y-0.5 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
            Simpan kata sandi baru
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                <path d="M5 12h14m-6-6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
            </svg>
        </button>
    </form>

    <p class="mt-7 border-t border-slate-100 pt-6 text-center text-sm text-slate-600">
        Sudah ingat kata sandi?
        <a href="{{ route('login') }}" class="ml-1 font-bold text-indigo-600 transition hover:text-indigo-800">Kembali masuk</a>
    </p>
</x-auth-layout>
