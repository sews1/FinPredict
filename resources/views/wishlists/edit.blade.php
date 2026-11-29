<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-600">Rencana pembelian</p>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-950 sm:text-3xl">Ubah Wishlist</h1>
            <p class="mt-1.5 text-sm text-slate-500">Perbarui informasi untuk {{ $wishlist->name }}.</p>
        </div>
    </x-slot>

    <div class="bg-slate-50 py-7 sm:py-9">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-5 py-5 sm:px-6">
                    <h2 class="text-lg font-extrabold tracking-tight text-slate-900">Informasi wishlist</h2>
                    <p class="mt-1 text-sm text-slate-500">Perubahan akan langsung memengaruhi rekomendasi pembelian.</p>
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

                <form action="{{ route('wishlists.update', $wishlist) }}" method="POST" class="space-y-5 p-5 sm:p-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name" class="block text-sm font-bold text-slate-700">Nama barang</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $wishlist->name) }}" class="mt-2 block w-full rounded-xl border-slate-300 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required maxlength="255">
                    </div>

                    <div>
                        <label for="estimated_price" class="block text-sm font-bold text-slate-700">Estimasi harga (Rp)</label>
                        <input id="estimated_price" type="number" name="estimated_price" value="{{ old('estimated_price', $wishlist->estimated_price) }}" class="mt-2 block w-full rounded-xl border-slate-300 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required min="1" step="1">
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="priority" class="block text-sm font-bold text-slate-700">Prioritas</label>
                            <select id="priority" name="priority" class="mt-2 block w-full rounded-xl border-slate-300 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                <option value="high" @selected(old('priority', $wishlist->priority) === 'high')>Tinggi</option>
                                <option value="medium" @selected(old('priority', $wishlist->priority) === 'medium')>Sedang</option>
                                <option value="low" @selected(old('priority', $wishlist->priority) === 'low')>Rendah</option>
                            </select>
                        </div>
                        <div>
                            <label for="need_level" class="block text-sm font-bold text-slate-700">Tingkat kebutuhan</label>
                            <select id="need_level" name="need_level" class="mt-2 block w-full rounded-xl border-slate-300 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                <option value="need" @selected(old('need_level', $wishlist->need_level) === 'need')>Kebutuhan (Butuh)</option>
                                <option value="want" @selected(old('need_level', $wishlist->need_level) === 'want')>Keinginan (Ingin)</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="target_date" class="block text-sm font-bold text-slate-700">Target tanggal pembelian (opsional)</label>
                        <input id="target_date" type="date" name="target_date" value="{{ old('target_date', $wishlist->target_date?->format('Y-m-d')) }}" class="mt-2 block w-full rounded-xl border-slate-300 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:items-center sm:justify-between">
                        <a href="{{ route('wishlists.index') }}" class="inline-flex h-11 items-center justify-center rounded-xl border border-slate-200 bg-white px-4 text-sm font-bold text-slate-700 transition hover:border-slate-300 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">Batal</a>
                        <button type="submit" class="inline-flex h-11 items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 text-sm font-bold text-white shadow-lg shadow-indigo-600/15 transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path d="M5 12.5 9.5 17 19 7.5" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                            </svg>
                            Simpan perubahan
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </div>
</x-app-layout>
