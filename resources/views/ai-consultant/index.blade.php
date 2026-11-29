<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-indigo-600">Asisten keuangan pribadi</p>
                <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-950 sm:text-3xl">Konsultan AI</h1>
                <p class="mt-1.5 text-sm text-slate-500">Diskusikan anggaran, tabungan, target, utang, dan wishlist Anda.</p>
            </div>

            @if ($messages->isNotEmpty())
                <form action="{{ route('ai-consultant.clear') }}" method="POST" class="js-confirm-delete" data-confirm-title="Bersihkan riwayat chat?" data-confirm-message="Seluruh percakapan konsultasi akan dihapus dari akun Anda.">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-700 shadow-sm transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M4.75 7.25h14.5m-9.5 0V5.5A1.75 1.75 0 0 1 11.5 3.75h1A1.75 1.75 0 0 1 14.25 5.5v1.75m-7.5 0 .65 12a1.75 1.75 0 0 0 1.75 1.65h5.7a1.75 1.75 0 0 0 1.75-1.65l.65-12M10 10.75v6m4-6v6" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                        </svg>
                        Bersihkan chat
                    </button>
                </form>
            @endif
        </div>
    </x-slot>

    <div class="bg-slate-50 py-7 sm:py-9">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm" aria-label="Percakapan konsultan keuangan">
                @if (! $isConfigured)
                    <div class="border-b border-amber-200 bg-amber-50 px-5 py-4 sm:px-6">
                        <div class="flex items-start gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                    <path d="M12 8v4m0 4h.01M10.3 3.86 2.4 17.5a1.8 1.8 0 0 0 1.56 2.7h16.08a1.8 1.8 0 0 0 1.56-2.7L13.7 3.86a1.96 1.96 0 0 0-3.4 0Z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                                </svg>
                            </span>
                            <div>
                                <p class="text-sm font-extrabold text-amber-900">API key OpenRouter belum valid</p>
                                <p class="mt-1 text-sm leading-6 text-amber-800">
                                    Buat key di OpenRouter, lalu isi <strong>OPENROUTER_API_KEY</strong> di <strong>.env</strong>. Key harus diawali <strong>sk-or-</strong>. Setelah disimpan, jalankan <strong>php artisan config:clear</strong> dan restart server.
                                </p>
                            </div>
                        </div>
                    </div>
                @endif

                <div id="chat-messages" class="max-h-[520px] min-h-[360px] space-y-5 overflow-y-auto p-5 sm:p-6">
                    @if ($messages->isEmpty())
                        <div class="flex min-h-[315px] flex-col items-center justify-center text-center">
                            <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-500 to-violet-600 text-white shadow-lg shadow-indigo-600/20">
                                <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                    <path d="M12 3.75c4.56 0 8.25 3.13 8.25 7 0 3.86-3.69 7-8.25 7a9.8 9.8 0 0 1-3.78-.75L4 18.75l1.4-3.6A6.5 6.5 0 0 1 3.75 10.75c0-3.87 3.69-7 8.25-7Z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                                    <path d="M8.5 11h.01M12 11h.01M15.5 11h.01" stroke-linecap="round" stroke-width="2.2" />
                                </svg>
                            </span>
                            <h2 class="mt-5 text-lg font-extrabold text-slate-900">Mulai konsultasi keuangan</h2>
                            <p class="mt-2 max-w-md text-sm leading-6 text-slate-500">AI menggunakan ringkasan akun, transaksi, target, tabungan, utang, dan wishlist Anda untuk memberi saran yang relevan.</p>

                            <div class="mt-5 grid w-full max-w-xl gap-2 sm:grid-cols-2">
                                <button type="button" class="js-ai-prompt rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-left text-sm font-semibold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700" data-prompt="Bagaimana posisi keuangan saya saat ini dan apa prioritas yang paling penting?">
                                    Evaluasi posisi keuangan
                                </button>
                                <button type="button" class="js-ai-prompt rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-left text-sm font-semibold text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700" data-prompt="Susun rencana keuangan 30 hari agar tabungan dan pelunasan utang tetap aman.">
                                    Rencana keuangan 30 hari
                                </button>
                            </div>
                        </div>
                    @else
                        @foreach ($messages as $chat)
                            @if ($chat->role === 'user')
                                <div class="flex justify-end">
                                    <div class="max-w-[85%] rounded-2xl rounded-br-md bg-indigo-600 px-4 py-3 text-sm leading-6 text-white shadow-sm sm:max-w-[70%]">
                                        {{ $chat->content }}
                                    </div>
                                </div>
                            @else
                                <div class="flex items-start gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                            <path d="M12 3.75c4.56 0 8.25 3.13 8.25 7 0 3.86-3.69 7-8.25 7a9.8 9.8 0 0 1-3.78-.75L4 18.75l1.4-3.6A6.5 6.5 0 0 1 3.75 10.75c0-3.87 3.69-7 8.25-7Z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                                        </svg>
                                    </span>
                                    <div class="max-w-[85%] rounded-2xl rounded-tl-md border border-slate-200 bg-slate-50 px-4 py-3 text-sm leading-6 text-slate-700 sm:max-w-[75%]">
                                        {!! nl2br(e($chat->content)) !!}
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    @endif
                </div>

                <form id="ai-chat-form" action="{{ route('ai-consultant.store') }}" method="POST" class="border-t border-slate-100 bg-slate-50/60 p-4 sm:p-5">
                    @csrf
                    <div class="flex items-end gap-3">
                        <label for="message" class="sr-only">Pertanyaan untuk konsultan AI</label>
                        <textarea id="message" name="message" rows="2" maxlength="2000" required placeholder="Tanyakan kondisi keuangan, anggaran, atau strategi pelunasan utang..." class="block min-h-[52px] flex-1 resize-none rounded-xl border-slate-300 bg-white text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('message') }}</textarea>
                        <button id="ai-send-button" type="submit" class="inline-flex h-[52px] w-[52px] shrink-0 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-lg shadow-indigo-600/15 transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2" aria-label="Kirim pesan">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path d="m21 3-7.5 18-3.25-7.25L3 10.5 21 3Z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" />
                                <path d="m10.25 13.75 4.25-4.25" stroke-linecap="round" stroke-width="1.7" />
                            </svg>
                        </button>
                    </div>
                    <p class="mt-2 text-xs text-slate-400">AI dapat melakukan kesalahan. Gunakan sebagai saran awal, bukan keputusan keuangan mutlak.</p>
                </form>
            </section>
        </div>
    </div>

    @push('scripts')
        <script>
            document.querySelectorAll('.js-ai-prompt').forEach((button) => {
                button.addEventListener('click', () => {
                    document.getElementById('message').value = button.dataset.prompt;
                    document.getElementById('message').focus();
                });
            });

            const chatMessages = document.getElementById('chat-messages');
            if (chatMessages) {
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }

            document.getElementById('ai-chat-form')?.addEventListener('submit', () => {
                const button = document.getElementById('ai-send-button');
                button.disabled = true;
                button.classList.add('opacity-60');
            });
        </script>
    @endpush
</x-app-layout>
