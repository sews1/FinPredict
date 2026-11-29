<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-600">Aktivitas keuangan</p>
                <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-950 sm:text-3xl">Ubah transaksi</h1>
                <p class="mt-1.5 text-sm text-slate-500">Perbarui detail transaksi yang sudah tercatat.</p>
            </div>
            <a href="{{ route('transactions.index') }}" class="inline-flex w-fit items-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path d="m15 18-6-6 6-6M9 12h12" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                </svg>
                Kembali ke transaksi
            </a>
        </div>
    </x-slot>

    <div class="bg-slate-50 py-7 sm:py-9">
        <div class="mx-auto max-w-3xl space-y-5 px-4 sm:px-6 lg:px-8">
            @if ($errors->any())
                <div role="alert" class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
                    <p class="font-bold">Periksa kembali informasi transaksi.</p>
                    <ul class="mt-2 list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('error'))
                <div role="alert" class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3.5 text-sm font-semibold text-rose-800">
                    {{ session('error') }}
                </div>
            @endif

            <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm" aria-labelledby="transaction-form-heading">
                <div class="border-b border-slate-100 px-5 py-5 sm:px-7">
                    <h2 id="transaction-form-heading" class="text-lg font-extrabold tracking-tight text-slate-900">Detail transaksi</h2>
                    <p class="mt-1 text-sm text-slate-500">Sesuaikan informasi di bawah ini, lalu simpan perubahan.</p>
                </div>

                <form action="{{ route('transactions.update', $transaction) }}" method="POST" class="space-y-5 p-5 sm:p-7">
                    @csrf
                    @method('PUT')

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="transaction_type_id" class="block text-sm font-semibold text-slate-700">Tipe transaksi</label>
                            <div class="relative mt-2">
                                <select name="transaction_type_id" id="transaction_type_id" class="block w-full appearance-none rounded-xl border border-slate-200 bg-gradient-to-r from-white to-slate-50 px-4 py-3 pr-14 text-sm font-medium text-slate-800 shadow-sm transition hover:border-indigo-200 focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-indigo-500/10" required>
                                    <option value="">Pilih tipe transaksi</option>
                                    @foreach ($types as $type)
                                        <option value="{{ $type->id }}" data-code="{{ $type->code }}" @selected(old('transaction_type_id', $transaction->transaction_type_id) == $type->id)>
                                            {{ $type->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-lg border border-slate-100 bg-white text-indigo-600 shadow-sm">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                            <path d="m7 10 5 5 5-5" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                                        </svg>
                                    </span>
                                </span>
                            </div>
                        </div>

                        <div>
                            <label for="account_id" class="block text-sm font-semibold text-slate-700">Rekening</label>
                            <div class="relative mt-2">
                                <select name="account_id" id="account_id" class="block w-full appearance-none rounded-xl border border-slate-200 bg-gradient-to-r from-white to-slate-50 px-4 py-3 pr-14 text-sm font-medium text-slate-800 shadow-sm transition hover:border-indigo-200 focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-indigo-500/10" required>
                                    <option value="">Pilih rekening</option>
                                    @foreach ($accounts as $account)
                                        <option value="{{ $account->id }}" @selected(old('account_id', $transaction->account_id) == $account->id)>
                                            {{ $account->name }} (Rp {{ number_format($account->current_balance, 0, ',', '.') }})
                                        </option>
                                    @endforeach
                                </select>
                                <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-lg border border-slate-100 bg-white text-indigo-600 shadow-sm">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                            <path d="m7 10 5 5 5-5" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                                        </svg>
                                    </span>
                                </span>
                            </div>
                        </div>

                        <div>
                            <label for="category_id" class="block text-sm font-semibold text-slate-700">Kategori</label>
                            <div class="relative mt-2">
                                <select name="category_id" id="category_id" class="block w-full appearance-none rounded-xl border border-slate-200 bg-gradient-to-r from-white to-slate-50 px-4 py-3 pr-14 text-sm font-medium text-slate-800 shadow-sm transition hover:border-indigo-200 focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-indigo-500/10" required>
                                    <option value="">Pilih tipe transaksi terlebih dahulu</option>
                                    @forelse ($categories as $category)
                                        <option value="{{ $category->id }}" data-type="{{ $category->type }}" @selected(old('category_id', $transaction->category_id) == $category->id)>
                                            {{ $category->name }} ({{ $category->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }})
                                        </option>
                                    @empty
                                        <option value="" disabled>Kategori belum tersedia</option>
                                    @endforelse
                                </select>
                                <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-lg border border-slate-100 bg-white text-indigo-600 shadow-sm">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                            <path d="m7 10 5 5 5-5" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                                        </svg>
                                    </span>
                                </span>
                            </div>
                            @if ($categories->isEmpty())
                                <p class="mt-2 text-xs leading-5 text-amber-700">Belum ada kategori pada akun ini. Kategori perlu dibuat sebelum transaksi dapat dicatat.</p>
                            @else
                                <p class="mt-2 text-xs leading-5 text-slate-500">Pilih tipe transaksi untuk menyaring kategori yang sesuai.</p>
                            @endif
                        </div>

                        <div>
                            <label for="amount" class="block text-sm font-semibold text-slate-700">Nominal (Rp)</label>
                            <input type="number" name="amount" id="amount" min="1" step="any" value="{{ old('amount', $transaction->amount) }}" required placeholder="Contoh: 50000" class="mt-2 block w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-indigo-500/10">
                        </div>

                        <div>
                            <label for="date" class="block text-sm font-semibold text-slate-700">Tanggal</label>
                            <input type="date" name="date" id="date" value="{{ old('date', $transaction->date->format('Y-m-d')) }}" required class="mt-2 block w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm transition focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-indigo-500/10">
                        </div>

                        <div class="sm:col-span-2">
                            <label for="description" class="block text-sm font-semibold text-slate-700">Catatan <span class="font-normal text-slate-400">(opsional)</span></label>
                            <textarea name="description" id="description" rows="3" maxlength="255" placeholder="Tambahkan keterangan transaksi jika diperlukan" class="mt-2 block w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:border-indigo-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-indigo-500/10">{{ old('description', $transaction->description) }}</textarea>
                        </div>
                    </div>

                    <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:items-center sm:justify-between">
                        <a href="{{ route('transactions.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-200 px-4 py-3 text-sm font-bold text-slate-600 transition hover:bg-slate-50 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            Batal
                        </a>
                        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-indigo-600/15 transition hover:-translate-y-0.5 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path d="m5 12 4 4L19 6" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                            </svg>
                            Simpan perubahan
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </div>

    <script>
        const typeSelect = document.getElementById('transaction_type_id');
        const categorySelect = document.getElementById('category_id');
        const categoryOptions = Array.from(categorySelect.querySelectorAll('option[data-type]'));
        const initialCategoryId = @json(old('category_id', $transaction->category_id));

        function updateCategories(selectedCategoryId = '') {
            const selectedType = typeSelect.options[typeSelect.selectedIndex].getAttribute('data-code');
            const matchingOptions = selectedType
                ? categoryOptions.filter((option) => option.dataset.type === selectedType)
                : categoryOptions;
            const placeholder = document.createElement('option');
            placeholder.value = '';

            if (categoryOptions.length === 0) {
                placeholder.textContent = 'Kategori belum tersedia';
            } else if (!selectedType) {
                placeholder.textContent = 'Pilih kategori';
            } else if (matchingOptions.length === 0) {
                placeholder.textContent = 'Belum ada kategori untuk tipe ini';
            } else {
                placeholder.textContent = 'Pilih kategori';
            }

            categorySelect.replaceChildren(placeholder, ...matchingOptions);
            categorySelect.value = matchingOptions.some((option) => option.value === String(selectedCategoryId))
                ? String(selectedCategoryId)
                : '';
        }

        typeSelect.addEventListener('change', () => updateCategories());
        updateCategories(initialCategoryId);
    </script>
</x-app-layout>
