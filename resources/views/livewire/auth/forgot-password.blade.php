<div class="w-full max-w-sm">
    <div class="mb-6">
        <h2 class="text-xl font-medium text-gray-900">Lupa kata sandi</h2>
        <p class="mt-1 text-sm text-gray-500">Masukkan email akun Anda, kami kirimkan tautan untuk mengatur ulang kata sandi.</p>
    </div>

    @if ($status)
        <div class="mb-4 rounded-lg border border-brand-200 bg-brand-50 px-4 py-3 text-sm text-brand-700">
            {{ $status }}
        </div>
    @endif

    <form wire:submit="sendResetLink" class="space-y-4">
        <div>
            <label class="mb-1.5 block text-sm font-medium text-gray-700">Email</label>
            <input
                type="email"
                wire:model="email"
                autofocus
                autocomplete="email"
                class="h-10 w-full rounded-lg border border-slate-200 bg-white px-3 text-sm"
            >
            @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <button
            type="submit"
            class="h-10 w-full rounded-lg bg-brand-700 px-4 text-sm font-medium text-white transition-colors duration-150 ease-spring hover:bg-brand-800"
        >
            <span wire:loading.remove wire:target="sendResetLink">Kirim Tautan Reset</span>
            <span wire:loading wire:target="sendResetLink">Mengirim…</span>
        </button>

        <button
            type="button"
            @click="mode = 'signin'"
            class="w-full text-center text-sm text-brand-700 transition-colors duration-150 hover:text-brand-900"
        >
            Kembali ke halaman masuk
        </button>
    </form>
</div>
