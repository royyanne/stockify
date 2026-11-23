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
                    Sistem pemantauan stok cerdas dan pengelolaan inventaris toko & gudang. Seluruh data tercatat otomatis, akurat, dan terstruktur.
                </p>
            </div>

            <!-- Quick Action Hub -->
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('items.create') }}" 
                   class="inline-flex items-center gap-2.5 px-6 py-3 rounded-2xl text-xs sm:text-sm font-bold text-slate-950 bg-white hover:bg-slate-100 shadow-xl shadow-white/10 active:scale-95 transition-all">
                    <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Tambah Barang</span>
                </a>
                <a href="{{ route('items.index') }}" 
                   class="inline-flex items-center gap-2.5 px-6 py-3 rounded-2xl text-xs sm:text-sm font-bold text-white bg-white/10 hover:bg-white/20 border border-white/15 backdrop-blur-md active:scale-95 transition-all">
                    <svg class="w-4 h-4 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                    </svg>
                    <span>Lihat Semua Barang</span>
                </a>
            </div>
        </div>
    </div>

    <!-- 4 Main KPI Statistics Cards with Gradient Highlights -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        
        <!-- KPI 1: Total Jenis Barang -->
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

        <!-- KPI 2: Total Stok Fisik -->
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

        <!-- KPI 3: Estimasi Nilai Aset Stok -->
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
                <span class="text-indigo-600 font-semibold">Asset Value</span>
            </div>
        </div>

        <!-- KPI 4: Kategori Terdaftar -->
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
                <a href="{{ route('categories.index') }}" class="text-xs font-bold text-violet-600 hover:text-violet-800 hover:underline">Kelola &rarr;</a>
            </div>
            <div class="mt-3.5 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                <span>Grup produk</span>
                <span class="text-slate-400 font-medium">Terorganisir</span>
            </div>
        </div>

    </div>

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

    <!-- Alert Banners for Attention Needed -->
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
                            <p class="text-xs text-amber-700 mt-0.5">Terdapat <strong>{{ $lowStockCount }} barang</strong> di bawah batas kritis (&le; 5 unit).</p>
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
            
            <!-- Recent Items Card -->
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">Barang Baru Ditambahkan</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Aktivitas pencatatan inventaris terbaru</p>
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
                                <th scope="col" class="py-3.5 px-4 text-right">Harga Satuan</th>
                                <th scope="col" class="py-3.5 px-5 text-center">Aksi</th>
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
                                        @elseif ($item->stock <= 5)
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                                {{ $item->stock }} Unit
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                {{ $item->stock }} Unit
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-4 text-right font-bold text-slate-900">
                                        {{ $item->formatted_price }}
                                    </td>
                                    <td class="py-4 px-5 text-center">
                                        <a href="{{ route('items.edit', $item) }}" 
                                           class="inline-flex items-center justify-center p-2 rounded-xl text-slate-500 hover:text-indigo-600 hover:bg-indigo-50 transition"
                                           title="Edit Barang">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-10 text-center text-slate-400">
                                        Belum ada data barang. Silakan tambah barang baru.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Stok Menipis Table -->
            @if ($lowStockItems->isNotEmpty())
                <div class="bg-white rounded-3xl border border-amber-200/80 shadow-xs overflow-hidden">
                    <div class="p-6 border-b border-amber-100 bg-amber-50/40 flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-500 animate-ping"></span>
                            <h2 class="text-base font-extrabold text-slate-900">Perhatian Khusus: Stok Menipis (&le; 5 Unit)</h2>
                        </div>
                        <span class="text-xs font-bold px-3 py-1 rounded-full bg-amber-100 text-amber-800">
                            {{ $lowStockItems->count() }} Perlu Restok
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
                                                {{ $item->stock }} Unit
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-5 text-center">
                                            <a href="{{ route('items.edit', $item) }}" 
                                               class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl text-xs font-bold bg-indigo-50 text-indigo-700 hover:bg-indigo-100 active:scale-95 transition">
                                                <span>Update Stok</span>
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                                </svg>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

        </div>

        <!-- Right: Actions & Category Distribution (1 col wide) -->
        <div class="space-y-6">
            
            <!-- Quick Actions Card with Gradient Accents -->
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 space-y-4">
                <h3 class="text-base font-extrabold text-slate-900">Pusat Aksi Cepat</h3>
                <div class="space-y-2.5">
                    
                    <a href="{{ route('items.create') }}" 
                       class="flex items-center justify-between p-3.5 rounded-2xl border border-slate-200/80 hover:border-indigo-300 hover:bg-indigo-50/50 hover:shadow-sm group transition-all duration-200">
                        <div class="flex items-center gap-3.5">
                            <div class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center group-hover:scale-105 group-hover:bg-indigo-600 group-hover:text-white transition-all">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                            </div>
                            <div class="text-left">
                                <div class="text-sm font-bold text-slate-800 group-hover:text-indigo-700">Tambah Barang Baru</div>
                                <div class="text-[11px] text-slate-400">Input stok dan harga awal</div>
                            </div>
                        </div>
                        <svg class="w-4 h-4 text-slate-400 group-hover:text-indigo-600 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>

                    <a href="{{ route('items.index') }}" 
                       class="flex items-center justify-between p-3.5 rounded-2xl border border-slate-200/80 hover:border-blue-300 hover:bg-blue-50/50 hover:shadow-sm group transition-all duration-200">
                        <div class="flex items-center gap-3.5">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center group-hover:scale-105 group-hover:bg-blue-600 group-hover:text-white transition-all">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                            </div>
                            <div class="text-left">
                                <div class="text-sm font-bold text-slate-800 group-hover:text-blue-700">Tabel Data Barang</div>
                                <div class="text-[11px] text-slate-400">Pencarian & filter lengkap</div>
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
                                <div class="text-[11px] text-slate-400">Struktur grup & klasifikasi</div>
                            </div>
                        </div>
                        <svg class="w-4 h-4 text-slate-400 group-hover:text-violet-600 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>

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
@endsection
