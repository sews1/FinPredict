<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-600">Pengelolaan aset</p>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-950 sm:text-3xl">Ubah Rekening</h1>
            <p class="mt-1.5 text-sm text-slate-500">Perbarui informasi untuk {{ $account->name }}.</p>
        </div>
    </x-slot>

    <div class="bg-slate-50 py-7 sm:py-9">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-5 py-5 sm:px-6">
                    <h2 class="text-lg font-extrabold tracking-tight text-slate-900">Informasi rekening</h2>
                    <p class="mt-1 text-sm text-slate-500">Saldo tetap dikelola melalui transaksi dan tidak diubah dari formulir ini.</p>
                </div>
                @if ($errors->any())
                    <div role="alert" class="mx-5 mt-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700 sm:mx-6">
                        <ul class="space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('accounts.update', $account) }}" method="POST" class="space-y-5 p-5 sm:p-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name" class="block text-sm font-bold text-slate-700">Nama rekening</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $account->name) }}" class="mt-2 block w-full rounded-xl border-slate-300 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required maxlength="255">
                    </div>

                    <div>
                        <label for="account_type_id" class="block text-sm font-bold text-slate-700">Tipe rekening</label>
                        <select id="account_type_id" name="account_type_id" class="mt-2 block w-full rounded-xl border-slate-300 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                            <option value="">Pilih tipe rekening</option>
                            @foreach ($accountTypes as $type)
                                <option value="{{ $type->id }}" @selected(old('account_type_id', $account->account_type_id) == $type->id)>{{ $type->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="bank_name" class="block text-sm font-bold text-slate-700">Nama bank / platform</label>
                        <input id="bank_name" type="text" name="bank_name" value="{{ old('bank_name', $account->bank_name) }}" class="mt-2 block w-full rounded-xl border-slate-300 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" maxlength="255" placeholder="Contoh: BCA, Mandiri, OVO">
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-sm font-bold text-slate-700">Saldo saat ini</p>
                        <p class="mt-2 text-xl font-extrabold text-emerald-700">Rp {{ number_format($account->current_balance, 0, ',', '.') }}</p>
                    </div>

                    <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:items-center sm:justify-between">
                        <a href="{{ route('accounts.index') }}" class="inline-flex h-11 items-center justify-center rounded-xl border border-slate-200 bg-white px-4 text-sm font-bold text-slate-700 transition hover:border-slate-300 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">Batal</a>
                        <button type="submit" class="inline-flex h-11 items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 text-sm font-bold text-white shadow-lg shadow-indigo-600/15 transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path d="M5 12.5 9.5 17 19 7.5" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                            </svg>
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </div>
</x-app-layout>
