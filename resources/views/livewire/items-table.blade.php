<div class="space-y-6">
    <!-- Search, Filter & Sorting Bar Card (Livewire Reactive) -->
    <div class="bg-zinc-900/90 rounded-xl border border-zinc-800 shadow-lg shadow-black/20 p-5 sm:p-6 space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3.5">

            <!-- Search Box (5 cols) -->
            <div class="lg:col-span-5 relative">
                <label for="search" class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-1.5">Pencarian Barang</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-zinc-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text"
                           wire:model.live.debounce.250ms="search"
                           id="search"
                           placeholder="Cari nama barang atau kode SKU..."
                           class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-zinc-800 bg-zinc-950 text-sm text-zinc-100 placeholder-zinc-500 focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/30 transition-all">
                </div>
            </div>

            <!-- Filter Kategori (3 cols) -->
            <div class="lg:col-span-3">
                <label for="category_id" class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-1.5">Kategori</label>
                <select wire:model.live="categoryId"
                        id="category_id"
                        class="w-full py-2.5 px-3.5 rounded-lg border border-zinc-800 bg-zinc-950 text-sm text-zinc-100 focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/30 transition-all">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" wire:key="item-cat-{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Status Stok (2 cols) -->
            <div class="lg:col-span-2">
                <label for="status" class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-1.5">Status Stok</label>
                <select wire:model.live="status"
                        id="status"
                        class="w-full py-2.5 px-3.5 rounded-lg border border-zinc-800 bg-zinc-950 text-sm text-zinc-100 focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/30 transition-all">
                    <option value="">Semua Status</option>
                    <option value="in_stock">Stok Aman</option>
                    <option value="low_stock">Stok Menipis</option>
                    <option value="out_of_stock">Stok Habis (0)</option>
                </select>
            </div>

            <!-- Sorting (2 cols) -->
            <div class="lg:col-span-2">
                <label for="sort" class="block text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-1.5">Urutkan</label>
                <select wire:model.live="sort"
                        id="sort"
                        class="w-full py-2.5 px-3.5 rounded-lg border border-zinc-800 bg-zinc-950 text-sm text-zinc-100 focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/30 transition-all">
                    <option value="latest">Terbaru</option>
                    <option value="name_asc">Nama (A - Z)</option>
                    <option value="name_desc">Nama (Z - A)</option>
                    <option value="stock_asc">Stok Terendah</option>
                    <option value="stock_desc">Stok Tertinggi</option>
                    @if (auth()->user()->isAdmin())
                        <option value="price_asc">Harga Termurah</option>
                        <option value="price_desc">Harga Termahal</option>
                    @endif
                </select>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-zinc-800 text-xs">
            <div class="flex items-center gap-2 text-zinc-400">
                <span>Menampilkan <strong class="text-white tabular-nums">{{ $items->count() }}</strong> dari <strong class="text-white tabular-nums">{{ $items->total() }}</strong> hasil</span>
                <span wire:loading class="text-orange-400 font-semibold animate-pulse">&bull; Memuat...</span>
            </div>

            @if ($search !== '' || $categoryId !== '' || $status !== '' || $sort !== 'latest')
                <button type="button" wire:click="resetFilters"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg font-semibold text-zinc-200 bg-zinc-800 hover:bg-zinc-700 border border-zinc-700 transition">
                    Reset Filter
                </button>
            @endif
        </div>
    </div>

    <!-- Inventory Data Table Card -->
    <div class="bg-zinc-900/90 rounded-xl border border-zinc-800 shadow-lg shadow-black/20 overflow-hidden" wire:loading.class="opacity-60">
        <div wire:loading.delay.shortest class="p-4 space-y-2.5 border-b border-zinc-800/80">
            <div class="animate-pulse bg-zinc-800/70 rounded-lg h-10 w-full"></div>
            <div class="animate-pulse bg-zinc-800/70 rounded-lg h-10 w-full"></div>
            <div class="animate-pulse bg-zinc-800/70 rounded-lg h-10 w-full"></div>
            <div class="animate-pulse bg-zinc-800/70 rounded-lg h-10 w-full"></div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-zinc-300">
                <thead class="bg-zinc-950/70 text-xs font-semibold text-zinc-400 uppercase tracking-wider border-b border-zinc-800">
                    <tr>
                        <th class="py-4 px-4 w-14 text-center">No</th>
                        <th class="py-4 px-5 min-w-[240px]">Nama Barang &amp; SKU</th>
                        <th class="py-4 px-4 min-w-[140px]">Kategori</th>
                        <th class="py-4 px-4 text-center min-w-[140px]">Jumlah Stok</th>
                        @if (auth()->user()->isAdmin())
                            <th class="py-4 px-4 text-right min-w-[130px]">Harga Satuan</th>
                            <th class="py-4 px-4 text-right min-w-[150px]">Total Nilai</th>
                        @endif
                        <th class="py-4 px-5 text-center w-44">Tombol Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800/80">
                    @forelse ($items as $index => $item)
                        <tr wire:key="item-row-{{ $item->id }}" class="hover:bg-zinc-800/50 transition-colors duration-150 group">
                            <td class="py-4 px-4 text-center text-xs font-semibold text-zinc-400">
                                <span class="w-6 h-6 inline-flex items-center justify-center rounded-md bg-zinc-800 text-zinc-400 font-mono tabular-nums">
                                    {{ $items->firstItem() + $index }}
                                </span>
                            </td>

                            <td class="py-4 px-5">
                                <div class="flex items-center gap-3">
                                    @if ($item->image_url)
                                        <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-10 h-10 rounded-lg object-cover bg-zinc-800 border border-zinc-700 group-hover:scale-105 transition-transform duration-200 shrink-0">
                                    @else
                                        <div class="w-10 h-10 rounded-lg bg-zinc-800 border border-zinc-700 text-orange-400 flex items-center justify-center group-hover:scale-105 transition-transform duration-200 shrink-0">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                            </svg>
                                        </div>
                                    @endif
                                    <div>
                                        <a href="{{ route('items.show', $item) }}" class="font-medium text-white hover:text-orange-400 transition block">
                                            {{ $item->name }}
                                        </a>
                                        <div class="flex items-center gap-2 mt-0.5 flex-wrap">
                                            <span class="text-xs font-mono text-zinc-400">#{{ $item->sku }}</span>
                                            @if ($item->storage_location)
                                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-zinc-800 text-zinc-300 border border-zinc-700">
                                                    Lokasi: {{ $item->storage_location }}
                                                </span>
                                            @endif
                                            @if ($item->supplier)
                                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-orange-500/15 text-orange-400 border border-orange-500/30">
                                                    {{ $item->supplier->name }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td class="py-4 px-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-zinc-800 text-zinc-300 border border-zinc-700">
                                    {{ $item->category->name }}
                                </span>
                            </td>

                            <td class="py-4 px-4 text-center tabular-nums">
                                @if ($item->stock <= 0)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-red-500/15 text-red-400 border border-red-500/30">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-400 animate-pulse mr-1.5"></span>
                                        0 (Habis)
                                    </span>
                                @elseif ($item->isLowStock())
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-amber-500/15 text-amber-400 border border-amber-500/30">
                                        {{ $item->stock }} {{ $item->unitLabel() }} (Menipis)
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">
                                        {{ $item->stock }} {{ $item->unitLabel() }}
                                    </span>
                                @endif
                                <div class="text-[10px] text-zinc-400 mt-1">Min: {{ $item->min_stock ?? 5 }} {{ $item->unitLabel() }}</div>
                                @if ($item->isOutOfStock() || $item->isLowStock())
                                    <div class="mt-1">
                                        <a href="{{ route('restocks.index') }}" class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-orange-500/15 text-orange-400 border border-orange-500/30 hover:bg-orange-500/25 transition">
                                            Saran Restok: +{{ $item->recommendedRestockQty() }}
                                        </a>
                                    </div>
                                @endif
                            </td>

                            @if (auth()->user()->isAdmin())
                                <td class="py-4 px-4 text-right font-semibold text-zinc-200 tabular-nums">
                                    {{ $item->formatted_price }}
                                </td>
                                <td class="py-4 px-4 text-right font-bold text-orange-400 tabular-nums">
                                    {{ $item->formatted_total_value }}
                                </td>
                            @endif

                            <td class="py-4 px-5 text-center">
                                <div class="inline-flex items-center gap-1">
                                    <a href="{{ route('items.show', $item) }}"
                                       class="p-2 rounded-lg text-zinc-400 hover:text-white hover:bg-zinc-800 transition-all duration-150 active:scale-[0.97]"
                                       title="Lihat Detail Barang">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </a>

                                    <button type="button"
                                            wire:click="$dispatch('open-quick-stock', { itemId: {{ $item->id }}, type: 'in' })"
                                            class="p-2 rounded-lg text-zinc-400 hover:text-orange-400 hover:bg-zinc-800 transition-all duration-150 active:scale-[0.97]"
                                            title="Mutasi Stok Cepat">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                        </svg>
                                    </button>

                                    @if (auth()->user()->isAdmin())
                                        <a href="{{ route('items.edit', $item) }}"
                                           class="p-2 rounded-lg text-zinc-400 hover:text-amber-400 hover:bg-zinc-800 transition"
                                           title="Edit / Update Data Barang">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>

                                        <form action="{{ route('items.destroy', $item) }}"
                                              method="POST"
                                              class="confirm-delete-form inline"
                                              data-item-name="{{ $item->name }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="p-2 rounded-lg text-zinc-400 hover:text-rose-400 hover:bg-zinc-800 transition"
                                                    title="Hapus Barang Master">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->isAdmin() ? 7 : 5 }}" class="p-0">
                                <x-empty-state accent="orange" variant="warehouse" title="Tidak ada barang ditemukan" description="Kriteria pencarian atau filter tidak cocok dengan data apapun.">
                                    @if ($search !== '' || $categoryId !== '' || $status !== '')
                                        <x-slot:action>
                                            <button type="button" wire:click="resetFilters" class="px-4 py-2 rounded-lg text-xs font-semibold text-zinc-950 bg-orange-500 hover:bg-orange-600 active:scale-[0.98] transition">
                                                Reset Semua Filter
                                            </button>
                                        </x-slot:action>
                                    @endif
                                </x-empty-state>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($items->hasPages())
            <div class="p-5 border-t border-slate-100 bg-slate-50/50">
                {{ $items->links() }}
            </div>
        @endif
    </div>
</div>
