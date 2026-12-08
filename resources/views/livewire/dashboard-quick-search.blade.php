<div class="bg-zinc-900/90 rounded-xl border border-zinc-800 shadow-lg shadow-black/20 overflow-hidden">
    <div class="p-6 border-b border-zinc-800 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="text-base font-bold tracking-tight text-white">Pencarian Instan &amp; Filter Cepat Inventaris</h2>
                    <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-orange-500/15 text-orange-400 border border-orange-500/30">
                        <span class="w-1.5 h-1.5 rounded-full bg-orange-400 animate-pulse"></span>
                        LIVEWIRE
                    </span>
                </div>
                <p class="text-xs text-zinc-400 mt-0.5">Cari berdasarkan nama barang atau kode SKU (cth: <span class="font-mono text-orange-400">ITM-0001</span>) secara real-time</p>
            </div>
            <div class="flex items-center gap-2 self-start sm:self-auto">
                <span wire:loading class="text-xs font-semibold text-orange-400 animate-pulse">Memuat...</span>
                <span class="text-xs font-semibold px-3 py-1 rounded-full bg-zinc-800 text-zinc-300 border border-zinc-700 tabular-nums">
                    {{ $items->count() }} dari {{ $totalMatches }} Item
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
            <div class="md:col-span-5 relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-zinc-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text"
                       wire:model.live.debounce.250ms="search"
                       id="dash-search"
                       placeholder="Ketik nama barang atau kode SKU..."
                       class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-zinc-800 bg-zinc-950 text-sm text-zinc-100 placeholder-zinc-500 focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/30 transition-all">
            </div>

            <div class="md:col-span-3">
                <select wire:model.live="categoryId"
                        id="dash-category"
                        class="w-full py-2.5 px-3.5 rounded-lg border border-zinc-800 bg-zinc-950 text-sm text-zinc-100 focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/30 transition-all">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" wire:key="cat-opt-{{ $category->id }}">
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-4 flex flex-wrap items-center gap-1.5">
                @foreach (['' => 'Semua', 'in_stock' => 'Stok Aman', 'low_stock' => 'Menipis', 'out_of_stock' => 'Habis'] as $stKey => $stLabel)
                    <button type="button"
                            wire:click="setStatus('{{ $stKey }}')"
                            wire:key="pill-{{ $stKey ?: 'all' }}"
                            class="px-3 py-2 rounded-lg text-xs transition-all duration-150 ease-out active:scale-[0.97] {{ $status === $stKey ? 'bg-orange-500 text-zinc-950 font-semibold' : 'bg-zinc-800 text-zinc-400 hover:text-white font-medium' }}">
                        {{ $stLabel }}
                    </button>
                @endforeach

                @if ($search !== '' || $categoryId !== '' || $status !== '')
                    <button type="button"
                            wire:click="resetFilters"
                            class="px-2.5 py-2 rounded-lg text-xs font-semibold text-rose-400 bg-rose-500/15 border border-rose-500/30 hover:bg-rose-500/25 transition-all duration-150 active:scale-[0.97]"
                            title="Reset Filter">
                        Reset
                    </button>
                @endif
            </div>
        </div>
    </div>

    <div wire:loading.delay.shortest class="p-4 space-y-2.5 border-b border-zinc-800/80">
        <div class="animate-pulse bg-zinc-800/70 rounded-lg h-10 w-full"></div>
        <div class="animate-pulse bg-zinc-800/70 rounded-lg h-10 w-full"></div>
        <div class="animate-pulse bg-zinc-800/70 rounded-lg h-10 w-full"></div>
        <div class="animate-pulse bg-zinc-800/70 rounded-lg h-10 w-full"></div>
    </div>

    <div class="overflow-x-auto" wire:loading.class="opacity-60">
        <table class="w-full text-left text-sm text-zinc-300">
            <thead class="bg-zinc-950/70 text-zinc-400 text-xs uppercase tracking-wider border-b border-zinc-800">
                <tr>
                    <th class="py-3 px-5">SKU &amp; Barang</th>
                    <th class="py-3 px-4">Kategori</th>
                    <th class="py-3 px-4 text-center">Status Stok</th>
                    <th class="py-3 px-4 text-center">Batas Min</th>
                    <th class="py-3 px-5 text-center">Tindak Lanjut</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $qItem)
                    <tr wire:key="dash-item-{{ $qItem->id }}" class="group border-b border-zinc-800/80 transition-colors duration-150 hover:bg-zinc-800/50">
                        <td class="py-3.5 px-5">
                            <div class="flex items-center gap-3">
                                @if ($qItem->image_url)
                                    <img src="{{ $qItem->image_url }}" alt="{{ $qItem->name }}" class="w-10 h-10 rounded-lg bg-zinc-800 border border-zinc-700 object-cover group-hover:scale-105 transition-transform duration-200 shrink-0">
                                @else
                                    <div class="w-10 h-10 rounded-lg bg-zinc-800 border border-zinc-700 flex items-center justify-center text-orange-400 group-hover:scale-105 transition-transform duration-200 shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                        </svg>
                                    </div>
                                @endif
                                <div>
                                    <a href="{{ route('items.show', $qItem) }}" class="text-white font-medium hover:text-orange-400 transition block">
                                        {{ $qItem->name }}
                                    </a>
                                    <span class="font-mono text-xs text-zinc-400">#{{ $qItem->sku }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center bg-zinc-800 text-zinc-300 border border-zinc-700 rounded-md px-2.5 py-1 text-xs font-medium">
                                {{ $qItem->category?->name ?? '-' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-center tabular-nums">
                            @if ($qItem->isOutOfStock())
                                <span class="inline-flex items-center bg-red-500/15 text-red-400 border border-red-500/30 font-medium px-2.5 py-1 rounded-full text-xs">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-400 animate-pulse mr-1.5"></span>
                                    0 (Habis)
                                </span>
                            @elseif ($qItem->isLowStock())
                                <span class="inline-flex items-center bg-amber-500/15 text-amber-400 border border-amber-500/30 font-medium px-2.5 py-1 rounded-full text-xs">
                                    {{ $qItem->stock }} {{ $qItem->unitLabel() }} (Menipis)
                                </span>
                            @else
                                <span class="inline-flex items-center bg-emerald-500/15 text-emerald-400 border border-emerald-500/30 font-medium px-2.5 py-1 rounded-full text-xs">
                                    {{ $qItem->stock }} {{ $qItem->unitLabel() }} (Aman)
                                </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-center text-xs font-semibold text-zinc-400 tabular-nums">
                            {{ $qItem->min_stock ?? 5 }} {{ $qItem->unitLabel() }}
                        </td>
                        <td class="py-3.5 px-5 text-center whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <button type="button"
                                        wire:click="$dispatch('open-quick-stock', { itemId: {{ $qItem->id }}, type: '{{ ($qItem->isOutOfStock() || $qItem->isLowStock()) ? 'in' : 'out' }}' })"
                                        class="text-xs px-3 py-1.5 rounded-lg transition-all duration-150 active:scale-[0.97] {{ ($qItem->isOutOfStock() || $qItem->isLowStock()) ? 'bg-orange-500 hover:bg-orange-600 text-zinc-950 font-semibold' : 'bg-zinc-800 hover:bg-zinc-700 text-zinc-200 border border-zinc-700 font-medium' }}">
                                    {{ ($qItem->isOutOfStock() || $qItem->isLowStock()) ? '+ Restok Cepat' : 'Mutasi Cepat' }}
                                </button>
                                <a href="{{ route('items.show', $qItem) }}"
                                   class="text-zinc-400 hover:text-white border border-zinc-800 hover:border-zinc-700 text-xs px-3 py-1.5 rounded-lg transition-all duration-150 active:scale-[0.97]">
                                    Detail
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-xs text-zinc-400">
                            Tidak ada barang yang cocok dengan pencarian atau filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
