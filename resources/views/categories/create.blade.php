<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-600">Pengaturan keuangan</p>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-950 sm:text-3xl">Tambah kategori</h1>
            <p class="mt-1.5 text-sm text-slate-500">Kategori baru langsung tersedia saat mencatat transaksi.</p>
        </div>
    </x-slot>

    <div class="bg-slate-50 py-7 sm:py-9">
        <div class="mx-auto max-w-2xl px-4 sm:px-6 lg:px-8">
            <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm" aria-labelledby="category-form-heading">
                <div class="border-b border-slate-100 px-5 py-5 sm:px-7">
                    <h2 id="category-form-heading" class="text-lg font-extrabold tracking-tight text-slate-900">Detail kategori</h2>
                    <p class="mt-1 text-sm text-slate-500">Pilih jenis yang sesuai agar kategori tampil pada pemasukan atau pengeluaran.</p>
                </div>

                <form action="{{ route('categories.store') }}" method="POST" class="space-y-5 p-5 sm:p-7">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm font-semibold text-slate-700">Nama kategori</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" maxlength="255" required autofocus placeholder="Contoh: Transportasi" class="mt-2 block w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-indigo-500/10">
                        @error('name')
                            <p class="mt-2 text-sm font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="type" class="block text-sm font-semibold text-slate-700">Jenis transaksi</label>
                        <select id="type" name="type" required class="mt-2 block w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-800 shadow-sm transition focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-indigo-500/10">
                            <option value="">Pilih jenis kategori</option>
                            <option value="income" @selected(old('type') === 'income')>Pemasukan</option>
                            <option value="expense" @selected(old('type') === 'expense')>Pengeluaran</option>
                        </select>
                        @error('type')
                            <p class="mt-2 text-sm font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:items-center sm:justify-between">
                        <a href="{{ route('categories.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-200 px-4 py-3 text-sm font-bold text-slate-600 transition hover:bg-slate-50 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            Batal
                        </a>
                        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-indigo-600/15 transition hover:-translate-y-0.5 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                            Simpan kategori
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </div>
</x-app-layout>
