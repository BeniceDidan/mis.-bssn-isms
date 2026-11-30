<div class="w-full">
    {{-- Logo dan nama hanya tampil di layar sempit; di layar lebar sudah ada
         di panel kiri halaman login. --}}
    <div class="mb-8 flex items-center gap-3 lg:hidden">
        <img
            src="{{ asset('images/kominfo-logo.png') }}"
            alt="Logo Kominfo"
            class="h-9 w-9 object-contain"
            onerror="this.style.display='none'"
        >
        <div class="leading-tight">
            <p class="text-[15px] font-semibold text-gray-900">BSSN ISMS</p>
            <p class="text-xs text-gray-500">Manajemen SPBE</p>
        </div>
    </div>

    <h2 class="text-xl font-medium text-gray-900">Masuk</h2>
    <p class="mt-1 text-sm text-gray-500">Pakai akun yang diberikan admin modul.</p>

    @if (session('status'))
        <div class="mt-6 rounded-lg border border-brand-200 bg-brand-50 px-4 py-3 text-sm text-brand-700">
            {{ session('status') }}
        </div>
    @endif

    <form wire:submit="authenticate" class="mt-6 space-y-4">
        <div>
            <label class="mb-1.5 block text-sm font-medium text-gray-700">Email atau Username</label>
            <input
                type="text"
                wire:model="login"
                autofocus
                autocomplete="username"
                autocapitalize="none"
                autocorrect="off"
                spellcheck="false"
                class="h-10 w-full rounded-lg border border-slate-200 bg-white px-3 text-sm"
            >
            @error('login') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="mb-1.5 block text-sm font-medium text-gray-700">Kata Sandi</label>
            <input
                type="password"
                wire:model="password"
                autocomplete="current-password"
                class="h-10 w-full rounded-lg border border-slate-200 bg-white px-3 text-sm"
            >
            @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-center justify-between">
            <label class="flex cursor-pointer items-center gap-2 text-sm text-gray-600">
                <input type="checkbox" wire:model="remember" class="rounded border-gray-300">
                Ingat saya
            </label>
            <button type="button" @click="mode = 'forgot'" class="text-sm text-brand-700 transition-colors duration-150 hover:text-brand-900">
                Lupa kata sandi?
            </button>
        </div>

        <button
            type="submit"
            class="h-10 w-full rounded-lg bg-brand-700 px-4 text-sm font-medium text-white transition-colors duration-150 ease-spring hover:bg-brand-800 active:scale-[0.98]"
        >
            <span wire:loading.remove wire:target="authenticate">Masuk</span>
            <span wire:loading wire:target="authenticate">Memproses…</span>
        </button>
    </form>
</div>
