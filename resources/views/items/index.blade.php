@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- Page Header & Action CTA -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">
                <a href="{{ route('dashboard') }}" class="hover:text-indigo-600 transition">Beranda</a>
                <span>/</span>
                <span class="text-indigo-600 font-bold">Inventaris</span>
            </div>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Data Barang Inventaris</h1>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                    {{ $totalItemsInDatabase }} Total Barang
                </span>
            </div>
            <p class="text-sm text-slate-500 mt-1">
                Kelola pencatatan stok fisik, penetapan harga jual/beli, dan pengelompokan kategori barang.
            </p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('items.create') }}" 
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-white bg-gradient-to-r from-indigo-600 via-indigo-700 to-blue-600 hover:brightness-110 active:scale-95 shadow-lg shadow-indigo-600/25 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah Barang Baru</span>
            </a>
        </div>
    </div>

    <!-- Search, Filter & Sorting Bar Card (Glassmorphic) -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-5 sm:p-6 space-y-4">
        <form action="{{ route('items.index') }}" method="GET" class="space-y-4">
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
                               name="search" 
                               id="search"
                               value="{{ $searchTerm }}" 
                               placeholder="Cari berdasarkan nama barang..." 
                               class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/15 transition-all">
                    </div>
                </div>

                <!-- Filter Kategori (3 cols) -->
                <div class="lg:col-span-3">
                    <label for="category_id" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">Kategori</label>
                    <select name="category_id" 
                            id="category_id" 
                            class="w-full py-2.5 px-3.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-800 focus:outline-none focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/15 transition-all">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" {{ (string) $selectedCategoryId === (string) $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Status Stok (2 cols) -->
                <div class="lg:col-span-2">
                    <label for="status" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">Status Stok</label>
                    <select name="status" 
                            id="status" 
                            class="w-full py-2.5 px-3.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-800 focus:outline-none focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/15 transition-all">
                        <option value="">Semua Status</option>
                        <option value="in_stock" {{ $selectedStatus === 'in_stock' ? 'selected' : '' }}>Stok Aman (&gt; 5)</option>
                        <option value="low_stock" {{ $selectedStatus === 'low_stock' ? 'selected' : '' }}>Stok Menipis (&le; 5)</option>
                        <option value="out_of_stock" {{ $selectedStatus === 'out_of_stock' ? 'selected' : '' }}>Stok Habis (0)</option>
                    </select>
                </div>

                <!-- Urutkan / Sort (2 cols) -->
                <div class="lg:col-span-2">
                    <label for="sort" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">Urutan</label>
                    <select name="sort" 
                            id="sort" 
                            class="w-full py-2.5 px-3.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-800 focus:outline-none focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/15 transition-all">
                        <option value="latest" {{ $selectedSort === 'latest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="name_asc" {{ $selectedSort === 'name_asc' ? 'selected' : '' }}>Nama (A - Z)</option>
                        <option value="name_desc" {{ $selectedSort === 'name_desc' ? 'selected' : '' }}>Nama (Z - A)</option>
                        <option value="stock_desc" {{ $selectedSort === 'stock_desc' ? 'selected' : '' }}>Stok Terbanyak</option>
                        <option value="stock_asc" {{ $selectedSort === 'stock_asc' ? 'selected' : '' }}>Stok Tersedikit</option>
                        <option value="price_desc" {{ $selectedSort === 'price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                        <option value="price_asc" {{ $selectedSort === 'price_asc' ? 'selected' : '' }}>Harga Terendah</option>
                    </select>
                </div>

            </div>

            <!-- Action Summary & Filter Controls -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-3 border-t border-slate-100 text-xs">
                <div class="text-slate-500 flex items-center gap-2">
                    <span>Menampilkan <strong class="text-slate-800 font-extrabold">{{ $items->total() }}</strong> barang</span>
                    @if ($searchTerm || $selectedCategoryId || $selectedStatus)
                        <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-700 font-semibold border border-indigo-100">
                            Terfilter
                        </span>
                    @endif
                </div>

                <div class="flex items-center gap-2">
                    @if ($searchTerm || $selectedCategoryId || $selectedStatus || $selectedSort !== 'latest')
                        <a href="{{ route('items.index') }}" 
                           class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-xl font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            <span>Reset Filter</span>
                        </a>
                    @endif

                    <button type="submit" 
                            class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-xl font-bold text-white bg-slate-900 hover:bg-black shadow-xs transition active:scale-95">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                        <span>Terapkan Filter</span>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Items Table Container (with overflow-x-auto for mobile responsiveness) -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50/80 text-[11px] font-extrabold text-slate-400 uppercase tracking-wider border-b border-slate-200/80">
                    <tr>
                        <th scope="col" class="py-4 px-4 w-12 text-center">No</th>
                        <th scope="col" class="py-4 px-5 min-w-[220px]">Nama Barang</th>
                        <th scope="col" class="py-4 px-4 min-w-[150px]">Kategori</th>
                        <th scope="col" class="py-4 px-4 text-center min-w-[130px]">Jumlah Stok</th>
                        <th scope="col" class="py-4 px-4 text-right min-w-[140px]">Harga Satuan</th>
                        <th scope="col" class="py-4 px-4 text-right min-w-[150px]">Total Nilai Aset</th>
                        <th scope="col" class="py-4 px-5 text-center min-w-[140px]">Tombol Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($items as $index => $item)
                        <tr class="hover:bg-indigo-50/20 transition-colors">
                            
                            <!-- No -->
                            <td class="py-4 px-4 text-center font-bold text-slate-400 text-xs">
                                <span class="w-6 h-6 inline-flex items-center justify-center rounded-md bg-slate-50 text-slate-500 font-mono">
                                    {{ $items->firstItem() + $index }}
                                </span>
                            </td>

                            <!-- Nama Barang -->
                            <td class="py-4 px-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-slate-100 to-indigo-50 border border-slate-200/80 flex items-center justify-center font-black text-xs text-indigo-700 shrink-0">
                                        {{ strtoupper(substr($item->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <a href="{{ route('items.show', $item) }}" class="font-extrabold text-slate-900 hover:text-indigo-600 transition block">
                                            {{ $item->name }}
                                        </a>
                                        @if ($item->description)
                                            <p class="text-xs text-slate-400 truncate max-w-xs mt-0.5" title="{{ $item->description }}">
                                                {{ $item->description }}
                                            </p>
                                        @else
                                            <span class="text-[11px] text-slate-300">ID: #ITM-{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}</span>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <!-- Kategori -->
                            <td class="py-4 px-4">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200/60">
                                    {{ $item->category->name }}
                                </span>
                            </td>

                            <!-- Jumlah Stok with colored badges -->
                            <td class="py-4 px-4 text-center">
                                @if ($item->stock <= 0)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black bg-rose-50 text-rose-700 border border-rose-200 shadow-2xs">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500 mr-1.5"></span>
                                        0 (Habis)
                                    </span>
                                @elseif ($item->stock <= 5)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black bg-amber-50 text-amber-700 border border-amber-200 shadow-2xs">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1.5 animate-pulse"></span>
                                        {{ $item->stock }} Unit (Menipis)
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black bg-emerald-50 text-emerald-700 border border-emerald-200 shadow-2xs">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span>
                                        {{ $item->stock }} Unit
                                    </span>
                                @endif
                            </td>

                            <!-- Harga Satuan -->
                            <td class="py-4 px-4 text-right font-bold text-slate-900">
                                {{ $item->formatted_price }}
                            </td>

                            <!-- Total Nilai Aset -->
                            <td class="py-4 px-4 text-right font-extrabold text-indigo-700">
                                {{ $item->formatted_total_value }}
                            </td>

                            <!-- Tombol Aksi -->
                            <td class="py-4 px-5 text-center">
                                <div class="inline-flex items-center gap-1">
                                    
                                    <!-- View/Detail -->
                                    <a href="{{ route('items.show', $item) }}" 
                                       class="p-2 rounded-xl text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 transition" 
                                       title="Lihat Detail Barang">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </a>

                                    <!-- Edit -->
                                    <a href="{{ route('items.edit', $item) }}" 
                                       class="p-2 rounded-xl text-slate-400 hover:text-amber-600 hover:bg-amber-50 transition" 
                                       title="Edit / Update Stok">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>

                                    <!-- Delete with SweetAlert2 Confirmation -->
                                    <form action="{{ route('items.destroy', $item) }}" 
                                          method="POST" 
                                          class="confirm-delete-form inline"
                                          data-item-name="{{ $item->name }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="p-2 rounded-xl text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition" 
                                                title="Hapus Barang">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-16 px-4 text-center">
                                <div class="max-w-xs mx-auto space-y-3">
                                    <div class="w-14 h-14 mx-auto rounded-2xl bg-indigo-50 flex items-center justify-center text-indigo-500 shadow-xs">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                        </svg>
                                    </div>
                                    <h3 class="text-base font-extrabold text-slate-900">Tidak ada barang ditemukan</h3>
                                    <p class="text-xs text-slate-500 leading-relaxed">
                                        @if ($searchTerm || $selectedCategoryId || $selectedStatus)
                                            Kriteria penyaringan tidak cocok dengan barang manapun.
                                        @else
                                            Belum ada data barang dalam inventaris. Mulai catat barang pertama Anda sekarang.
                                        @endif
                                    </p>
                                    @if ($searchTerm || $selectedCategoryId || $selectedStatus)
                                        <a href="{{ route('items.index') }}" class="inline-block text-xs font-bold text-indigo-600 hover:underline">
                                            Reset Semua Filter
                                        </a>
                                    @else
                                        <a href="{{ route('items.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-md shadow-indigo-600/25">
                                            <span>Tambah Barang Sekarang</span>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Links -->
        @if ($items->hasPages())
            <div class="p-5 border-t border-slate-100 bg-slate-50/50">
                {{ $items->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
