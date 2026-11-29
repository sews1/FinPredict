<div
    x-data="{
        success: @js(session('success')),
        error: @js(session('error')),
        validationErrors: @js($errors->all()),
        celebration: @js(session('celebration')),
        confirmationOpen: false,
        confirmationTitle: '',
        confirmationMessage: '',
        confirmationHref: null,
        confirmationForm: null,
        init() {
            window.addEventListener('confirm-action', (event) => {
                this.confirmationTitle = event.detail.title;
                this.confirmationMessage = event.detail.message;
                this.confirmationHref = event.detail.href ?? null;
                this.confirmationForm = event.detail.form ?? null;
                this.confirmationOpen = true;
            });
        },
        confirmAction() {
            this.confirmationOpen = false;
            if (this.confirmationHref) {
                window.location.href = this.confirmationHref;
            } else if (this.confirmationForm) {
                this.confirmationForm.submit();
            }
        }
    }"
    x-init="init()"
    class="relative z-[100]"
>
    <div class="pointer-events-none fixed inset-x-4 top-4 flex flex-col items-end gap-3 sm:left-auto sm:w-[420px]">
        <template x-if="success">
            <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)" x-show="show" x-transition.opacity.duration.250ms
                role="status" class="pointer-events-auto flex w-full items-start gap-3 rounded-2xl border border-emerald-200 bg-white p-4 shadow-xl shadow-slate-900/10">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path d="m5 12 4 4L19 6" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                    </svg>
                </span>
                <div class="min-w-0 flex-1 pt-0.5">
                    <p class="text-sm font-extrabold text-slate-900">Berhasil</p>
                    <p class="mt-1 text-sm leading-5 text-slate-600" x-text="success"></p>
                </div>
                <button type="button" @click="show = false" class="text-slate-400 transition hover:text-slate-700" aria-label="Tutup notifikasi">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path d="m6 6 12 12M18 6 6 18" stroke-linecap="round" stroke-width="1.8" />
                    </svg>
                </button>
            </div>
        </template>

        <template x-if="error || validationErrors.length">
            <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 7000)" x-show="show" x-transition.opacity.duration.250ms
                role="alert" class="pointer-events-auto flex w-full items-start gap-3 rounded-2xl border border-rose-200 bg-white p-4 shadow-xl shadow-slate-900/10">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-rose-100 text-rose-700">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path d="M12 8v4m0 4h.01M10.3 3.86 2.4 17.5a1.8 1.8 0 0 0 1.56 2.7h16.08a1.8 1.8 0 0 0 1.56-2.7L13.7 3.86a1.96 1.96 0 0 0-3.4 0Z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                    </svg>
                </span>
                <div class="min-w-0 flex-1 pt-0.5">
                    <p class="text-sm font-extrabold text-slate-900">Gagal</p>
                    <p class="mt-1 text-sm leading-5 text-slate-600" x-text="error || validationErrors[0]"></p>
                </div>
                <button type="button" @click="show = false" class="text-slate-400 transition hover:text-slate-700" aria-label="Tutup notifikasi">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path d="m6 6 12 12M18 6 6 18" stroke-linecap="round" stroke-width="1.8" />
                    </svg>
                </button>
            </div>
        </template>
    </div>

    <div x-show="confirmationOpen" x-cloak x-transition.opacity.duration.200ms
        class="fixed inset-0 z-[110] flex items-center justify-center bg-slate-950/50 p-4 backdrop-blur-sm"
        role="dialog" aria-modal="true" aria-labelledby="confirmation-title" @keydown.escape.window="confirmationOpen = false">
        <div x-show="confirmationOpen" x-transition.scale.duration.200ms
            class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-2xl">
            <div class="flex items-start gap-4">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <circle cx="12" cy="12" r="8.5" stroke-width="1.8" />
                        <path d="M9.5 9.25a2.5 2.5 0 0 1 4.85.85c0 1.65-2.35 2.05-2.35 3.65M12 16.75h.01" stroke-linecap="round" stroke-width="1.8" />
                    </svg>
                </span>
                <div>
                    <h2 id="confirmation-title" class="text-lg font-extrabold text-slate-900" x-text="confirmationTitle"></h2>
                    <p class="mt-2 text-sm leading-6 text-slate-500" x-text="confirmationMessage"></p>
                </div>
            </div>
            <div class="mt-6 flex gap-3 sm:justify-end">
                <button type="button" @click="confirmationOpen = false"
                    class="inline-flex h-11 flex-1 items-center justify-center rounded-xl border border-slate-200 bg-white px-4 text-sm font-bold text-slate-700 transition hover:bg-slate-50 sm:flex-none">
                    Tidak
                </button>
                <button type="button" @click="confirmAction()"
                    class="inline-flex h-11 flex-1 items-center justify-center rounded-xl bg-indigo-600 px-5 text-sm font-bold text-white shadow-lg shadow-indigo-600/15 transition hover:bg-indigo-700 sm:flex-none">
                    Ya
                </button>
            </div>
        </div>
    </div>

    <div x-show="celebration" x-cloak x-transition.opacity.duration.300ms
        class="fixed inset-0 z-[120] flex items-center justify-center bg-slate-950/60 p-4 backdrop-blur-sm"
        role="dialog" aria-modal="true" aria-labelledby="celebration-title" @keydown.escape.window="celebration = null">
        <div x-show="celebration" x-transition.scale.duration.300ms
            class="relative w-full max-w-md overflow-hidden rounded-3xl border border-white/20 bg-white p-7 text-center shadow-2xl">
            <div class="absolute inset-x-0 top-0 h-28 bg-gradient-to-br from-indigo-500 via-violet-500 to-fuchsia-500"></div>
            <div class="relative mx-auto flex h-20 w-20 items-center justify-center rounded-full border-8 border-white bg-emerald-100 text-emerald-600 shadow-lg">
                <svg class="h-9 w-9" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path d="m5 12 4 4L19 6" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" />
                </svg>
            </div>
            <p class="relative mt-5 text-xs font-extrabold uppercase tracking-[0.18em] text-indigo-600">Prestasi tercapai</p>
            <h2 id="celebration-title" class="relative mt-2 text-2xl font-extrabold tracking-tight text-slate-900" x-text="celebration?.title"></h2>
            <p class="relative mt-3 text-sm leading-6 text-slate-500" x-text="celebration?.message"></p>
            <button type="button" @click="celebration = null"
                class="relative mt-6 inline-flex h-11 w-full items-center justify-center rounded-xl bg-indigo-600 px-5 text-sm font-bold text-white shadow-lg shadow-indigo-600/15 transition hover:bg-indigo-700">
                Lanjutkan
            </button>
        </div>
    </div>
</div>
