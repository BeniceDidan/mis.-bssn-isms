<div x-data="{ show: @entangle('show') }" @keydown.escape.window="show && $wire.close()">
    <div
        x-show="show"
        x-transition:enter="transition ease-out duration-250"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 p-4 "
        wire:click.self="close"
    >
        <div
            x-show="show"
            x-transition:enter="transition ease-spring duration-200"
            x-transition:enter-start="opacity-0 translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-2"
            class="glass-panel max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl shadow-2xl"
        >
            <form wire:submit="save">
                <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
                    <h2 class="text-lg font-medium text-gray-900">
                        {{ $riskId ? 'Ubah Risiko' : 'Risiko Baru' }}
                    </h2>
                    <button type="button" wire:click="close" data-tour="modal-close" class="rounded-lg p-1.5 text-gray-400 transition duration-150 ease-spring hover:bg-slate-50 hover:text-gray-600">
                        <x-heroicon-o-x-mark class="h-5 w-5" />
                    </button>
                </div>

                <div class="space-y-4 px-6 py-5" data-tour="form-body">
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">Judul Risiko</label>
                        <input type="text" wire:model="title" class="w-full rounded-md border-gray-300 text-sm focus:border-brand-500 focus:ring-brand-500 transition-colors duration-150">
                        @error('title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700">Aset Terkait</label>
                            <select wire:model.live="asset_id" class="w-full rounded-md border-gray-300 text-sm focus:border-brand-500 focus:ring-brand-500 transition-colors duration-150">
                                <option value="">Tidak terkait aset spesifik</option>
                                @foreach ($assets as $assetOption)
                                    <option value="{{ $assetOption->id }}">{{ $assetOption->name }} ({{ $assetOption->asset_code }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700">Kategori Risiko</label>
                            <select wire:model="category" class="w-full rounded-md border-gray-300 text-sm focus:border-brand-500 focus:ring-brand-500 transition-colors duration-150">
                                <option value="">Pilih kategori...</option>
                                @foreach ($categories as $categoryOption)
                                    <option value="{{ $categoryOption->value }}">{{ $categoryOption->label() }}</option>
                                @endforeach
                            </select>
                            @error('category') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">Sumber Ancaman</label>
                        <input type="text" wire:model="threat_source" class="w-full rounded-md border-gray-300 text-sm focus:border-brand-500 focus:ring-brand-500 transition-colors duration-150">
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">Kerentanan</label>
                        <textarea wire:model="vulnerability" rows="2" class="w-full rounded-md border-gray-300 text-sm focus:border-brand-500 focus:ring-brand-500 transition-colors duration-150"></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700">Kemungkinan</label>
                            <select wire:model.live="likelihood" class="w-full rounded-md border-gray-300 text-sm focus:border-brand-500 focus:ring-brand-500 transition-colors duration-150">
                                <option value="">Pilih tingkat...</option>
                                @foreach ($levels as $levelOption)
                                    <option value="{{ $levelOption->value }}">{{ $levelOption->label() }}</option>
                                @endforeach
                            </select>
                            @error('likelihood') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700">Dampak</label>
                            <select wire:model.live="impact" class="w-full rounded-md border-gray-300 text-sm focus:border-brand-500 focus:ring-brand-500 transition-colors duration-150">
                                <option value="">Pilih tingkat...</option>
                                @foreach ($levels as $levelOption)
                                    <option value="{{ $levelOption->value }}">{{ $levelOption->label() }}</option>
                                @endforeach
                            </select>
                            @error('impact') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    @if ($level = $this->previewLevel())
                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700">Level Risiko</label>
                            <div class="flex h-[38px] items-center rounded-md border border-gray-200 bg-gray-50 px-3">
                                <span class="inline-flex rounded-full px-2 py-0.5 text-xs font-medium {{ $level->chipClasses() }}">{{ $level->label() }}</span>
                            </div>
                        </div>
                    @endif

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700">Pemilik Risiko</label>
                            <input type="text" wire:model="risk_owner" class="w-full rounded-md border-gray-300 text-sm focus:border-brand-500 focus:ring-brand-500 transition-colors duration-150">
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700">Strategi Penanganan</label>
                            <select wire:model="treatment_strategy" class="w-full rounded-md border-gray-300 text-sm focus:border-brand-500 focus:ring-brand-500 transition-colors duration-150">
                                <option value="">Pilih strategi...</option>
                                @foreach ($treatmentStrategies as $strategyOption)
                                    <option value="{{ $strategyOption->value }}">{{ $strategyOption->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700">Status</label>
                            <select wire:model="status" class="w-full rounded-md border-gray-300 text-sm focus:border-brand-500 focus:ring-brand-500 transition-colors duration-150">
                                @foreach ($statuses as $statusOption)
                                    <option value="{{ $statusOption->value }}">{{ $statusOption->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <x-form-more>
                        <div>
                            <x-personnel-select wire:model.live="personnel_ref" :value="$personnel_ref" />
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700">Tanggal Identifikasi</label>
                            <input type="date" wire:model="identified_at" class="w-full rounded-md border-gray-300 text-sm focus:border-brand-500 focus:ring-brand-500 transition-colors duration-150">
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700">Tinjauan Berikutnya</label>
                            <input type="date" wire:model="review_due_at" class="w-full rounded-md border-gray-300 text-sm focus:border-brand-500 focus:ring-brand-500 transition-colors duration-150">
                            @error('review_due_at') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <div class="mb-2 flex items-center justify-between">
                                <label class="text-sm font-medium text-gray-700">Kolom Tambahan</label>
                                <button type="button" wire:click="addDynamicRow" class="group inline-flex items-center gap-1 text-xs font-medium text-brand-600 transition-colors duration-150 hover:text-brand-700">
                                    <x-heroicon-o-plus class="h-3.5 w-3.5 transition-transform duration-150 group-hover:rotate-90" /> Tambah Kolom
                                </button>
                            </div>

                            <div class="space-y-2">
                                @foreach ($dynamicRows as $index => $row)
                                    <div class="flex items-center gap-2" wire:key="risk-dynamic-row-{{ $index }}">
                                        <input
                                            type="text"
                                            placeholder="Nama Kolom (mis. Risiko Residual)"
                                            wire:model="dynamicRows.{{ $index }}.key"
                                            class="w-2/5 rounded-md border-gray-300 text-sm focus:border-brand-500 focus:ring-brand-500 transition-colors duration-150"
                                        >
                                        <input
                                            type="text"
                                            placeholder="Nilai"
                                            wire:model="dynamicRows.{{ $index }}.value"
                                            class="flex-1 rounded-md border-gray-300 text-sm focus:border-brand-500 focus:ring-brand-500 transition-colors duration-150"
                                        >
                                        <button type="button" wire:click="removeDynamicRow({{ $index }})" class="rounded p-1.5 text-gray-400 transition duration-150 hover:bg-red-50 hover:text-red-600 active:scale-[0.98]">
                                            <x-heroicon-o-trash class="h-4 w-4" />
                                        </button>
                                    </div>
                                @endforeach

                                @if (empty($dynamicRows))
                                @endif
                            </div>
                        </div>
                    </x-form-more>
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-slate-200 px-6 py-4">
                    <button type="button" wire:click="close" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition duration-150 ease-spring hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="submit" class="rounded-lg bg-brand-700 px-4 py-2 text-sm font-medium text-white transition duration-150 ease-spring">
                        <span wire:loading.remove wire:target="save">Simpan</span>
                        <span wire:loading wire:target="save">Menyimpan...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
