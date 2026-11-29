<div x-data="{ show: @entangle('show') }">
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
            x-transition:enter="transition ease-spring duration-400"
            x-transition:enter-start="opacity-0 scale-75 translate-y-6"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-90 translate-y-4"
            class="glass-panel max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl shadow-2xl"
        >
            <form wire:submit="save">
                <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
                    <h2 class="text-lg font-semibold text-gray-900">
                        {{ $recordId ? 'Ubah Aset Pengetahuan' : 'Aset Pengetahuan Baru' }}
                    </h2>
                    <button type="button" wire:click="close" data-tour="modal-close" class="rounded-full p-1.5 text-gray-400 transition-all duration-300 ease-spring hover:bg-slate-50 hover:text-gray-600">
                        <x-heroicon-o-x-mark class="h-5 w-5" />
                    </button>
                </div>

                <div class="space-y-4 px-6 py-5" data-tour="form-body">
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">Nama Aset Pengetahuan</label>
                        <input type="text" wire:model="title" class="w-full rounded-lg border-slate-200 bg-white text-sm focus:border-brand-400 focus:ring-brand-400">
                        @error('title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700">Aset Terkait</label>
                            <select wire:model="asset_id" class="w-full rounded-lg border-slate-200 bg-white text-sm transition-all duration-300 ease-spring focus:border-brand-400 focus:ring-brand-400">
                                <option value="">Tidak terkait aset spesifik</option>
                                @foreach ($assets as $assetOption)
                                    <option value="{{ $assetOption->id }}">{{ $assetOption->asset_code }} &mdash; {{ $assetOption->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700">Jenis Pengetahuan</label>
                            <select wire:model="knowledge_type" class="w-full rounded-lg border-slate-200 bg-white text-sm transition-all duration-300 ease-spring focus:border-brand-400 focus:ring-brand-400">
                                <option value="">Pilih jenis...</option>
                                @foreach ($types as $typeOption)
                                    <option value="{{ $typeOption->value }}">{{ $typeOption->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700">Kategori Pengetahuan</label>
                            <input type="text" wire:model="category" class="w-full rounded-lg border-slate-200 bg-white text-sm focus:border-brand-400 focus:ring-brand-400">
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700">Unit Pemilik</label>
                            <input type="text" wire:model="owner_unit" class="w-full rounded-lg border-slate-200 bg-white text-sm focus:border-brand-400 focus:ring-brand-400">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700">Lampiran PDF</label>

                        @if ($existingDocumentPath)
                            <div class="flex items-center justify-between rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm">
                                <a href="{{ Illuminate\Support\Facades\Storage::disk('public')->url($existingDocumentPath) }}" target="_blank" class="flex items-center gap-2 truncate text-brand-700 hover:underline">
                                    <x-heroicon-o-document-text class="h-4 w-4 shrink-0" />
                                    <span class="truncate">{{ $existingDocumentName ?? 'Lihat dokumen' }}</span>
                                </a>
                                <button type="button" wire:click="removeDocument" class="ml-2 shrink-0 rounded p-1 text-gray-400 transition-all duration-150 hover:bg-red-50 hover:text-red-600 active:scale-90">
                                    <x-heroicon-o-trash class="h-4 w-4" />
                                </button>
                            </div>
                            <p class="mt-1 text-xs text-gray-400">Pilih file baru di bawah untuk menggantinya.</p>
                        @endif

                        <label class="mt-2 flex cursor-pointer items-center gap-3" x-data="{ name: '' }">
                            <span class="shrink-0 rounded-full bg-brand-100 px-3 py-2 text-sm font-medium text-brand-700 hover:bg-brand-200">Pilih PDF</span>
                            <span class="truncate text-sm text-gray-600" x-text="name || 'Belum ada berkas'">Belum ada berkas</span>
                            <input type="file" wire:model="document" accept="application/pdf" @change="name = $event.target.files[0]?.name || ''" class="sr-only">
                        </label>
                        @error('document') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        <div wire:loading wire:target="document" class="mt-1 text-xs text-gray-400">Mengunggah...</div>
                    </div>

                    <x-form-more>
                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700">Siapa yang Boleh Membaca</label>
                            <input
                                type="text"
                                list="knw-access-suggestions"
                                wire:model="access_level"
                                class="w-full rounded-lg border-slate-200 bg-white text-sm focus:border-brand-400 focus:ring-brand-400"
                            >
                            <datalist id="knw-access-suggestions">
                                <option value="Publik"><option value="Internal"><option value="Terbatas"><option value="Rahasia">
                            </datalist>
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700">Tanggal Pembaruan Terakhir</label>
                            <input type="date" wire:model="last_reviewed_at" class="w-full rounded-lg border-slate-200 bg-white text-sm focus:border-brand-400 focus:ring-brand-400">
                        </div>

                        <div data-tour="personnel-field">
                            <label class="mb-1 block text-sm font-medium text-gray-700">Kode Personil <span class="font-normal text-gray-400">(opsional)</span></label>
                            <input type="text" list="knowledge-personnel-suggestions" wire:model="personnel_ref" placeholder="Pilih atau ketik kode" class="w-full rounded-lg border-slate-200 bg-white text-sm focus:border-brand-400 focus:ring-brand-400">
                            <datalist id="knowledge-personnel-suggestions">
                                @foreach ($hrRisks as $hrRisk)
                                    <option value="{{ $hrRisk->personnel_ref }}">{{ $hrRisk->subject }} — {{ $hrRisk->record_code }}</option>
                                @endforeach
                            </datalist>
                            <p class="mt-1 text-[11px] text-gray-400">Kosongkan untuk dibuat otomatis.</p>
                        </div>

                        <div class="border-t border-slate-200 pt-4">
                            <label class="mb-1 block text-sm font-medium text-gray-700">Tautan Referensi</label>
                            <input type="url" wire:model="external_link" placeholder="https://..." class="w-full rounded-lg border-slate-200 bg-white text-sm focus:border-brand-400 focus:ring-brand-400">
                            @error('external_link') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            <p class="mt-1 text-xs text-gray-400">Isi tautan, unggah PDF, atau keduanya.</p>
                        </div>

                        <div class="border-t border-slate-200 pt-4">
                            <div class="mb-2 flex items-center justify-between">
                                <label class="text-sm font-medium text-gray-700">Kolom Tambahan</label>
                                <button type="button" wire:click="addDynamicRow" class="group inline-flex items-center gap-1 text-xs font-medium text-brand-600 transition-colors duration-150 hover:text-brand-700">
                                    <x-heroicon-o-plus class="h-3.5 w-3.5 transition-transform duration-150 group-hover:rotate-90" /> Tambah Kolom
                                </button>
                            </div>

                            <div class="space-y-2">
                                @foreach ($dynamicRows as $index => $row)
                                    <div class="flex items-center gap-2" wire:key="knw-dynamic-row-{{ $index }}">
                                        <input type="text" placeholder="Nama Kolom" wire:model="dynamicRows.{{ $index }}.key" class="w-2/5 rounded-lg border-slate-200 bg-white text-sm focus:border-brand-400 focus:ring-brand-400">
                                        <input type="text" placeholder="Nilai" wire:model="dynamicRows.{{ $index }}.value" class="flex-1 rounded-lg border-slate-200 bg-white text-sm focus:border-brand-400 focus:ring-brand-400">
                                        <button type="button" wire:click="removeDynamicRow({{ $index }})" class="rounded p-1.5 text-gray-400 transition-all duration-150 hover:bg-red-50 hover:text-red-600 active:scale-90">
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
                    <button type="button" wire:click="close" x-ripple class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-all duration-300 ease-spring hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="submit" x-ripple class="rounded-full bg-brand-700 px-4 py-2 text-sm font-medium text-white shadow-lg transition-all duration-300 ease-spring">
                        <span wire:loading.remove wire:target="save">Simpan</span>
                        <span wire:loading wire:target="save">Menyimpan...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
