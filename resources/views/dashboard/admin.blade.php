@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- Industrial Executive Header Banner -->
    <div class="animate-fade-in-up relative overflow-hidden rounded-xl bg-zinc-900/90 border border-zinc-800 p-6 sm:p-7 shadow-lg shadow-black/20">
        <div class="absolute -right-16 -top-16 w-72 h-72 bg-orange-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="space-y-1.5 max-w-2xl">
                <div class="text-orange-400 text-xs font-semibold uppercase tracking-wider">
                    ENTERPRISE INVENTORY ERP &bull; ADMIN CONTROL CENTER
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-white">
                    Dashboard Eksekutif <span class="text-orange-400">STOCKIFY</span>
                </h1>
                <p class="text-zinc-400 text-sm leading-relaxed">
                    Selamat datang, <strong class="text-white">{{ auth()->user()->name }}</strong>. Pantau kesehatan stok, valuasi aset gudang, aktivitas pengguna, dan performa inventaris secara terpusat.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <a href="{{ route('items.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg text-xs font-semibold text-zinc-950 bg-orange-500 hover:bg-orange-600 focus:ring-2 focus:ring-orange-500 transition-all duration-150 active:scale-[0.97]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Tambah Barang</span>
                </a>
                <a href="{{ route('transactions.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg text-xs font-semibold text-zinc-200 bg-zinc-800 hover:bg-zinc-700 border border-zinc-700 transition-all duration-150 active:scale-[0.97]">
                    <svg class="w-4 h-4 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                    </svg>
                    <span>+ Transaksi Stok</span>
                </a>
                <a href="{{ route('audit-logs.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg text-xs font-semibold text-zinc-200 bg-zinc-800 hover:bg-zinc-700 border border-zinc-700 transition-all duration-150 active:scale-[0.97]">
                    <span>Audit Log</span>
                </a>
            </div>
        </div>
    </div>

    <!-- 6 Primary Admin KPI Cards -->
    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-4">
        <a href="{{ route('items.index') }}" class="animate-fade-in-up stagger-1 group bg-zinc-900 border border-zinc-800 p-5 rounded-xl shadow-lg shadow-black/20 transition-all duration-200 ease-out hover:-translate-y-0.5 hover:border-orange-500/40 hover:shadow-lg hover:shadow-orange-500/5">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-zinc-400">Total Jenis Barang</span>
                <span class="w-9 h-9 rounded-lg bg-zinc-800 border border-zinc-700 text-orange-400 flex items-center justify-center group-hover:scale-105 transition-transform">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                </span>
            </div>
            <div wire:ignore x-data="{ val: 0, target: {{ (int) $totalItemsCount }}, init() { const d = 700, t0 = performance.now(); const tick = (now) => { const p = Math.min((now - t0) / d, 1); this.val = Math.round(this.target * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(tick); }; requestAnimationFrame(tick); } }" x-text="val.toLocaleString('id-ID')" class="mt-3 text-2xl font-bold tracking-tight text-white tabular-nums">{{ number_format($totalItemsCount, 0, ',', '.') }}</div>
            <div class="mt-1 text-[11px] font-medium text-zinc-400 tabular-nums">Total Stok Fisik: <span wire:ignore x-data="{ val: 0, target: {{ (int) $totalStockCount }}, init() { const d = 700, t0 = performance.now(); const tick = (now) => { const p = Math.min((now - t0) / d, 1); this.val = Math.round(this.target * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(tick); }; requestAnimationFrame(tick); } }" x-text="val.toLocaleString('id-ID')">{{ number_format($totalStockCount, 0, ',', '.') }}</span> unit</div>
        </a>

        <a href="{{ route('categories.index') }}" class="animate-fade-in-up stagger-2 group bg-zinc-900 border border-zinc-800 p-5 rounded-xl shadow-lg shadow-black/20 transition-all duration-200 ease-out hover:-translate-y-0.5 hover:border-orange-500/40 hover:shadow-lg hover:shadow-orange-500/5">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-zinc-400">Total Kategori</span>
                <span class="w-9 h-9 rounded-lg bg-zinc-800 border border-zinc-700 text-orange-400 flex items-center justify-center group-hover:scale-105 transition-transform">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
                </span>
            </div>
            <div wire:ignore x-data="{ val: 0, target: {{ (int) $totalCategoriesCount }}, init() { const d = 700, t0 = performance.now(); const tick = (now) => { const p = Math.min((now - t0) / d, 1); this.val = Math.round(this.target * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(tick); }; requestAnimationFrame(tick); } }" x-text="val.toLocaleString('id-ID')" class="mt-3 text-2xl font-bold tracking-tight text-white tabular-nums">{{ number_format($totalCategoriesCount, 0, ',', '.') }}</div>
            <div class="mt-1 text-[11px] font-medium text-zinc-400">Klasifikasi aktif</div>
        </a>

        <a href="{{ route('suppliers.index') }}" class="animate-fade-in-up stagger-3 group bg-zinc-900 border border-zinc-800 p-5 rounded-xl shadow-lg shadow-black/20 transition-all duration-200 ease-out hover:-translate-y-0.5 hover:border-orange-500/40 hover:shadow-lg hover:shadow-orange-500/5">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-zinc-400">Total Supplier</span>
                <span class="w-9 h-9 rounded-lg bg-zinc-800 border border-zinc-700 text-orange-400 flex items-center justify-center group-hover:scale-105 transition-transform">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5" /></svg>
                </span>
            </div>
            <div wire:ignore x-data="{ val: 0, target: {{ (int) $totalSuppliersCount }}, init() { const d = 700, t0 = performance.now(); const tick = (now) => { const p = Math.min((now - t0) / d, 1); this.val = Math.round(this.target * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(tick); }; requestAnimationFrame(tick); } }" x-text="val.toLocaleString('id-ID')" class="mt-3 text-2xl font-bold tracking-tight text-white tabular-nums">{{ number_format($totalSuppliersCount, 0, ',', '.') }}</div>
            <div class="mt-1 text-[11px] font-medium text-zinc-400">Mitra pemasok</div>
        </a>

        <a href="{{ route('users.index') }}" class="animate-fade-in-up stagger-4 group bg-zinc-900 border border-zinc-800 p-5 rounded-xl shadow-lg shadow-black/20 transition-all duration-200 ease-out hover:-translate-y-0.5 hover:border-orange-500/40 hover:shadow-lg hover:shadow-orange-500/5">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-zinc-400">Total Pengguna</span>
                <span class="w-9 h-9 rounded-lg bg-zinc-800 border border-zinc-700 text-orange-400 flex items-center justify-center group-hover:scale-105 transition-transform">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197" /></svg>
                </span>
            </div>
            <div wire:ignore x-data="{ val: 0, target: {{ (int) $totalUsersCount }}, init() { const d = 700, t0 = performance.now(); const tick = (now) => { const p = Math.min((now - t0) / d, 1); this.val = Math.round(this.target * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(tick); }; requestAnimationFrame(tick); } }" x-text="val.toLocaleString('id-ID')" class="mt-3 text-2xl font-bold tracking-tight text-white tabular-nums">{{ number_format($totalUsersCount, 0, ',', '.') }}</div>
            <div class="mt-1 text-[11px] font-medium text-zinc-400">Admin &amp; Staff</div>
        </a>

        <a href="{{ route('restocks.index') }}" class="animate-fade-in-up stagger-5 group border-amber-500/50 bg-gradient-to-br from-zinc-900 via-zinc-900 to-amber-950/30 border p-5 rounded-xl shadow-lg shadow-black/20 transition-all duration-200 ease-out hover:-translate-y-0.5 hover:border-amber-500/60 hover:shadow-lg hover:shadow-amber-500/10">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-amber-300">Stok Kritis</span>
                <span class="w-9 h-9 rounded-lg bg-amber-500/15 border border-amber-500/30 text-amber-400 flex items-center justify-center group-hover:scale-105 transition-transform">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                </span>
            </div>
            <div wire:ignore x-data="{ val: 0, target: {{ (int) $criticalStockCount }}, init() { const d = 700, t0 = performance.now(); const tick = (now) => { const p = Math.min((now - t0) / d, 1); this.val = Math.round(this.target * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(tick); }; requestAnimationFrame(tick); } }" x-text="val.toLocaleString('id-ID')" class="mt-3 text-2xl font-bold tracking-tight tabular-nums text-amber-400">{{ number_format($criticalStockCount, 0, ',', '.') }}</div>
            <div class="mt-1 text-[11px] font-medium text-zinc-400 tabular-nums">{{ $lowStockCount }} menipis &bull; {{ $outOfStockCount }} habis</div>
        </a>

        <a href="{{ route('transactions.index') }}" class="animate-fade-in-up stagger-6 group bg-zinc-900 border border-zinc-800 p-5 rounded-xl shadow-lg shadow-black/20 transition-all duration-200 ease-out hover:-translate-y-0.5 hover:border-orange-500/40 hover:shadow-lg hover:shadow-orange-500/5">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-zinc-400">Total Transaksi</span>
                <span class="w-9 h-9 rounded-lg bg-zinc-800 border border-zinc-700 text-orange-400 flex items-center justify-center group-hover:scale-105 transition-transform">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" /></svg>
                </span>
            </div>
            <div wire:ignore x-data="{ val: 0, target: {{ (int) $totalTransactionsCount }}, init() { const d = 700, t0 = performance.now(); const tick = (now) => { const p = Math.min((now - t0) / d, 1); this.val = Math.round(this.target * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(tick); }; requestAnimationFrame(tick); } }" x-text="val.toLocaleString('id-ID')" class="mt-3 text-2xl font-bold tracking-tight text-white tabular-nums">{{ number_format($totalTransactionsCount, 0, ',', '.') }}</div>
            <div class="mt-1 text-[11px] font-medium text-zinc-400">Mutasi tercatat</div>
        </a>
    </div>

    <!-- Financial Valuation & Operational Status Strip -->
    <div class="animate-fade-in-up stagger-3 grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="bg-zinc-900 border border-zinc-800 p-5 rounded-xl shadow-lg shadow-black/20 transition-all duration-200 ease-out hover:-translate-y-0.5 hover:border-orange-500/40 hover:shadow-lg hover:shadow-orange-500/5 flex items-center justify-between">
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-semibold uppercase tracking-wider text-zinc-400">Estimasi Valuasi Aset</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-orange-500/15 text-orange-400 border border-orange-500/30">Hanya Admin</span>
                </div>
                <div wire:ignore x-data="{ val: 0, target: {{ (int) round($totalInventoryValue) }}, init() { const d = 700, t0 = performance.now(); const tick = (now) => { const p = Math.min((now - t0) / d, 1); this.val = Math.round(this.target * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(tick); }; requestAnimationFrame(tick); } }" x-text="'Rp ' + val.toLocaleString('id-ID')" class="mt-2 text-2xl sm:text-3xl font-bold tracking-tight text-white tabular-nums">
                    Rp {{ number_format($totalInventoryValue, 0, ',', '.') }}
                </div>
                <p class="mt-1 text-xs text-zinc-400">Akumulasi nilai stok gudang aktif</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-orange-500/15 border border-orange-500/30 text-orange-400 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </div>
        </div>

        <div class="bg-zinc-900 border border-zinc-800 p-5 rounded-xl shadow-lg shadow-black/20 transition-all duration-200 ease-out hover:-translate-y-0.5 hover:border-orange-500/40 hover:shadow-lg hover:shadow-orange-500/5 flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-zinc-400">Approval Stock Opname</span>
                <div class="mt-2 text-2xl font-bold tracking-tight tabular-nums {{ $pendingOpnamesCount > 0 ? 'text-amber-400' : 'text-white' }}">
                    {{ $pendingOpnamesCount }} Menunggu
                </div>
                <a href="{{ route('opnames.index') }}" class="mt-1 inline-block text-xs font-semibold text-orange-400 hover:text-orange-300">Tinjau Pengajuan &rarr;</a>
            </div>
            <div class="w-12 h-12 rounded-xl bg-zinc-800 border border-zinc-700 text-amber-400 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2m-6 9l2 2 4-4" /></svg>
            </div>
        </div>

        <div class="bg-zinc-900 border border-zinc-800 p-5 rounded-xl shadow-lg shadow-black/20 transition-all duration-200 ease-out hover:-translate-y-0.5 hover:border-orange-500/40 hover:shadow-lg hover:shadow-orange-500/5 flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold uppercase tracking-wider text-zinc-400">Order Pengadaan Aktif</span>
                <div class="mt-2 text-2xl font-bold tracking-tight text-white tabular-nums">
                    {{ $activeRestocksCount }} PO Berjalan
                </div>
                <a href="{{ route('restocks.index') }}" class="mt-1 inline-block text-xs font-semibold text-orange-400 hover:text-orange-300">Kelola Pengadaan &rarr;</a>
            </div>
            <div class="w-12 h-12 rounded-xl bg-zinc-800 border border-zinc-700 text-orange-400 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
            </div>
        </div>
    </div>

    <!-- Dual Charts: Stock Movement & Inventory Development (Dark Theme) -->
    <div class="animate-fade-in-up stagger-4 grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-zinc-900/90 border border-zinc-800 rounded-xl p-6 shadow-lg shadow-black/20">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-base font-bold tracking-tight text-white">Grafik Pergerakan Stok (7 Hari Terakhir)</h2>
                    <p class="text-xs text-zinc-400 mt-0.5">Perbandingan kuantitas barang masuk vs keluar</p>
                </div>
                <span class="px-2.5 py-1 rounded-md bg-zinc-800 border border-zinc-700 text-orange-400 text-[11px] font-semibold">In vs Out</span>
            </div>
            <div class="h-64">
                <canvas id="adminMovementChart"></canvas>
            </div>
        </div>

        <div class="bg-zinc-900/90 border border-zinc-800 rounded-xl p-6 shadow-lg shadow-black/20">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-base font-bold tracking-tight text-white">Grafik Perkembangan Inventaris</h2>
                    <p class="text-xs text-zinc-400 mt-0.5">Tren akumulasi total stok fisik 7 hari terakhir</p>
                </div>
                <span class="px-2.5 py-1 rounded-md bg-zinc-800 border border-zinc-700 text-amber-400 text-[11px] font-semibold">Total Unit</span>
            </div>
            <div class="h-64">
                <canvas id="adminInventoryGrowthChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Livewire Instant Search & Filter -->
    <livewire:dashboard-quick-search />

    <!-- System Notifications & All-User Activity Feed -->
    <div class="animate-fade-in-up stagger-5 grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- System Notifications -->
        <div class="bg-zinc-900/90 border border-zinc-800 rounded-xl shadow-lg shadow-black/20 overflow-hidden">
            <div class="px-6 py-4 border-b border-zinc-800 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold tracking-tight text-white">Notifikasi Sistem</h2>
                    <p class="text-xs text-zinc-400">Peringatan stok kritis, opname, dan perubahan master data</p>
                </div>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-400"></span>
                    </span>
                    Live
                </span>
            </div>
            <div class="p-5 space-y-3">
                @if ($criticalStockCount > 0)
                    <div class="flex items-start justify-between gap-3 p-3.5 rounded-lg bg-amber-500/10 border border-amber-500/30 text-amber-200">
                        <div>
                            <div class="text-xs font-bold text-amber-300 flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse shrink-0"></span>
                                <span>{{ $criticalStockCount }} Barang Berstatus Stok Kritis</span>
                            </div>
                            <div class="text-xs text-amber-200/80 mt-0.5">{{ $outOfStockCount }} habis dan {{ $lowStockCount }} menipis di bawah batas minimum.</div>
                        </div>
                        <a href="{{ route('restocks.index') }}" class="text-xs font-semibold text-orange-400 hover:text-orange-300 shrink-0">Restok &rarr;</a>
                    </div>
                @endif

                @if ($pendingOpnamesCount > 0)
                    <div class="flex items-start justify-between gap-3 p-3.5 rounded-lg bg-orange-500/10 border border-orange-500/30 text-orange-200">
                        <div>
                            <div class="text-xs font-bold text-orange-300">{{ $pendingOpnamesCount }} Pengajuan Stock Opname Menunggu Approval</div>
                            <div class="text-xs text-orange-200/80 mt-0.5">Perlu verifikasi Administrator sebelum stok disesuaikan.</div>
                        </div>
                        <a href="{{ route('opnames.index') }}" class="text-xs font-semibold text-orange-400 hover:text-orange-300 shrink-0">Proses &rarr;</a>
                    </div>
                @endif

                @if ($expiringBatches->isNotEmpty())
                    <div class="p-3.5 rounded-lg bg-rose-500/10 border border-rose-500/30 text-rose-200 space-y-2.5">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="text-xs font-bold text-rose-300">{{ $expiringBatches->count() }} Batch Mendekati / Melewati Kedaluwarsa (&le; 30 Hari)</div>
                                <div class="text-xs text-rose-200/80 mt-0.5">Batch terdekat: {{ $expiringBatches->first()->item?->name }} ({{ $expiringBatches->first()->expired_at?->format('d M Y') }}).</div>
                            </div>
                            <a href="{{ route('items.index') }}" class="text-xs font-semibold text-orange-400 hover:text-orange-300 shrink-0">Cek &rarr;</a>
                        </div>
                        <div class="space-y-1.5 pt-2 border-t border-rose-500/20">
                            @foreach ($expiringBatches->take(3) as $batch)
                                <div class="flex items-center justify-between gap-2 text-[11px]">
                                    <span class="truncate text-rose-100">
                                        <span class="font-mono font-semibold">{{ $batch->batch_number }}</span> &bull; {{ $batch->item?->name ?? '-' }} ({{ $batch->expired_at?->format('d M Y') }})
                                    </span>
                                    @if ($batch->isExpired())
                                        <form action="{{ route('batches.write-off', $batch) }}" method="POST" class="inline shrink-0">
                                            @csrf
                                            <button type="submit" class="px-2.5 py-1 rounded-md text-[11px] font-semibold bg-rose-500/15 hover:bg-rose-500/25 text-rose-400 border border-rose-500/30 transition">
                                                Write-Off Expired
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="p-3.5 rounded-lg bg-zinc-950/50 border border-zinc-800/80">
                    <div class="text-[11px] font-semibold uppercase tracking-wider text-zinc-500 mb-2">Audit Log Terbaru</div>
                    <div class="space-y-2">
                        @forelse ($recentAuditLogs as $log)
                            <div class="flex items-center justify-between text-xs py-1.5 border-b border-zinc-800/80 last:border-0">
                                <span class="text-zinc-400 truncate">
                                    <strong class="text-zinc-200">{{ $log->user?->name ?? 'System' }}</strong>
                                    <span>{{ $log->event }} {{ class_basename($log->auditable_type) }} #{{ $log->auditable_id }}</span>
                                </span>
                                <span class="text-[11px] text-zinc-500 shrink-0 ml-2">{{ $log->created_at?->diffForHumans() }}</span>
                            </div>
                        @empty
                            <p class="text-xs text-zinc-500">Belum ada catatan audit master data.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- All User Activities -->
        <div class="bg-zinc-900/90 border border-zinc-800 rounded-xl shadow-lg shadow-black/20 overflow-hidden">
            <div class="px-6 py-4 border-b border-zinc-800 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold tracking-tight text-white">Aktivitas Seluruh Pengguna</h2>
                    <p class="text-xs text-zinc-400">Log mutasi terbaru oleh Admin dan Staff Gudang</p>
                </div>
                <a href="{{ route('transactions.index') }}" class="text-xs font-semibold text-orange-400 hover:text-orange-300">Lihat Semua &rarr;</a>
            </div>
            <div class="divide-y divide-zinc-800/80">
                @forelse ($recentTransactions as $tx)
                    <div class="px-6 py-3.5 flex items-center justify-between gap-3 hover:bg-zinc-800/40 transition">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $tx->type === 'in' ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/30' : 'bg-rose-500/15 text-rose-400 border border-rose-500/30' }}">
                                    {{ $tx->type === 'in' ? 'MASUK' : 'KELUAR' }}
                                </span>
                                <span class="text-xs font-semibold text-white truncate">{{ $tx->item?->name ?? 'Barang Dihapus' }}</span>
                            </div>
                            <div class="text-[11px] text-zinc-400 mt-0.5">
                                Oleh <strong class="text-zinc-200">{{ $tx->user?->name ?? 'User Terhapus' }}</strong> &bull; {{ $tx->created_at?->diffForHumans() }}
                            </div>
                        </div>
                        <div class="text-sm font-bold tabular-nums {{ $tx->type === 'in' ? 'text-emerald-400' : 'text-rose-400' }} shrink-0">
                            {{ $tx->type === 'in' ? '+' : '-' }}{{ number_format($tx->quantity) }}
                        </div>
                    </div>
                @empty
                    <x-empty-state accent="orange" title="Belum ada aktivitas transaksi" description="Semua pergerakan barang masuk dan keluar akan tampil secara real-time di sini." />
                @endforelse
            </div>
        </div>
    </div>

    <!-- Inventory Performance Summary (Preserving All Analytics Headings) -->
    <div class="animate-fade-in-up stagger-6 bg-zinc-900/90 border border-zinc-800 rounded-xl shadow-lg shadow-black/20 p-6 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-bold tracking-tight text-white">Ringkasan Performa Inventaris</h2>
                <p class="text-xs text-zinc-400">Klasifikasi pergerakan stok 30 hari terakhir &amp; barang paling sering keluar</p>
            </div>
            <a href="{{ route('items.export') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-semibold text-zinc-200 bg-zinc-800 hover:bg-zinc-700 border border-zinc-700 transition-all duration-150 active:scale-[0.97] self-start">
                Export CSV Inventaris
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
            <div class="rounded-lg bg-zinc-950/60 border border-zinc-800/80 p-4 transition-all duration-200 ease-out hover:-translate-y-0.5 hover:border-orange-500/40 hover:shadow-lg hover:shadow-orange-500/5">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-orange-400 mb-3">Top 5 Barang Paling Sering Keluar</h3>
                <div class="space-y-2.5">
                    @forelse ($topOutgoingItems as $top)
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-medium text-zinc-300 truncate pr-2">{{ $top->item?->name ?? '-' }}</span>
                            <span class="font-bold text-orange-400 tabular-nums shrink-0">{{ number_format((int) $top->total_out) }}</span>
                        </div>
                    @empty
                        <p class="text-xs text-zinc-500">Belum ada data barang keluar.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-lg bg-zinc-950/60 border border-zinc-800/80 p-4 transition-all duration-200 ease-out hover:-translate-y-0.5 hover:border-orange-500/40 hover:shadow-lg hover:shadow-orange-500/5">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-emerald-400 mb-3">Fast Moving (30 Hari)</h3>
                <div class="space-y-2.5">
                    @forelse ($fastMovingItems as $fm)
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-medium text-zinc-300 truncate pr-2">{{ $fm->name }}</span>
                            <span class="font-bold text-emerald-400 tabular-nums shrink-0">{{ (int) $fm->outgoing_30d }} kel</span>
                        </div>
                    @empty
                        <p class="text-xs text-zinc-500">Belum ada barang fast moving.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-lg bg-zinc-950/60 border border-zinc-800/80 p-4 transition-all duration-200 ease-out hover:-translate-y-0.5 hover:border-orange-500/40 hover:shadow-lg hover:shadow-orange-500/5">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-amber-400 mb-3">Slow Moving (30 Hari)</h3>
                <div class="space-y-2.5">
                    @forelse ($slowMovingItems as $sm)
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-medium text-zinc-300 truncate pr-2">{{ $sm->name }}</span>
                            <span class="font-bold text-amber-400 tabular-nums shrink-0">{{ (int) $sm->outgoing_30d }} kel</span>
                        </div>
                    @empty
                        <p class="text-xs text-zinc-500">Belum ada barang slow moving.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-lg bg-zinc-950/60 border border-zinc-800/80 p-4 transition-all duration-200 ease-out hover:-translate-y-0.5 hover:border-orange-500/40 hover:shadow-lg hover:shadow-orange-500/5">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-rose-400 mb-3">Dead Stock (30 Hari)</h3>
                <div class="space-y-2.5">
                    @forelse ($deadStockItems as $ds)
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-medium text-zinc-300 truncate pr-2">{{ $ds->name }}</span>
                            <span class="font-bold text-rose-400 tabular-nums shrink-0">{{ $ds->stock }} stok</span>
                        </div>
                    @empty
                        <p class="text-xs text-zinc-500">Tidak ada dead stock terdeteksi.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof Chart === 'undefined') return;

        const labels = @json($chartLabels);
        const inData = @json($chartInData);
        const outData = @json($chartOutData);
        const growthData = @json($inventoryGrowthData);

        const darkScaleOptions = {
            x: {
                ticks: { color: '#A1A1AA' },
                grid: { color: 'rgba(255, 255, 255, 0.06)' }
            },
            y: {
                beginAtZero: true,
                ticks: { color: '#A1A1AA' },
                grid: { color: 'rgba(255, 255, 255, 0.06)' }
            }
        };

        const darkPluginOptions = {
            legend: {
                position: 'bottom',
                labels: { color: '#A1A1AA' }
            },
            tooltip: {
                backgroundColor: '#18181B',
                borderColor: '#27272A',
                borderWidth: 1,
                titleColor: '#FFFFFF',
                bodyColor: '#E4E4E7'
            }
        };

        const moveCtx = document.getElementById('adminMovementChart');
        if (moveCtx) {
            new Chart(moveCtx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Barang Masuk',
                            data: inData,
                            backgroundColor: '#F97316',
                            borderRadius: 6,
                        },
                        {
                            label: 'Barang Keluar',
                            data: outData,
                            backgroundColor: '#FBBF24',
                            borderRadius: 6,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: { duration: 750, easing: 'easeOutQuart' },
                    plugins: darkPluginOptions,
                    scales: darkScaleOptions
                }
            });
        }

        const growthCtx = document.getElementById('adminInventoryGrowthChart');
        if (growthCtx) {
            new Chart(growthCtx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Total Stok Fisik',
                            data: growthData,
                            borderColor: '#F97316',
                            backgroundColor: 'rgba(249, 115, 22, 0.14)',
                            fill: true,
                            tension: 0.35,
                            borderWidth: 2.5,
                            pointRadius: 4,
                            pointBackgroundColor: '#FBBF24'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: { duration: 750, easing: 'easeOutQuart' },
                    plugins: darkPluginOptions,
                    scales: darkScaleOptions
                }
            });
        }
    });
</script>
@endpush
@endsection
