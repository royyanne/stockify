<div>
    @if ($isOpen)
        <div x-data="{ shown: false }"
             x-init="$nextTick(() => shown = true)"
             x-show="shown"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-xs p-4">
            <div x-show="shown"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                 x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                 class="bg-zinc-900 rounded-xl border border-zinc-800 shadow-2xl w-full max-w-lg p-6 sm:p-7 space-y-5 relative text-zinc-100">
                <div class="flex items-center justify-between border-b border-zinc-800 pb-4">
                    <div>
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-orange-500/15 text-orange-400 border border-orange-500/30 mb-1">
                            Livewire Quick Action
                        </span>
                        <h3 class="text-lg font-bold text-white">Mutasi Stok Cepat</h3>
                    </div>
                    <button type="button" wire:click="closeModal" class="p-2 rounded-lg text-zinc-400 hover:text-white hover:bg-zinc-800 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                @if ($errorMessage)
                    <div class="p-3.5 rounded-lg bg-rose-500/15 border border-rose-500/30 text-rose-400 text-xs font-semibold">
                        {{ $errorMessage }}
                    </div>
                @endif

                <form wire:submit="save" class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-1.5">
                            Barang Inventaris <span class="text-rose-400">*</span>
                        </label>
                        <select wire:model.live="itemId" required
                                class="w-full px-3.5 py-2.5 rounded-lg border border-zinc-800 bg-zinc-950 text-sm text-zinc-100 focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/30">
                            <option value="">-- Pilih Barang --</option>
                            @foreach ($items as $item)
                                <option value="{{ $item->id }}" wire:key="lw-item-{{ $item->id }}">
                                    [{{ $item->sku }}] {{ $item->name }} (Stok: {{ $item->stock }} {{ $item->unitLabel() }})
                                </option>
                            @endforeach
                        </select>
                        @error('itemId') <p class="mt-1 text-xs font-semibold text-rose-400">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <label class="flex items-center gap-2.5 p-3 rounded-lg border cursor-pointer transition {{ $type === 'in' ? 'border-emerald-500/60 bg-emerald-500/10 text-emerald-300' : 'border-zinc-800 bg-zinc-950 text-zinc-300' }}">
                            <input type="radio" wire:model.live="type" value="in" class="text-orange-500">
                            <span class="text-xs font-semibold">Stok Masuk (+)</span>
                        </label>
                        <label class="flex items-center gap-2.5 p-3 rounded-lg border cursor-pointer transition {{ $type === 'out' ? 'border-rose-500/60 bg-rose-500/10 text-rose-300' : 'border-zinc-800 bg-zinc-950 text-zinc-300' }}">
                            <input type="radio" wire:model.live="type" value="out" class="text-orange-500">
                            <span class="text-xs font-semibold">Stok Keluar (-)</span>
                        </label>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-1.5">
                                Kuantitas <span class="text-rose-400">*</span>
                            </label>
                            <input type="number" wire:model.live="quantity" min="1" required
                                   class="w-full px-3.5 py-2.5 rounded-lg border border-zinc-800 bg-zinc-950 text-sm font-bold text-white tabular-nums focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/30">
                            @error('quantity') <p class="mt-1 text-xs font-semibold text-rose-400">{{ $message }}</p> @enderror
                        </div>

                        <div class="p-3 rounded-lg bg-zinc-950 border border-zinc-800 flex flex-col justify-center">
                            <span class="text-[10px] font-semibold uppercase text-zinc-500">Estimasi Stok Akhir</span>
                            @if ($selectedItem)
                                @php
                                    $est = $type === 'in' ? ($selectedItem->stock + max(0, $quantity)) : ($selectedItem->stock - max(0, $quantity));
                                @endphp
                                <span class="text-lg font-bold tabular-nums {{ $est < 0 ? 'text-rose-400' : 'text-orange-400' }}">
                                    {{ $selectedItem->stock }} &rarr; {{ $est }} {{ $selectedItem->unitLabel() }}
                                </span>
                            @else
                                <span class="text-sm font-semibold text-zinc-500">-</span>
                            @endif
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-1.5">
                            Alasan Mutasi (Opsional)
                        </label>
                        <select wire:model="reasonCode"
                                class="w-full px-3.5 py-2.5 rounded-lg border border-zinc-800 bg-zinc-950 text-sm text-zinc-100 focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/30">
                            <option value="">-- Mutasi Normal --</option>
                            @foreach (\App\Models\StockOpname::REASON_CODES as $code => $label)
                                <option value="{{ $code }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-1.5">
                            Catatan
                        </label>
                        <input type="text" wire:model="notes" placeholder="Catatan singkat mutasi..."
                               class="w-full px-3.5 py-2.5 rounded-lg border border-zinc-800 bg-zinc-950 text-sm text-zinc-100 placeholder-zinc-500 focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/30">
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-zinc-800">
                        <button type="button" wire:click="closeModal" class="px-4 py-2.5 rounded-lg text-xs font-semibold text-zinc-300 bg-zinc-800 hover:bg-zinc-700 border border-zinc-700 transition-all duration-150 active:scale-[0.97]">
                            Batal
                        </button>
                        <button type="submit" wire:loading.attr="disabled"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg text-xs font-semibold text-zinc-950 bg-orange-500 hover:bg-orange-600 focus:ring-2 focus:ring-orange-500 transition-all duration-150 active:scale-[0.97]">
                            <span wire:loading.remove wire:target="save">Simpan Mutasi</span>
                            <span wire:loading wire:target="save">Menyimpan...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
