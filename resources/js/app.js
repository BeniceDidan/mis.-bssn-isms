import { startTour, startModuleTour, resumeTourIfActive } from './tour';
import { startAiTour } from './ai-tour';
import { pointFromUrl, prefillFromUrl } from './point';

// Exposed globally so the topbar's plain onclick="startTour()" (and each
// module page's "Tutorial Modul Ini" button) can reach these without needing
// their own Alpine component. Module scripts run after HTML parsing (like
// defer), so DOMContentLoaded may have already fired by the time this
// executes — check readyState instead of blindly listening.
window.startTour = startTour;
window.startModuleTour = startModuleTour;
window.startAiTour = startAiTour;
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', resumeTourIfActive);
    document.addEventListener('DOMContentLoaded', pointFromUrl);
    document.addEventListener('DOMContentLoaded', prefillFromUrl);
} else {
    resumeTourIfActive();
    pointFromUrl();
    prefillFromUrl();
}

// Alpine store bersama (pencarian, lembar konfirmasi) didaftarkan pada
// instance Alpine bawaan Livewire.
document.addEventListener('alpine:init', () => {
    // A single global iOS-style confirmation sheet, shared by every
    // destructive/important action across all 6 modules — replaces the
    // browser's native wire:confirm() popup (which looks "jadul" and
    // breaks the liquid-glass theme). Usage in Blade:
    //   x-on:click="if (await $store.confirm.ask('Judul', 'Pesan', 'danger')) $wire.archive(1)"
    // ask() resolves the returned promise with true/false once the user
    // picks a button in the <x-confirm-sheet /> mounted in layouts/app.
    // Backs the topbar's search trigger and the floating search panel
    // (mounted once at the layout root, outside the header) — a store
    // instead of local x-data because the trigger and the panel are no
    // longer the same element in the DOM. See resources/views/livewire/
    // global-search.blade.php for why: it used to be a single component
    // with x-teleport="body" wrapping the results, but every Livewire
    // re-render (on each debounced keystroke) had Alpine re-teleport a
    // fresh copy instead of patching the existing one, leaving stale
    // orphaned overlays behind in <body> and losing focus/keydown
    // bindings on the "live" one. Same fix confirm-sheet already uses.
    Alpine.store('search', {
        open: false,
    });

    Alpine.store('confirm', {
        open: false,
        title: '',
        message: '',
        tone: 'default',
        _resolve: null,
        ask(title, message, tone = 'default') {
            this.title = title;
            this.message = message;
            this.tone = tone;
            this.open = true;

            return new Promise((resolve) => {
                this._resolve = resolve;
            });
        },
        confirm() {
            this.open = false;
            this._resolve?.(true);
        },
        cancel() {
            this.open = false;
            this._resolve?.(false);
        },
    });

});
