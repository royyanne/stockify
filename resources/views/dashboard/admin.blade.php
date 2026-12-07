@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- Enterprise ERP Header Banner -->
    <div class="animate-fade-in-up relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#0B1120] via-[#111C35] to-[#1E1B4B] text-white p-6 sm:p-8 shadow-[0_20px_50px_rgba(15,23,42,0.16)] border border-slate-800/80">
        <div class="absolute -right-16 -top-16 w-72 h-72 bg-indigo-500/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute right-1/4 -bottom-16 w-56 h-56 bg-blue-500/15 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="space-y-2 max-w-2xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-[11px] font-bold badge-shimmer bg-white/10 text-indigo-200 border border-white/10">
                    <span class="w-2 h-2 rounded-full bg-indigo-400 animate-pulse"></span>
                    <span>ENTERPRISE INVENTORY ERP &bull; ADMIN CONTROL CENTER</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-white">
                    Dashboard Eksekutif <span class="text-indigo-300">STOCKIFY</span>
                </h1>
                <p class="text-slate-300 text-sm leading-relaxed">
                    Selamat datang, <strong class="text-white">{{ auth()->user()->name }}</strong>. Pantau kesehatan stok, valuasi aset gudang, aktivitas pengguna, dan performa inventaris secara terpusat.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="{{ route('items.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold text-slate-900 bg-white hover:bg-slate-100 shadow-sm active:scale-[0.98] transition">
                    <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Tambah Barang</span>
                </a>
                <a href="{{ route('transactions.create') }}"
                   class="btn-shimmer inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 shadow-md shadow-indigo-600/25 active:scale-[0.98] transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                    </svg>
                    <span>+ Transaksi Stok</span>
                </a>
                <a href="{{ route('audit-logs.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold text-indigo-200 bg-indigo-500/15 hover:bg-indigo-500/25 border border-indigo-400/30 active:scale-[0.98] transition">
                    <span>Audit Log</span>
                </a>
            </div>
        </div>
    </div>

    <!-- 6 Primary Admin KPI Cards -->
    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-4">
        <a href="{{ route('items.index') }}" class="animate-fade-in-up stagger-1 group bg-white rounded-2xl p-5 border border-slate-200/80 shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-xl hover:-translate-y-1 hover:border-indigo-200 transition-all duration-300">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Jenis Barang</span>
                <span class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-blue-600 text-white shadow-sm shadow-indigo-500/25 flex items-center justify-center group-hover:scale-105 transition-transform">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                </span>
            </div>
            <div class="mt-3 text-2xl font-black text-slate-900 tabular-nums">{{ number_format($totalItemsCount, 0, ',', '.') }}</div>
            <div class="mt-1 text-[11px] font-semibold text-indigo-600 tabular-nums">Total Stok Fisik: {{ number_format($totalStockCount, 0, ',', '.') }} unit</div>
        </a>

        <a href="{{ route('categories.index') }}" class="animate-fade-in-up stagger-2 group bg-white rounded-2xl p-5 border border-slate-200/80 shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-xl hover:-translate-y-1 hover:border-teal-200 transition-all duration-300">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Kategori</span>
                <span class="w-10 h-10 rounded-xl bg-gradient-to-br from-teal-500 to-emerald-600 text-white shadow-sm shadow-teal-500/25 flex items-center justify-center group-hover:scale-105 transition-transform">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
                </span>
            </div>
            <div class="mt-3 text-2xl font-black text-slate-900 tabular-nums">{{ number_format($totalCategoriesCount, 0, ',', '.') }}</div>
            <div class="mt-1 text-[11px] font-semibold text-teal-600">Klasifikasi aktif</div>
        </a>

        <a href="{{ route('suppliers.index') }}" class="animate-fade-in-up stagger-3 group bg-white rounded-2xl p-5 border border-slate-200/80 shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-xl hover:-translate-y-1 hover:border-blue-200 transition-all duration-300">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Supplier</span>
                <span class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-cyan-600 text-white shadow-sm shadow-blue-500/25 flex items-center justify-center group-hover:scale-105 transition-transform">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5" /></svg>
                </span>
            </div>
            <div class="mt-3 text-2xl font-black text-slate-900 tabular-nums">{{ number_format($totalSuppliersCount, 0, ',', '.') }}</div>
            <div class="mt-1 text-[11px] font-semibold text-blue-600">Mitra pemasok</div>
        </a>

        <a href="{{ route('users.index') }}" class="animate-fade-in-up stagger-4 group bg-white rounded-2xl p-5 border border-slate-200/80 shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-xl hover:-translate-y-1 hover:border-slate-300 transition-all duration-300">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Pengguna</span>
                <span class="w-10 h-10 rounded-xl bg-gradient-to-br from-slate-700 to-slate-900 text-white shadow-sm shadow-slate-700/20 flex items-center justify-center group-hover:scale-105 transition-transform">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197" /></svg>
                </span>
            </div>
            <div class="mt-3 text-2xl font-black text-slate-900 tabular-nums">{{ number_format($totalUsersCount, 0, ',', '.') }}</div>
            <div class="mt-1 text-[11px] font-semibold text-slate-500">Admin &amp; Staff</div>
        </a>

        <a href="{{ route('restocks.index') }}" class="animate-fade-in-up stagger-5 group bg-white rounded-2xl p-5 border border-slate-200/80 shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-xl hover:-translate-y-1 hover:border-rose-200 transition-all duration-300">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Stok Kritis</span>
                <span class="w-10 h-10 rounded-xl bg-gradient-to-br {{ $criticalStockCount > 0 ? 'from-rose-500 to-pink-600 shadow-rose-500/25' : 'from-emerald-500 to-teal-600 shadow-emerald-500/25' }} text-white shadow-sm flex items-center justify-center group-hover:scale-105 transition-transform">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                </span>
            </div>
            <div class="mt-3 text-2xl font-black tabular-nums {{ $criticalStockCount > 0 ? 'text-rose-600' : 'text-slate-900' }}">{{ number_format($criticalStockCount, 0, ',', '.') }}</div>
            <div class="mt-1 text-[11px] font-semibold text-slate-500 tabular-nums">{{ $lowStockCount }} menipis &bull; {{ $outOfStockCount }} habis</div>
        </a>

        <a href="{{ route('transactions.index') }}" class="animate-fade-in-up stagger-6 group bg-white rounded-2xl p-5 border border-slate-200/80 shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-xl hover:-translate-y-1 hover:border-indigo-200 transition-all duration-300">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Transaksi</span>
                <span class="w-10 h-10 rounded-xl bg-gradient-to-br from-violet-500 to-indigo-600 text-white shadow-sm shadow-violet-500/25 flex items-center justify-center group-hover:scale-105 transition-transform">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" /></svg>
                </span>
            </div>
            <div class="mt-3 text-2xl font-black text-slate-900 tabular-nums">{{ number_format($totalTransactionsCount, 0, ',', '.') }}</div>
            <div class="mt-1 text-[11px] font-semibold text-indigo-600">Mutasi tercatat</div>
        </a>
    </div>

    <!-- Financial Valuation & Operational Status Strip -->
    <div class="animate-fade-in-up stagger-3 grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="saas-card p-6 hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Estimasi Valuasi Aset</span>
                <div class="mt-2 text-2xl sm:text-3xl font-black text-slate-900 tabular-nums">
                    Rp {{ number_format($totalInventoryValue, 0, ',', '.') }}
                </div>
                <p class="mt-1 text-xs text-slate-500">Akumulasi nilai stok gudang aktif (Hanya Admin)</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-indigo-600 to-blue-600 text-white flex items-center justify-center shadow-md shadow-indigo-600/20 shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </div>
        </div>

        <div class="saas-card p-6 hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Approval Stock Opname</span>
                <div class="mt-2 text-2xl font-black tabular-nums {{ $pendingOpnamesCount > 0 ? 'text-amber-600' : 'text-slate-900' }}">
                    {{ $pendingOpnamesCount }} Menunggu
                </div>
                <a href="{{ route('opnames.index') }}" class="mt-1 inline-block text-xs font-bold text-indigo-600 hover:text-indigo-800">Tinjau Pengajuan &rarr;</a>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-amber-400 to-orange-500 text-white shadow-md shadow-amber-500/20 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2m-6 9l2 2 4-4" /></svg>
            </div>
        </div>

        <div class="saas-card p-6 hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Order Pengadaan Aktif</span>
                <div class="mt-2 text-2xl font-black text-slate-900 tabular-nums">
                    {{ $activeRestocksCount }} PO Berjalan
                </div>
                <a href="{{ route('restocks.index') }}" class="mt-1 inline-block text-xs font-bold text-teal-600 hover:text-teal-800">Kelola Pengadaan &rarr;</a>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-teal-500 to-emerald-600 text-white shadow-md shadow-teal-500/20 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
            </div>
        </div>
    </div>

    <!-- Dual Charts: Stock Movement & Inventory Development -->
    <div class="animate-fade-in-up stagger-4 grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="saas-card p-6">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Grafik Pergerakan Stok (7 Hari Terakhir)</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Perbandingan kuantitas barang masuk vs keluar</p>
                </div>
                <span class="px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 text-[11px] font-bold">In vs Out</span>
            </div>
            <div class="h-64">
                <canvas id="adminMovementChart"></canvas>
            </div>
        </div>

        <div class="saas-card p-6">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Grafik Perkembangan Inventaris</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Tren akumulasi total stok fisik 7 hari terakhir</p>
                </div>
                <span class="px-2.5 py-1 rounded-lg bg-teal-50 text-teal-700 text-[11px] font-bold">Total Unit</span>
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
        <div class="saas-card overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Notifikasi Sistem</h2>
                    <p class="text-xs text-slate-500">Peringatan stok kritis, opname, dan perubahan master data</p>
                </div>
                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-blue-50 text-blue-700">Live</span>
            </div>
            <div class="p-5 space-y-3">
                @if ($criticalStockCount > 0)
                    <div class="flex items-start justify-between gap-3 p-3.5 rounded-xl bg-rose-50/70 border border-rose-200/70">
                        <div>
                            <div class="text-xs font-extrabold text-rose-800">{{ $criticalStockCount }} Barang Berstatus Stok Kritis</div>
                            <div class="text-xs text-rose-700/80 mt-0.5">{{ $outOfStockCount }} habis dan {{ $lowStockCount }} menipis di bawah batas minimum.</div>
                        </div>
                        <a href="{{ route('restocks.index') }}" class="text-xs font-bold text-rose-700 hover:underline shrink-0">Restok &rarr;</a>
                    </div>
                @endif

                @if ($pendingOpnamesCount > 0)
                    <div class="flex items-start justify-between gap-3 p-3.5 rounded-xl bg-amber-50/70 border border-amber-200/70">
                        <div>
                            <div class="text-xs font-extrabold text-amber-800">{{ $pendingOpnamesCount }} Pengajuan Stock Opname Menunggu Approval</div>
                            <div class="text-xs text-amber-700/80 mt-0.5">Perlu verifikasi Administrator sebelum stok disesuaikan.</div>
                        </div>
                        <a href="{{ route('opnames.index') }}" class="text-xs font-bold text-amber-700 hover:underline shrink-0">Proses &rarr;</a>
                    </div>
                @endif

                @if ($expiringBatches->isNotEmpty())
                    <div class="flex items-start justify-between gap-3 p-3.5 rounded-xl bg-indigo-50/70 border border-indigo-200/70">
                        <div>
                            <div class="text-xs font-extrabold text-indigo-900">{{ $expiringBatches->count() }} Batch Mendekati Kedaluwarsa (&le; 30 Hari)</div>
                            <div class="text-xs text-indigo-700/80 mt-0.5">Batch terdekat: {{ $expiringBatches->first()->item?->name }} ({{ $expiringBatches->first()->expired_at?->format('d M Y') }}).</div>
                        </div>
                        <a href="{{ route('items.index') }}" class="text-xs font-bold text-indigo-700 hover:underline shrink-0">Cek &rarr;</a>
                    </div>
                @endif

                <div class="pt-2">
                    <div class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400 mb-2">Audit Log Terbaru</div>
                    <div class="space-y-2">
                        @forelse ($recentAuditLogs as $log)
                            <div class="flex items-center justify-between text-xs py-1.5 border-b border-slate-100 last:border-0">
                                <span class="text-slate-700 truncate">
                                    <strong class="text-slate-900">{{ $log->user?->name ?? 'System' }}</strong>
                                    <span class="text-slate-500">{{ $log->event }} {{ class_basename($log->auditable_type) }} #{{ $log->auditable_id }}</span>
                                </span>
                                <span class="text-[11px] text-slate-400 shrink-0 ml-2">{{ $log->created_at?->diffForHumans() }}</span>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400">Belum ada catatan audit master data.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- All User Activities -->
        <div class="saas-card overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Aktivitas Seluruh Pengguna</h2>
                    <p class="text-xs text-slate-500">Log mutasi terbaru oleh Admin dan Staff Gudang</p>
                </div>
                <a href="{{ route('transactions.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-800">Lihat Semua &rarr;</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($recentTransactions as $tx)
                    <div class="px-6 py-3.5 flex items-center justify-between gap-3 hover:bg-slate-50/70 transition">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="inline-flex px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase {{ $tx->type === 'in' ? 'bg-teal-50 text-teal-700' : 'bg-blue-50 text-blue-700' }}">
                                    {{ $tx->type === 'in' ? 'Masuk' : 'Keluar' }}
                                </span>
                                <span class="text-xs font-bold text-slate-900 truncate">{{ $tx->item?->name ?? 'Barang Dihapus' }}</span>
                            </div>
                            <div class="text-[11px] text-slate-500 mt-0.5">
                                Oleh <strong class="text-slate-700">{{ $tx->user?->name ?? '-' }}</strong> &bull; {{ $tx->created_at?->diffForHumans() }}
                            </div>
                        </div>
                        <div class="text-sm font-black tabular-nums {{ $tx->type === 'in' ? 'text-teal-600' : 'text-indigo-600' }} shrink-0">
                            {{ $tx->type === 'in' ? '+' : '-' }}{{ number_format($tx->quantity) }}
                        </div>
                    </div>
                @empty
                    <x-empty-state accent="indigo" title="Belum ada aktivitas transaksi" description="Semua pergerakan barang masuk dan keluar akan tampil secara real-time di sini." />
                @endforelse
            </div>
        </div>
    </div>

    <!-- Inventory Performance Summary (Preserving All Analytics Headings) -->
    <div class="animate-fade-in-up stagger-6 saas-card p-6 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-extrabold text-slate-900">Ringkasan Performa Inventaris</h2>
                <p class="text-xs text-slate-500">Klasifikasi pergerakan stok 30 hari terakhir &amp; barang paling sering keluar</p>
            </div>
            <a href="{{ route('items.export') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 transition self-start">
                Export CSV Inventaris
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
            <!-- Top 5 Outgoing -->
            <div class="rounded-xl bg-slate-50/80 border border-slate-200/70 p-4">
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-blue-700 mb-3">Top 5 Barang Paling Sering Keluar</h3>
                <div class="space-y-2.5">
                    @forelse ($topOutgoingItems as $top)
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-semibold text-slate-700 truncate pr-2">{{ $top->item?->name ?? '-' }}</span>
                            <span class="font-black text-blue-600 shrink-0">{{ number_format((int) $top->total_out) }}</span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400">Belum ada data barang keluar.</p>
                    @endforelse
                </div>
            </div>

            <!-- Fast Moving -->
            <div class="rounded-xl bg-teal-50/40 border border-teal-200/60 p-4">
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-teal-700 mb-3">Fast Moving (30 Hari)</h3>
                <div class="space-y-2.5">
                    @forelse ($fastMovingItems as $fm)
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-semibold text-slate-700 truncate pr-2">{{ $fm->name }}</span>
                            <span class="font-black text-teal-700 shrink-0">{{ (int) $fm->outgoing_30d }} kel</span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400">Belum ada barang fast moving.</p>
                    @endforelse
                </div>
            </div>

            <!-- Slow Moving -->
            <div class="rounded-xl bg-amber-50/40 border border-amber-200/60 p-4">
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-amber-700 mb-3">Slow Moving (30 Hari)</h3>
                <div class="space-y-2.5">
                    @forelse ($slowMovingItems as $sm)
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-semibold text-slate-700 truncate pr-2">{{ $sm->name }}</span>
                            <span class="font-black text-amber-700 shrink-0">{{ (int) $sm->outgoing_30d }} kel</span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400">Belum ada barang slow moving.</p>
                    @endforelse
                </div>
            </div>

            <!-- Dead Stock -->
            <div class="rounded-xl bg-rose-50/40 border border-rose-200/60 p-4">
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-rose-700 mb-3">Dead Stock (30 Hari)</h3>
                <div class="space-y-2.5">
                    @forelse ($deadStockItems as $ds)
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-semibold text-slate-700 truncate pr-2">{{ $ds->name }}</span>
                            <span class="font-black text-rose-700 shrink-0">{{ $ds->stock }} stok</span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400">Tidak ada dead stock terdeteksi.</p>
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
                            backgroundColor: 'rgba(13, 148, 136, 0.85)',
                            borderRadius: 6,
                        },
                        {
                            label: 'Barang Keluar',
                            data: outData,
                            backgroundColor: 'rgba(37, 99, 235, 0.85)',
                            borderRadius: 6,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom' } },
                    scales: { y: { beginAtZero: true } }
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
                            borderColor: '#0d9488',
                            backgroundColor: 'rgba(13, 148, 136, 0.12)',
                            fill: true,
                            tension: 0.35,
                            borderWidth: 2.5,
                            pointRadius: 4,
                            pointBackgroundColor: '#2563eb'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom' } },
                    scales: { y: { beginAtZero: true } }
                }
            });
        }
    });
</script>
@endpush
@endsection
