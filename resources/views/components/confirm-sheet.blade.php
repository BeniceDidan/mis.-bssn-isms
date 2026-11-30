<div
    x-data
    x-show="$store.confirm.open"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    x-cloak
    class="fixed inset-0 z-[70] flex items-center justify-center bg-slate-900/40 p-4 "
    @click.self="$store.confirm.cancel()"
    @keydown.escape.window="$store.confirm.cancel()"
>
    <div
        x-show="$store.confirm.open"
        x-transition:enter="transition ease-spring duration-200"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-2"
        class="glass-panel w-full max-w-sm rounded-2xl p-6 text-center shadow-2xl"
    >
        <div
            class="mx-auto flex h-12 w-12 items-center justify-center rounded-full transition-colors duration-300"
            x-bind:class="$store.confirm.tone === 'danger' ? 'bg-red-100' : 'bg-brand-100'"
        >
            <x-heroicon-o-question-mark-circle
                class="h-6 w-6 transition-colors duration-300"
                x-bind:class="$store.confirm.tone === 'danger' ? 'text-red-600' : 'text-brand-600'"
            />
        </div>

        <h3 class="mt-3 text-base font-semibold text-gray-900" x-text="$store.confirm.title"></h3>
        <p class="mt-1 text-sm text-gray-500" x-text="$store.confirm.message"></p>

        <div class="mt-5 flex gap-2">
            <button
                type="button"
                @click="$store.confirm.cancel()"
                class="flex-1 rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition duration-150 ease-spring hover:bg-slate-50"
            >
                Batal
            </button>
            <button
                type="button"
                @click="$store.confirm.confirm()"
                class="flex-1 rounded-lg px-4 py-2 text-sm font-medium text-white transition duration-150 ease-spring"
                x-bind:class="$store.confirm.tone === 'danger'
                    ? 'bg-brand-700 '
                    : 'bg-brand-700 '"
            >
                Ya, Lanjutkan
            </button>
        </div>
    </div>
</div>
