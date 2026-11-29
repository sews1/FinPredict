<x-auth-layout title="Masuk">
    <div class="mb-8">
        <span class="inline-flex items-center rounded-full bg-indigo-50 px-3 py-1 text-xs font-bold uppercase tracking-wider text-indigo-700">
            Selamat datang kembali
        </span>
        <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-slate-950 sm:text-4xl">Masuk ke akun Anda</h1>
        <p class="mt-3 text-sm leading-6 text-slate-600">
            Masukkan detail akun untuk melanjutkan mengelola keuangan Anda.
        </p>
    </div>

    <x-auth-session-status class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="block text-sm font-semibold text-slate-700">Alamat email</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autocomplete="username"
                placeholder="nama@email.com"
                @class([
                    'mt-2 block w-full rounded-xl border bg-slate-50 px-4 py-3.5 text-sm text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-4',
                    'border-rose-300 focus:border-rose-400 focus:ring-rose-500/10' => $errors->has('email'),
                    'border-slate-200 focus:border-indigo-500 focus:ring-indigo-500/10' => ! $errors->has('email'),
                ])
            >
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-rose-600" />
        </div>

        <div>
            <div class="flex items-center justify-between gap-3">
                <label for="password" class="block text-sm font-semibold text-slate-700">Kata sandi</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs font-bold text-indigo-600 transition hover:text-indigo-800 sm:text-sm">
                        Lupa kata sandi?
                    </a>
                @endif
            </div>
            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Masukkan kata sandi"
                @class([
                    'mt-2 block w-full rounded-xl border bg-slate-50 px-4 py-3.5 text-sm text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-4',
                    'border-rose-300 focus:border-rose-400 focus:ring-rose-500/10' => $errors->has('password'),
                    'border-slate-200 focus:border-indigo-500 focus:ring-indigo-500/10' => ! $errors->has('password'),
                ])
            >
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-rose-600" />
        </div>

        <label for="remember_me" class="flex w-fit cursor-pointer items-center gap-2.5 text-sm text-slate-600">
            <input
                id="remember_me"
                type="checkbox"
                name="remember"
                @checked(old('remember'))
                class="h-4 w-4 rounded border-slate-300 text-indigo-600 shadow-sm focus:ring-2 focus:ring-indigo-500/20"
            >
            Ingat saya
        </label>

        <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-3.5 text-sm font-bold text-white shadow-lg shadow-indigo-600/20 transition hover:-translate-y-0.5 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
            Masuk ke akun
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                <path d="M5 12h14m-6-6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
            </svg>
        </button>
    </form>

    <p class="mt-8 border-t border-slate-100 pt-6 text-center text-sm text-slate-600">
        Belum punya akun?
        <a href="{{ route('register') }}" class="ml-1 font-bold text-indigo-600 transition hover:text-indigo-800">Daftar sekarang</a>
    </p>
</x-auth-layout>
