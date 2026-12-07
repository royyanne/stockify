<div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
    <div class="p-6 border-b border-slate-100 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div class="flex items-center gap-2.5">
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="text-base font-extrabold text-slate-900">Pencarian Instan & Filter Cepat Inventaris</h2>
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-black uppercase bg-indigo-50 text-indigo-700 border border-indigo-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 animate-pulse"></span>
                            Livewire
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">Cari berdasarkan nama barang atau kode SKU (cth: <span class="font-mono text-indigo-600">ITM-0001</span>) secara real-time</p>
                </div>
            </div>
            <div class="flex items-center gap-2 self-start sm:self-auto">
                <span wire:loading class="text-xs font-bold text-indigo-600 animate-pulse">Memuat...</span>
                <span class="text-xs font-bold px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-100">
                    {{ $items->count() }} dari {{ $totalMatches }} Item
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
            <div class="md:col-span-5 relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text"
                       wire:model.live.debounce.250ms="search"
                       id="dash-search"
                       placeholder="Ketik nama barang atau kode SKU..."
                       class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/15 transition-all">
            </div>

            <div class="md:col-span-3">
                <select wire:model.live="categoryId"
                        id="dash-category"
                        class="w-full py-2.5 px-3.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-800 focus:outline-none focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/15 transition-all">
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
                            class="px-3 py-2 rounded-xl text-xs font-bold transition {{ $status === $stKey ? 'bg-indigo-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        {{ $stLabel }}
                    </button>
                @endforeach

                @if ($search !== '' || $categoryId !== '' || $status !== '')
                    <button type="button"
                            wire:click="resetFilters"
                            class="px-2.5 py-2 rounded-xl text-xs font-bold text-rose-600 bg-rose-50 hover:bg-rose-100 transition"
                            title="Reset Filter">
                        Reset
                    </button>
                @endif
            </div>
        </div>
    </div>

    <div class="overflow-x-auto" wire:loading.class="opacity-60">
        <table class="w-full text-left text-sm text-slate-600">
            <thead class="bg-slate-50/80 text-[11px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-100">
                <tr>
                    <th class="py-3 px-5">SKU & Barang</th>
                    <th class="py-3 px-4">Kategori</th>
                    <th class="py-3 px-4 text-center">Status Stok</th>
                    <th class="py-3 px-4 text-center">Batas Min</th>
                    <th class="py-3 px-5 text-center">Tindak Lanjut</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($items as $qItem)
                    <tr wire:key="dash-item-{{ $qItem->id }}" class="hover:bg-indigo-50/20 transition-colors">
                        <td class="py-3.5 px-5">
                            <div class="flex items-center gap-3">
                                @if ($qItem->image_url)
                                    <img src="{{ $qItem->image_url }}" alt="{{ $qItem->name }}" class="w-9 h-9 rounded-xl object-cover border border-slate-200 shrink-0">
                                @else
                                    <div class="w-9 h-9 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-400 shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                        </svg>
                                    </div>
                                @endif
                                <div>
                                    <a href="{{ route('items.show', $qItem) }}" class="font-bold text-slate-900 hover:text-indigo-600 transition block">
                                        {{ $qItem->name }}
                                    </a>
                                    <span class="text-[11px] font-mono text-indigo-600 font-semibold">#{{ $qItem->sku }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                                {{ $qItem->category?->name ?? '-' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            @if ($qItem->isOutOfStock())
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-black bg-rose-50 text-rose-700 border border-rose-200">
                                    0 (Habis)
                                </span>
                            @elseif ($qItem->isLowStock())
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-black bg-amber-50 text-amber-700 border border-amber-200">
                                    {{ $qItem->stock }} Unit (Menipis)
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-black bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    {{ $qItem->stock }} Unit (Aman)
                                </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-center text-xs font-bold text-slate-500">
                            {{ $qItem->min_stock ?? 5 }} Unit
                        </td>
                        <td class="py-3.5 px-5 text-center whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <button type="button"
                                        wire:click="$dispatch('open-quick-stock', { itemId: {{ $qItem->id }}, type: '{{ ($qItem->isOutOfStock() || $qItem->isLowStock()) ? 'in' : 'out' }}' })"
                                        class="px-2.5 py-1 rounded-lg text-xs font-bold {{ ($qItem->isOutOfStock() || $qItem->isLowStock()) ? 'text-white bg-indigo-600 hover:bg-indigo-700' : 'text-indigo-700 bg-indigo-50 hover:bg-indigo-100' }} transition">
                                    {{ ($qItem->isOutOfStock() || $qItem->isLowStock()) ? '+ Restok Cepat' : 'Mutasi Cepat' }}
                                </button>
                                <a href="{{ route('items.show', $qItem) }}"
                                   class="px-2.5 py-1 rounded-lg text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">
                                    Detail
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-xs text-slate-400">
                            Tidak ada barang yang cocok dengan pencarian atau filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
