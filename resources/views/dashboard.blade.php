@extends('layouts.app')

@section('content')
<div class="space-y-8">
    
    <!-- Hero / Welcome Executive Banner -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-950 via-slate-900 to-indigo-950 text-white p-7 sm:p-10 shadow-2xl border border-slate-800">
        <!-- Ambient Glow Effects -->
        <div class="absolute -right-20 -top-20 w-80 h-80 bg-indigo-500/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute right-1/3 -bottom-20 w-60 h-60 bg-blue-500/15 rounded-full blur-3xl pointer-events-none"></div>
        
        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-8">
            <div class="space-y-3 max-w-2xl">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white/10 text-indigo-200 border border-white/10 backdrop-blur-md">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Monitoring Real-Time Inventaris</span>
                    <span class="text-white/40">&bull;</span>
                    <span class="text-slate-300">{{ now()->translatedFormat('l, d F Y') }}</span>
                </div>
                <h1 class="text-3xl sm:text-4xl font-black tracking-tight text-white">
                    Dashboard Inventaris <span class="bg-gradient-to-r from-indigo-300 via-indigo-200 to-blue-300 bg-clip-text text-transparent">STOCKIFY</span>
                </h1>
                <p class="text-slate-300 text-sm sm:text-base leading-relaxed">
                    @if (auth()->user()->isAdmin())
                        Selamat datang, <strong class="text-white">{{ auth()->user()->name }}</strong> (Administrator). Pantau pergerakan stok, valuasi aset finansial gudang, dan kelola otorisasi user secara terpusat.
                    @else
                        Selamat datang, <strong class="text-white">{{ auth()->user()->name }}</strong> (Staff Gudang). Pantau ketersediaan stok fisik barang, peringatan restok, dan catat mutasi keluar-masuk barang secara akurat.
                    @endif
                </p>
            </div>

            <!-- Quick Action Hub (Role Customized) -->
            <div class="flex flex-wrap items-center gap-3">
                
                <!-- Transaksi Stok CTA (All Users) -->
                <a href="{{ route('transactions.create') }}" 
                   class="inline-flex items-center gap-2.5 px-5 py-3 rounded-2xl text-xs sm:text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-xl shadow-indigo-600/30 active:scale-95 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                    </svg>
                    <span>+ Transaksi Stok</span>
                </a>

                @if (auth()->user()->isAdmin())
                    {{-- Tambah Barang CTA (Admin Only) --}}
                    <a href="{{ route('items.create') }}" 
                       class="inline-flex items-center gap-2.5 px-5 py-3 rounded-2xl text-xs sm:text-sm font-bold text-slate-950 bg-white hover:bg-slate-100 shadow-xl shadow-white/10 active:scale-95 transition-all">
                        <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Tambah Barang</span>
                    </a>
                @endif

                <a href="{{ route('items.index') }}" 
                   class="inline-flex items-center gap-2.5 px-5 py-3 rounded-2xl text-xs sm:text-sm font-bold text-white bg-white/10 hover:bg-white/20 border border-white/15 backdrop-blur-md active:scale-95 transition-all">
                    <svg class="w-4 h-4 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                    </svg>
                    <span>Data Inventaris</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Main KPI Statistics Cards (4 Columns for Admin, 3 Columns for Staff) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 {{ auth()->user()->isAdmin() ? 'lg:grid-cols-4' : 'lg:grid-cols-3' }} gap-5">
        
        <!-- KPI 1: Total Jenis Barang (All) -->
        <div class="group relative bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300 overflow-hidden">
            <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-blue-500 to-indigo-500"></div>
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Jenis Barang</span>
                <div class="w-11 h-11 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-baseline justify-between">
                <div class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight">{{ number_format($totalItemsCount, 0, ',', '.') }}</div>
                <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 border border-blue-100">
                    SKU Aktif
                </span>
            </div>
            <div class="mt-3.5 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                <span>Database inventaris</span>
                <a href="{{ route('items.index') }}" class="font-bold text-indigo-600 hover:text-indigo-800">Detail &rarr;</a>
            </div>
        </div>

        <!-- KPI 2: Total Stok Fisik (All) -->
        <div class="group relative bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300 overflow-hidden">
            <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-emerald-500 to-teal-500"></div>
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Stok Fisik</span>
                <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-baseline justify-between">
                <div class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight">{{ number_format($totalStockCount, 0, ',', '.') }}</div>
                <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-100">
                    Unit Fisik
                </span>
            </div>
            <div class="mt-3.5 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                <span>Stok seluruh gudang</span>
                <span class="text-emerald-600 font-semibold">&bull; Terakumulasi</span>
            </div>
        </div>

        @if (auth()->user()->isAdmin())
            {{-- KPI 3: Estimasi Valuasi Aset Stok (ADMIN ONLY) --}}
            <div class="group relative bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300 overflow-hidden">
                <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500"></div>
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Estimasi Valuasi Aset</span>
                    <div class="w-11 h-11 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight truncate" title="Rp {{ number_format($totalInventoryValue, 0, ',', '.') }}">
                        Rp {{ number_format($totalInventoryValue, 0, ',', '.') }}
                    </div>
                </div>
                <div class="mt-3.5 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                    <span>Stok &times; Harga Satuan</span>
                    <span class="text-indigo-600 font-semibold">Khusus Admin</span>
                </div>
            </div>
        @endif

        <!-- KPI 4: Kategori Terdaftar (All) -->
        <div class="group relative bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300 overflow-hidden">
            <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-violet-500 to-purple-500"></div>
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Klasifikasi Kategori</span>
                <div class="w-11 h-11 rounded-2xl bg-violet-50 text-violet-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-baseline justify-between">
                <div class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight">{{ number_format($totalCategoriesCount, 0, ',', '.') }}</div>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('categories.index') }}" class="text-xs font-bold text-violet-600 hover:text-violet-800 hover:underline">Kelola &rarr;</a>
                @else
                    <span class="text-xs font-semibold text-slate-400">Kategori</span>
                @endif
            </div>
            <div class="mt-3.5 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                <span>Grup produk</span>
                <span class="text-slate-400 font-medium">Terorganisir</span>
            </div>
        </div>

    </div>

    {{-- Livewire Reactive Quick Search & Filter --}}
    <livewire:dashboard-quick-search :search="$searchTerm ?? ''" :category-id="$selectedCategoryId ? (string) $selectedCategoryId : ''" :status="$selectedStatus ?? ''" />

    @if (auth()->user()->isAdmin())
        {{-- Admin Analytics: 7-Day Stock Movement Chart & Top 5 Outgoing Items --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Chart.js 7-Day Stock Movement -->
            <div class="lg:col-span-2 bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">Grafik Pergerakan Stok (7 Hari Terakhir)</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Perbandingan total unit Barang Masuk vs Barang Keluar per hari</p>
                    </div>
                    <div class="flex items-center gap-3 text-xs font-bold">
                        <span class="inline-flex items-center gap-1.5 text-emerald-700">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                            Masuk
                        </span>
                        <span class="inline-flex items-center gap-1.5 text-rose-700">
                            <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                            Keluar
                        </span>
                    </div>
                </div>
                <div class="relative h-64 w-full">
                    <canvas id="stockMovementChart"></canvas>
                </div>
            </div>

            <!-- Top 5 Barang Paling Sering Keluar -->
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden flex flex-col">
                <div class="p-6 border-b border-slate-100">
                    <h2 class="text-base font-extrabold text-slate-900">Top 5 Barang Paling Sering Keluar</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Berdasarkan total akumulasi unit keluar</p>
                </div>
                <div class="divide-y divide-slate-100 flex-1">
                    @forelse ($topOutgoingItems as $idx => $topItem)
                        <div class="px-6 py-3.5 flex items-center justify-between gap-3 hover:bg-slate-50/70 transition">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="w-6 h-6 rounded-lg bg-indigo-50 text-indigo-700 font-black text-xs flex items-center justify-center shrink-0">
                                    {{ $idx + 1 }}
                                </span>
                                <div class="min-w-0">
                                    <a href="{{ route('items.show', $topItem->item_id) }}" class="text-sm font-bold text-slate-900 hover:text-indigo-600 truncate block">
                                        {{ $topItem->item?->name ?? 'Barang Dihapus' }}
                                    </a>
                                    <span class="text-[11px] text-slate-400">
                                        {{ $topItem->tx_count }}x transaksi keluar
                                    </span>
                                </div>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-black bg-rose-50 text-rose-700 border border-rose-200 shrink-0">
                                -{{ number_format((int) $topItem->total_out, 0, ',', '.') }} Unit
                            </span>
                        </div>
                    @empty
                        <div class="p-8 text-center text-xs text-slate-400">
                            Belum ada data transaksi barang keluar.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Prioritas 6: Analitik Pergerakan Barang (Fast Moving, Slow Moving, Dead Stock) --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Fast Moving -->
            <div class="bg-white rounded-3xl border border-emerald-200/80 shadow-xs overflow-hidden">
                <div class="p-5 border-b border-emerald-100 bg-emerald-50/40 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900">Fast Moving (30 Hari)</h3>
                        <p class="text-[11px] text-slate-500">Keluar &ge; 10 unit / bulan</p>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-emerald-100 text-emerald-800">Cepat</span>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($fastMovingItems as $fm)
                        <div class="px-5 py-3 flex items-center justify-between text-xs">
                            <a href="{{ route('items.show', $fm) }}" class="font-bold text-slate-800 hover:text-indigo-600 truncate max-w-[170px]">{{ $fm->name }}</a>
                            <span class="font-black text-emerald-700">{{ (int) $fm->outgoing_30d }} keluar</span>
                        </div>
                    @empty
                        <p class="p-5 text-center text-xs text-slate-400">Belum ada barang Fast Moving.</p>
                    @endforelse
                </div>
            </div>

            <!-- Slow Moving -->
            <div class="bg-white rounded-3xl border border-amber-200/80 shadow-xs overflow-hidden">
                <div class="p-5 border-b border-amber-100 bg-amber-50/40 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900">Slow Moving (30 Hari)</h3>
                        <p class="text-[11px] text-slate-500">Keluar 1 &ndash; 9 unit / bulan</p>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-amber-100 text-amber-800">Lambat</span>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($slowMovingItems as $sm)
                        <div class="px-5 py-3 flex items-center justify-between text-xs">
                            <a href="{{ route('items.show', $sm) }}" class="font-bold text-slate-800 hover:text-indigo-600 truncate max-w-[170px]">{{ $sm->name }}</a>
                            <span class="font-black text-amber-700">{{ (int) $sm->outgoing_30d }} keluar</span>
                        </div>
                    @empty
                        <p class="p-5 text-center text-xs text-slate-400">Belum ada barang Slow Moving.</p>
                    @endforelse
                </div>
            </div>

            <!-- Dead Stock -->
            <div class="bg-white rounded-3xl border border-rose-200/80 shadow-xs overflow-hidden">
                <div class="p-5 border-b border-rose-100 bg-rose-50/40 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900">Dead Stock (30 Hari)</h3>
                        <p class="text-[11px] text-slate-500">0 mutasi keluar (stok mengendap)</p>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-rose-100 text-rose-800">Pasif</span>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($deadStockItems as $ds)
                        <div class="px-5 py-3 flex items-center justify-between text-xs">
                            <a href="{{ route('items.show', $ds) }}" class="font-bold text-slate-800 hover:text-indigo-600 truncate max-w-[170px]">{{ $ds->name }}</a>
                            <span class="font-black text-rose-700">{{ $ds->stock }} mengendap</span>
                        </div>
                    @empty
                        <p class="p-5 text-center text-xs text-slate-400">Tidak ada Dead Stock.</p>
                    @endforelse
                </div>
            </div>
        </div>
    @else
        {{-- Staff Priority Restock List (Stok Menipis <= 5 / min_stock) --}}
        <div class="bg-white rounded-3xl border border-amber-200/80 shadow-xs overflow-hidden">
            <div class="p-6 border-b border-amber-100 bg-amber-50/40 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center shrink-0 shadow-md shadow-amber-500/20">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">Daftar Prioritas Restock (Stok Menipis)</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Barang dengan stok fisik kritis (&le; batas minimum) yang perlu segera dipantau atau ditambah</p>
                    </div>
                </div>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200 self-start sm:self-auto">
                    {{ $lowStockItems->count() }} Item Kritis
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50/80 text-[11px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-100">
                        <tr>
                            <th class="py-3 px-5">Barang & SKU</th>
                            <th class="py-3 px-4">Kategori</th>
                            <th class="py-3 px-4 text-center">Stok Saat Ini</th>
                            <th class="py-3 px-4 text-center">Batas Min</th>
                            <th class="py-3 px-5 text-center">Aksi Cepat</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($lowStockItems as $item)
                            <tr class="hover:bg-amber-50/25 transition-colors">
                                <td class="py-3.5 px-5">
                                    <a href="{{ route('items.show', $item) }}" class="font-bold text-slate-900 hover:text-indigo-600 transition block">
                                        {{ $item->name }}
                                    </a>
                                    <span class="text-[11px] font-mono text-indigo-600">#{{ $item->sku }}</span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                                        {{ $item->category->name }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    @if ($item->stock <= 0)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-black bg-rose-50 text-rose-700 border border-rose-200">
                                            0 (Habis)
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-black bg-amber-50 text-amber-700 border border-amber-200">
                                            {{ $item->stock }} Unit
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-center text-xs font-bold text-slate-500">
                                    {{ $item->min_stock ?? 5 }} Unit
                                </td>
                                <td class="py-3.5 px-5 text-center">
                                    <a href="{{ route('transactions.create', ['item_id' => $item->id, 'type' => 'in']) }}"
                                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 transition shadow-2xs">
                                        + Restok
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-sm text-emerald-700 font-semibold bg-emerald-50/30">
                                    Semua stok barang dalam kondisi aman di atas batas minimum!
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Stock Health Indicator Bar -->
    @php
        $safeStockCount = max(0, $totalItemsCount - $lowStockCount - $outOfStockCount);
        $safePct = $totalItemsCount > 0 ? round(($safeStockCount / $totalItemsCount) * 100) : 0;
        $lowPct = $totalItemsCount > 0 ? round(($lowStockCount / $totalItemsCount) * 100) : 0;
        $outPct = $totalItemsCount > 0 ? round(($outOfStockCount / $totalItemsCount) * 100) : 0;
    @endphp
    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-xs space-y-3">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h3 class="text-sm font-extrabold text-slate-900">Kesehatan Inventaris & Ketersediaan Stok</h3>
                <p class="text-xs text-slate-500">Distribusi status stok barang dari total {{ $totalItemsCount }} SKU barang terdaftar</p>
            </div>
            <div class="flex items-center gap-4 text-xs font-semibold">
                <div class="flex items-center gap-1.5 text-emerald-700">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                    <span>Stok Aman ({{ $safeStockCount }})</span>
                </div>
                <div class="flex items-center gap-1.5 text-amber-700">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                    <span>Menipis ({{ $lowStockCount }})</span>
                </div>
                <div class="flex items-center gap-1.5 text-rose-700">
                    <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                    <span>Habis ({{ $outOfStockCount }})</span>
                </div>
            </div>
        </div>

        <div class="w-full h-3 rounded-full bg-slate-100 flex overflow-hidden p-0.5 gap-0.5">
            @if ($safePct > 0)
                <div class="bg-emerald-500 rounded-l-full transition-all duration-700" style="width: {{ $safePct }}%" title="Aman: {{ $safePct }}%"></div>
            @endif
            @if ($lowPct > 0)
                <div class="bg-amber-400 transition-all duration-700" style="width: {{ $lowPct }}%" title="Menipis: {{ $lowPct }}%"></div>
            @endif
            @if ($outPct > 0)
                <div class="bg-rose-500 rounded-r-full transition-all duration-700" style="width: {{ $outPct }}%" title="Habis: {{ $outPct }}%"></div>
            @endif
        </div>
    </div>

    <!-- Alert Banners for Attention Needed (Low Stock / Out of Stock) -->
    @if ($expiringBatches->isNotEmpty())
        <div class="bg-white rounded-3xl border border-rose-200/80 shadow-xs overflow-hidden">
            <div class="p-5 border-b border-rose-100 bg-rose-50/40 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-rose-500 text-white flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-extrabold text-rose-950">Peringatan Batch Mendekati / Melewati Kedaluwarsa</h3>
                        <p class="text-xs text-rose-700">Terdapat {{ $expiringBatches->count() }} batch aktif yang perlu segera diperiksa atau ditarik (FEFO).</p>
                    </div>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 text-[10px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-100">
                        <tr>
                            <th class="py-2.5 px-5">Barang</th>
                            <th class="py-2.5 px-4">No. Batch</th>
                            <th class="py-2.5 px-4 text-center">Qty Batch</th>
                            <th class="py-2.5 px-4">Tanggal Kedaluwarsa</th>
                            <th class="py-2.5 px-5 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($expiringBatches as $batch)
                            <tr>
                                <td class="py-3 px-5 font-bold text-slate-900">
                                    <a href="{{ route('items.show', $batch->item_id) }}" class="hover:text-indigo-600">{{ $batch->item->name }}</a>
                                </td>
                                <td class="py-3 px-4 font-mono font-bold text-indigo-700">{{ $batch->batch_number }}</td>
                                <td class="py-3 px-4 text-center font-bold">{{ $batch->quantity }} Unit</td>
                                <td class="py-3 px-4 font-semibold">{{ $batch->expired_at->translatedFormat('d M Y') }}</td>
                                <td class="py-3 px-5 text-center">
                                    @if ($batch->isExpired())
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-rose-100 text-rose-800 border border-rose-200">Sudah Kedaluwarsa</span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black bg-amber-100 text-amber-800 border border-amber-200">Mendekati Expired</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if ($lowStockCount > 0 || $outOfStockCount > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @if ($outOfStockCount > 0)
                <div class="relative overflow-hidden flex items-center justify-between p-5 rounded-2xl bg-gradient-to-r from-rose-50 to-rose-100/50 border border-rose-200/80 text-rose-900 shadow-xs">
                    <div class="flex items-center gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-rose-500 text-white flex items-center justify-center shrink-0 shadow-md shadow-rose-500/20">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-sm font-extrabold text-rose-950">Perhatian: Ada Stok Habis!</h4>
                            <p class="text-xs text-rose-700 mt-0.5">Sebanyak <strong>{{ $outOfStockCount }} barang</strong> bernilai 0 unit stok.</p>
                        </div>
                    </div>
                    <a href="{{ route('items.index', ['status' => 'out_of_stock']) }}" 
                       class="px-4 py-2 rounded-xl text-xs font-bold bg-rose-600 text-white hover:bg-rose-700 shadow-md shadow-rose-600/20 active:scale-95 transition-all">
                        Periksa Stok
                    </a>
                </div>
            @endif

            @if ($lowStockCount > 0)
                <div class="relative overflow-hidden flex items-center justify-between p-5 rounded-2xl bg-gradient-to-r from-amber-50 to-amber-100/50 border border-amber-200/80 text-amber-900 shadow-xs">
                    <div class="flex items-center gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-amber-500 text-white flex items-center justify-center shrink-0 shadow-md shadow-amber-500/20">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-sm font-extrabold text-amber-950">Peringatan: Stok Menipis</h4>
                            <p class="text-xs text-amber-700 mt-0.5">Terdapat <strong>{{ $lowStockCount }} barang</strong> di bawah batas stok minimum.</p>
                        </div>
                    </div>
                    <a href="{{ route('items.index', ['status' => 'low_stock']) }}" 
                       class="px-4 py-2 rounded-xl text-xs font-bold bg-amber-600 text-white hover:bg-amber-700 shadow-md shadow-amber-600/20 active:scale-95 transition-all">
                        Restok Cepat
                    </a>
                </div>
            @endif
        </div>
    @endif

    <!-- Content Workspace: 2 Columns Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left: Recent Items Table (2 cols wide) -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Low Stock Items Warning Table -->
            @if ($lowStockItems->isNotEmpty())
                <div class="bg-white rounded-3xl border border-amber-200/80 shadow-xs overflow-hidden">
                    <div class="p-6 border-b border-amber-100 bg-amber-50/40 flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-500 animate-ping"></span>
                            <h2 class="text-base font-extrabold text-slate-900">Perhatian Khusus: Barang Perlu Restok Segera</h2>
                        </div>
                        <span class="text-xs font-bold px-3 py-1 rounded-full bg-amber-100 text-amber-800">
                            {{ $lowStockItems->count() }} Item
                        </span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-slate-600">
                            <thead class="bg-slate-50/80 text-[11px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-100">
                                <tr>
                                    <th class="py-3 px-5">Nama Barang</th>
                                    <th class="py-3 px-4">Kategori</th>
                                    <th class="py-3 px-4 text-center">Sisa Stok</th>
                                    <th class="py-3 px-5 text-center">Aksi Cepat</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($lowStockItems as $item)
                                    <tr class="hover:bg-amber-50/30 transition">
                                        <td class="py-3.5 px-5 font-bold text-slate-900">
                                            {{ $item->name }}
                                        </td>
                                        <td class="py-3.5 px-4 text-xs text-slate-500 font-medium">
                                            {{ $item->category->name }}
                                        </td>
                                        <td class="py-3.5 px-4 text-center">
                                            <span class="font-bold text-xs px-2.5 py-1 rounded-lg {{ $item->stock <= 0 ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800' }}">
                                                {{ $item->stock }} Unit (Min: {{ $item->min_stock ?? 5 }})
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-5 text-center">
                                            <a href="{{ route('transactions.create', ['item_id' => $item->id, 'type' => 'in']) }}" 
                                               class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl text-xs font-bold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200/60 active:scale-95 transition">
                                                <span>+ Tambah Stok Masuk</span>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            <!-- Recent Items Card -->
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">Daftar Barang Terbaru</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Pencatatan data barang master terkini</p>
                    </div>
                    <a href="{{ route('items.index') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800 flex items-center gap-1 group">
                        <span>Lihat Semua</span>
                        <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-600">
                        <thead class="bg-slate-50/80 text-[11px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-100">
                            <tr>
                                <th scope="col" class="py-3.5 px-5">Produk</th>
                                <th scope="col" class="py-3.5 px-4">Kategori</th>
                                <th scope="col" class="py-3.5 px-4 text-center">Stok</th>
                                @if (auth()->user()->isAdmin())
                                    <th scope="col" class="py-3.5 px-4 text-right">Harga Satuan</th>
                                @endif
                                <th scope="col" class="py-3.5 px-5 text-center">Aksi Cepat</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($recentItems as $item)
                                <tr class="hover:bg-indigo-50/20 transition-colors">
                                    <td class="py-4 px-5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-xl bg-slate-100 flex items-center justify-center text-slate-600 font-bold text-xs shrink-0 border border-slate-200">
                                                {{ strtoupper(substr($item->name, 0, 2)) }}
                                            </div>
                                            <div>
                                                <a href="{{ route('items.show', $item) }}" class="font-bold text-slate-900 hover:text-indigo-600 transition">
                                                    {{ $item->name }}
                                                </a>
                                                <div class="text-[11px] text-slate-400 font-medium">SKU #ITM-{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                                            {{ $item->category->name }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-4 text-center">
                                        @if ($item->stock <= 0)
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                                0 (Habis)
                                            </span>
                                        @elseif ($item->isLowStock())
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                                {{ $item->stock }} Unit
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                {{ $item->stock }} Unit
                                            </span>
                                        @endif
                                    </td>
                                    @if (auth()->user()->isAdmin())
                                        <td class="py-4 px-4 text-right font-bold text-slate-900">
                                            {{ $item->formatted_price }}
                                        </td>
                                    @endif
                                    <td class="py-4 px-5 text-center">
                                        <a href="{{ route('transactions.create', ['item_id' => $item->id]) }}" 
                                           class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold bg-indigo-50 text-indigo-700 hover:bg-indigo-100 transition"
                                           title="Catat Mutasi Stok">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                            </svg>
                                            <span>Mutasi</span>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-10 text-center text-slate-400">
                                        Belum ada data barang.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Recent Stock Transactions Log Preview -->
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">Log Mutasi Stok Terkini</h2>
                        <p class="text-xs text-slate-500 mt-0.5">
                            @if (auth()->user()->isAdmin())
                                Aktivitas keluar-masuk stok oleh seluruh petugas
                            @else
                                Aktivitas transaksi stok yang Anda catat
                            @endif
                        </p>
                    </div>
                    <a href="{{ route('transactions.index') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800 flex items-center gap-1 group">
                        <span>Lihat Semua Log</span>
                        <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-600">
                        <thead class="bg-slate-50/80 text-[11px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-100">
                            <tr>
                                <th class="py-3 px-5">Waktu</th>
                                <th class="py-3 px-4">Barang</th>
                                <th class="py-3 px-4 text-center">Jenis</th>
                                <th class="py-3 px-4 text-center">Jumlah</th>
                                <th class="py-3 px-5">Petugas</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($recentTransactions as $tx)
                                <tr class="hover:bg-slate-50/60 transition">
                                    <td class="py-3.5 px-5 text-xs text-slate-500 whitespace-nowrap">
                                        {{ $tx->created_at->translatedFormat('d M Y, H:i') }}
                                    </td>
                                    <td class="py-3.5 px-4 font-bold text-slate-900">
                                        {{ $tx->item?->name ?? 'Barang Terhapus' }}
                                    </td>
                                    <td class="py-3.5 px-4 text-center">
                                        @if ($tx->type === 'in')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-black bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                + Masuk
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-black bg-rose-50 text-rose-700 border border-rose-200">
                                                - Keluar
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 text-center font-extrabold text-slate-900">
                                        {{ number_format($tx->quantity, 0, ',', '.') }} Unit
                                    </td>
                                    <td class="py-3.5 px-5 text-xs text-slate-600 font-semibold">
                                        {{ $tx->user?->name ?? '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-slate-400">
                                        Belum ada riwayat transaksi stok yang tercatat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        <!-- Right: Actions & Category Distribution (1 col wide) -->
        <div class="space-y-6">
            
            <!-- Quick Actions Hub -->
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 space-y-4">
                <h3 class="text-base font-extrabold text-slate-900">Pusat Aksi Operasional</h3>
                <div class="space-y-2.5">
                    
                    <!-- Transaksi Stok Cepat (All) -->
                    <a href="{{ route('transactions.create') }}" 
                       class="flex items-center justify-between p-3.5 rounded-2xl border border-slate-200/80 hover:border-indigo-300 hover:bg-indigo-50/50 hover:shadow-sm group transition-all duration-200">
                        <div class="flex items-center gap-3.5">
                            <div class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center group-hover:scale-105 group-hover:bg-indigo-600 group-hover:text-white transition-all">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                </svg>
                            </div>
                            <div class="text-left">
                                <div class="text-sm font-bold text-slate-800 group-hover:text-indigo-700">+ Catat Mutasi Stok</div>
                                <div class="text-[11px] text-slate-400">Barang masuk & keluar fisik</div>
                            </div>
                        </div>
                        <svg class="w-4 h-4 text-slate-400 group-hover:text-indigo-600 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>

                    <!-- Riwayat Transaksi (All) -->
                    <a href="{{ route('transactions.index') }}" 
                       class="flex items-center justify-between p-3.5 rounded-2xl border border-slate-200/80 hover:border-emerald-300 hover:bg-emerald-50/50 hover:shadow-sm group transition-all duration-200">
                        <div class="flex items-center gap-3.5">
                            <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center group-hover:scale-105 group-hover:bg-emerald-600 group-hover:text-white transition-all">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <div class="text-left">
                                <div class="text-sm font-bold text-slate-800 group-hover:text-emerald-700">Audit Trail / Riwayat</div>
                                <div class="text-[11px] text-slate-400">Log lengkap keluar-masuk stok</div>
                            </div>
                        </div>
                        <svg class="w-4 h-4 text-slate-400 group-hover:text-emerald-600 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>

                    <!-- Admin-Only Actions -->
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('items.create') }}" 
                           class="flex items-center justify-between p-3.5 rounded-2xl border border-slate-200/80 hover:border-blue-300 hover:bg-blue-50/50 hover:shadow-sm group transition-all duration-200">
                            <div class="flex items-center gap-3.5">
                                <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center group-hover:scale-105 group-hover:bg-blue-600 group-hover:text-white transition-all">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                </div>
                                <div class="text-left">
                                    <div class="text-sm font-bold text-slate-800 group-hover:text-blue-700">Tambah Barang Baru</div>
                                    <div class="text-[11px] text-slate-400">Master data SKU baru</div>
                                </div>
                            </div>
                            <svg class="w-4 h-4 text-slate-400 group-hover:text-blue-600 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>

                        <a href="{{ route('categories.index') }}" 
                           class="flex items-center justify-between p-3.5 rounded-2xl border border-slate-200/80 hover:border-violet-300 hover:bg-violet-50/50 hover:shadow-sm group transition-all duration-200">
                            <div class="flex items-center gap-3.5">
                                <div class="w-10 h-10 rounded-xl bg-violet-100 text-violet-700 flex items-center justify-center group-hover:scale-105 group-hover:bg-violet-600 group-hover:text-white transition-all">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                    </svg>
                                </div>
                                <div class="text-left">
                                    <div class="text-sm font-bold text-slate-800 group-hover:text-violet-700">Kelola Kategori</div>
                                    <div class="text-[11px] text-slate-400">Pengelompokan barang</div>
                                </div>
                            </div>
                            <svg class="w-4 h-4 text-slate-400 group-hover:text-violet-600 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>

                        <a href="{{ route('users.index') }}" 
                           class="flex items-center justify-between p-3.5 rounded-2xl border border-slate-200/80 hover:border-slate-300 hover:bg-slate-100/70 hover:shadow-sm group transition-all duration-200">
                            <div class="flex items-center gap-3.5">
                                <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center group-hover:scale-105 group-hover:bg-slate-800 group-hover:text-white transition-all">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                </div>
                                <div class="text-left">
                                    <div class="text-sm font-bold text-slate-800 group-hover:text-slate-900">Manajemen Pengguna</div>
                                    <div class="text-[11px] text-slate-400">Role Admin & Staff</div>
                                </div>
                            </div>
                            <svg class="w-4 h-4 text-slate-400 group-hover:text-slate-700 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    @endif

                </div>
            </div>

            <!-- Category Distribution Widget -->
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 space-y-5">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Distribusi Kategori</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Persentase stok fisik barang</p>
                    </div>
                    <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-slate-100 text-slate-600">
                        {{ $categoryBreakdown->count() }} Kategori
                    </span>
                </div>

                <div class="space-y-4">
                    @forelse ($categoryBreakdown as $category)
                        @php
                            $percentage = $totalStockCount > 0 ? round(($category->items_sum_stock / $totalStockCount) * 100) : 0;
                        @endphp
                        <div>
                            <div class="flex items-center justify-between text-xs mb-1.5">
                                <a href="{{ route('items.index', ['category_id' => $category->id]) }}" class="font-bold text-slate-800 hover:text-indigo-600 transition truncate max-w-[170px]">
                                    {{ $category->name }}
                                </a>
                                <span class="text-slate-500 font-semibold text-[11px]">
                                    {{ $category->items_count }} item &bull; {{ $category->items_sum_stock ?? 0 }} unit ({{ $percentage }}%)
                                </span>
                            </div>
                            <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                                <div class="h-full bg-gradient-to-r from-indigo-500 to-blue-600 rounded-full transition-all duration-700" style="width: {{ $percentage }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-4">Belum ada kategori terdaftar.</p>
                    @endforelse
                </div>
            </div>

        </div>

    </div>

</div>

@if (auth()->user()->isAdmin())
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Admin 7-Day Chart
        const ctx = document.getElementById('stockMovementChart');
        if (!ctx || typeof Chart === 'undefined') return;

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($chartLabels),
                datasets: [
                    {
                        label: 'Barang Masuk',
                        data: @json($chartInData),
                        backgroundColor: 'rgba(16, 185, 129, 0.85)',
                        borderColor: 'rgb(16, 185, 129)',
                        borderWidth: 1,
                        borderRadius: 6
                    },
                    {
                        label: 'Barang Keluar',
                        data: @json($chartOutData),
                        backgroundColor: 'rgba(244, 63, 94, 0.85)',
                        borderColor: 'rgb(244, 63, 94)',
                        borderWidth: 1,
                        borderRadius: 6
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    });
</script>
@endpush
@endif
@endsection
