<div>
    @if ($isOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/75 backdrop-blur-xs p-4">
            <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl w-full max-w-lg p-6 sm:p-7 space-y-5 relative">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <div>
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-black uppercase bg-indigo-50 text-indigo-700 border border-indigo-200 mb-1">
                            Livewire Quick Action
                        </span>
                        <h3 class="text-lg font-black text-slate-900">Mutasi Stok Cepat</h3>
                    </div>
                    <button type="button" wire:click="closeModal" class="p-2 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                @if ($errorMessage)
                    <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold">
                        {{ $errorMessage }}
                    </div>
                @endif

                <form wire:submit="save" class="space-y-4">
                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                            Barang Inventaris <span class="text-rose-500">*</span>
                        </label>
                        <select wire:model.live="itemId" required
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-900 focus:outline-none focus:border-indigo-600 focus:bg-white">
                            <option value="">-- Pilih Barang --</option>
                            @foreach ($items as $item)
                                <option value="{{ $item->id }}" wire:key="lw-item-{{ $item->id }}">
                                    [{{ $item->sku }}] {{ $item->name }} (Stok: {{ $item->stock }})
                                </option>
                            @endforeach
                        </select>
                        @error('itemId') <p class="mt-1 text-xs font-bold text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <label class="flex items-center gap-2.5 p-3 rounded-xl border-2 cursor-pointer transition {{ $type === 'in' ? 'border-emerald-500 bg-emerald-50/40' : 'border-slate-200' }}">
                            <input type="radio" wire:model.live="type" value="in" class="text-emerald-600">
                            <span class="text-xs font-extrabold text-slate-900">Stok Masuk (+)</span>
                        </label>
                        <label class="flex items-center gap-2.5 p-3 rounded-xl border-2 cursor-pointer transition {{ $type === 'out' ? 'border-rose-500 bg-rose-50/40' : 'border-slate-200' }}">
                            <input type="radio" wire:model.live="type" value="out" class="text-rose-600">
                            <span class="text-xs font-extrabold text-slate-900">Stok Keluar (-)</span>
                        </label>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                                Kuantitas <span class="text-rose-500">*</span>
                            </label>
                            <input type="number" wire:model.live="quantity" min="1" required
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm font-bold text-slate-900 focus:outline-none focus:border-indigo-600 focus:bg-white">
                            @error('quantity') <p class="mt-1 text-xs font-bold text-rose-600">{{ $message }}</p> @enderror
                        </div>

                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80 flex flex-col justify-center">
                            <span class="text-[10px] font-bold uppercase text-slate-400">Estimasi Stok Akhir</span>
                            @if ($selectedItem)
                                @php
                                    $est = $type === 'in' ? ($selectedItem->stock + max(0, $quantity)) : ($selectedItem->stock - max(0, $quantity));
                                @endphp
                                <span class="text-lg font-black {{ $est < 0 ? 'text-rose-600' : 'text-indigo-700' }}">
                                    {{ $selectedItem->stock }} &rarr; {{ $est }} Unit
                                </span>
                            @else
                                <span class="text-sm font-bold text-slate-400">-</span>
                            @endif
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                            Alasan Mutasi (Opsional)
                        </label>
                        <select wire:model="reasonCode"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-900 focus:outline-none focus:border-indigo-600 focus:bg-white">
                            <option value="">-- Mutasi Normal --</option>
                            @foreach (\App\Models\StockOpname::REASON_CODES as $code => $label)
                                <option value="{{ $code }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                            Catatan
                        </label>
                        <input type="text" wire:model="notes" placeholder="Catatan singkat mutasi..."
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-900 focus:outline-none focus:border-indigo-600 focus:bg-white">
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                        <button type="button" wire:click="closeModal" class="px-4 py-2.5 rounded-xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">
                            Batal
                        </button>
                        <button type="submit" wire:loading.attr="disabled"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-md transition">
                            <span wire:loading.remove wire:target="save">Simpan Mutasi</span>
                            <span wire:loading wire:target="save">Menyimpan...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
