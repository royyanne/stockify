<div class="space-y-6">
    <!-- Search, Filter & Sorting Bar Card (Livewire Reactive) -->
    <div class="saas-card p-5 sm:p-6 space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3.5">

            <!-- Search Box (5 cols) -->
            <div class="lg:col-span-5 relative">
                <label for="search" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">Pencarian Barang</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text"
                           wire:model.live.debounce.250ms="search"
                           id="search"
                           placeholder="Cari nama barang atau kode SKU..."
                           class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/15 transition-all">
                </div>
            </div>

            <!-- Filter Kategori (3 cols) -->
            <div class="lg:col-span-3">
                <label for="category_id" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">Kategori</label>
                <select wire:model.live="categoryId"
                        id="category_id"
                        class="w-full py-2.5 px-3.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-800 focus:outline-none focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/15 transition-all">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" wire:key="item-cat-{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Status Stok (2 cols) -->
            <div class="lg:col-span-2">
                <label for="status" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">Status Stok</label>
                <select wire:model.live="status"
                        id="status"
                        class="w-full py-2.5 px-3.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-800 focus:outline-none focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/15 transition-all">
                    <option value="">Semua Status</option>
                    <option value="in_stock">Stok Aman</option>
                    <option value="low_stock">Stok Menipis</option>
                    <option value="out_of_stock">Stok Habis (0)</option>
                </select>
            </div>

            <!-- Sorting (2 cols) -->
            <div class="lg:col-span-2">
                <label for="sort" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">Urutkan</label>
                <select wire:model.live="sort"
                        id="sort"
                        class="w-full py-2.5 px-3.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-800 focus:outline-none focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/15 transition-all">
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

        <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-slate-100 text-xs">
            <div class="flex items-center gap-2 text-slate-500">
                <span>Menampilkan <strong class="text-slate-800">{{ $items->count() }}</strong> dari <strong class="text-slate-800">{{ $items->total() }}</strong> hasil</span>
                <span wire:loading class="text-indigo-600 font-bold animate-pulse">&bull; Memuat...</span>
            </div>

            @if ($search !== '' || $categoryId !== '' || $status !== '' || $sort !== 'latest')
                <button type="button" wire:click="resetFilters"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">
                    Reset Filter
                </button>
            @endif
        </div>
    </div>

    <!-- Inventory Data Table Card -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden" wire:loading.class="opacity-60">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50/80 text-[11px] font-extrabold text-slate-400 uppercase tracking-wider border-b border-slate-200/80">
                    <tr>
                        <th class="py-4 px-4 w-14 text-center">No</th>
                        <th class="py-4 px-5 min-w-[240px]">Nama Barang & SKU</th>
                        <th class="py-4 px-4 min-w-[140px]">Kategori</th>
                        <th class="py-4 px-4 text-center min-w-[140px]">Jumlah Stok</th>
                        @if (auth()->user()->isAdmin())
                            <th class="py-4 px-4 text-right min-w-[130px]">Harga Satuan</th>
                            <th class="py-4 px-4 text-right min-w-[150px]">Total Nilai</th>
                        @endif
                        <th class="py-4 px-5 text-center w-44">Tombol Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($items as $index => $item)
                        <tr wire:key="item-row-{{ $item->id }}" class="hover:bg-indigo-50/25 transition-colors group">
                            <td class="py-4 px-4 text-center text-xs font-bold text-slate-400">
                                <span class="w-6 h-6 inline-flex items-center justify-center rounded-md bg-slate-50 text-slate-500 font-mono">
                                    {{ $items->firstItem() + $index }}
                                </span>
                            </td>

                            <td class="py-4 px-5">
                                <div class="flex items-center gap-3">
                                    @if ($item->image_url)
                                        <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-11 h-11 rounded-xl object-cover border border-slate-200 shadow-sm shrink-0">
                                    @else
                                        <div class="w-11 h-11 rounded-xl bg-gradient-to-br {{ auth()->user()->isAdmin() ? 'from-indigo-50 to-slate-100 border-indigo-200/70 text-indigo-500' : 'from-emerald-50 to-slate-100 border-emerald-200/70 text-teal-600' }} border flex items-center justify-center shrink-0">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                            </svg>
                                        </div>
                                    @endif
                                    <div>
                                        <a href="{{ route('items.show', $item) }}" class="font-extrabold text-slate-900 hover:text-indigo-600 transition block">
                                            {{ $item->name }}
                                        </a>
                                        <div class="flex items-center gap-2 mt-0.5 flex-wrap">
                                            <span class="text-[11px] font-mono text-indigo-600 font-bold">#{{ $item->sku }}</span>
                                            @if ($item->storage_location)
                                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                                    Lokasi: {{ $item->storage_location }}
                                                </span>
                                            @endif
                                            @if ($item->supplier)
                                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-100">
                                                    {{ $item->supplier->name }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td class="py-4 px-4">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200/60">
                                    {{ $item->category->name }}
                                </span>
                            </td>

                            <td class="py-4 px-4 text-center tabular-nums">
                                @if ($item->stock <= 0)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black bg-rose-50 text-rose-700 border border-rose-200 shadow-2xs">
                                        0 (Habis)
                                    </span>
                                @elseif ($item->isLowStock())
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black bg-amber-50 text-amber-700 border border-amber-200 shadow-2xs">
                                        {{ $item->stock }} Unit (Menipis)
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black bg-emerald-50 text-emerald-700 border border-emerald-200 shadow-2xs">
                                        {{ $item->stock }} Unit
                                    </span>
                                @endif
                                <div class="text-[10px] text-slate-400 mt-1">Min: {{ $item->min_stock ?? 5 }} Unit</div>
                                @if ($item->isOutOfStock() || $item->isLowStock())
                                    <div class="mt-1">
                                        <a href="{{ route('restocks.index') }}" class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-extrabold bg-indigo-50 text-indigo-700 border border-indigo-200 hover:bg-indigo-100 transition">
                                            Saran Restok: +{{ $item->recommendedRestockQty() }}
                                        </a>
                                    </div>
                                @endif
                            </td>

                            @if (auth()->user()->isAdmin())
                                <td class="py-4 px-4 text-right font-bold text-slate-900">
                                    {{ $item->formatted_price }}
                                </td>
                                <td class="py-4 px-4 text-right font-extrabold text-indigo-700">
                                    {{ $item->formatted_total_value }}
                                </td>
                            @endif

                            <td class="py-4 px-5 text-center">
                                <div class="inline-flex items-center gap-1">
                                    <a href="{{ route('items.show', $item) }}"
                                       class="p-2 rounded-xl text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 transition"
                                       title="Lihat Detail Barang">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </a>

                                    <button type="button"
                                            wire:click="$dispatch('open-quick-stock', { itemId: {{ $item->id }}, type: 'in' })"
                                            class="p-2 rounded-xl text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 transition"
                                            title="Mutasi Stok Cepat">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                        </svg>
                                    </button>

                                    @if (auth()->user()->isAdmin())
                                        <a href="{{ route('items.edit', $item) }}"
                                           class="p-2 rounded-xl text-slate-400 hover:text-amber-600 hover:bg-amber-50 transition"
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
                                                    class="p-2 rounded-xl text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition"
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
                                <x-empty-state :accent="auth()->user()->isAdmin() ? 'indigo' : 'teal'" variant="warehouse" title="Tidak ada barang ditemukan" description="Kriteria pencarian atau filter tidak cocok dengan data apapun.">
                                    @if ($search !== '' || $categoryId !== '' || $status !== '')
                                        <x-slot:action>
                                            <button type="button" wire:click="resetFilters" class="px-4 py-2 rounded-xl text-xs font-bold text-indigo-700 bg-indigo-50 hover:bg-indigo-100 active:scale-[0.98] transition">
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
