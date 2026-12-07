@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- Friendly Operational Welcome Banner -->
    <div class="animate-fade-in-up saas-card p-6 sm:p-7">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>Mode Operasional Gudang</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                    Halo, {{ auth()->user()->name }}!
                </h1>
                <p class="text-sm text-slate-500">
                    Siap mencatat barang masuk, barang keluar, dan memantau ketersediaan stok hari ini.
                </p>
            </div>

            <!-- Big, Clear Primary Action Buttons for Staff -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 shrink-0">
                <a href="{{ route('transactions.create', ['type' => 'in']) }}"
                   class="btn-shimmer inline-flex items-center justify-center gap-2.5 px-5 py-3.5 rounded-xl text-sm font-extrabold text-white bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-700 hover:to-emerald-700 shadow-md shadow-teal-600/20 active:scale-[0.98] transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m0 0l-4-4m4 4l4-4" />
                    </svg>
                    <span>Barang Masuk</span>
                </a>

                <a href="{{ route('transactions.create', ['type' => 'out']) }}"
                   class="btn-shimmer inline-flex items-center justify-center gap-2.5 px-5 py-3.5 rounded-xl text-sm font-extrabold text-white bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 shadow-md shadow-blue-600/20 active:scale-[0.98] transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 20V4m0 0l-4 4m4-4l4 4" />
                    </svg>
                    <span>Barang Keluar</span>
                </a>

                <a href="{{ route('items.index') }}"
                   class="inline-flex items-center justify-center gap-2.5 px-5 py-3.5 rounded-xl text-sm font-extrabold text-slate-700 bg-slate-100 hover:bg-slate-200 active:scale-[0.98] transition">
                    <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <span>Lihat Inventaris</span>
                </a>
            </div>
        </div>
    </div>

    <!-- 4 Simple Operational Summary Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="animate-fade-in-up stagger-1 group saas-card p-5 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div class="text-xs font-bold text-slate-500">Total Jenis Barang</div>
                <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-teal-500 to-emerald-600 text-white shadow-sm shadow-teal-500/20 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                </span>
            </div>
            <div class="mt-2 text-2xl sm:text-3xl font-black text-slate-900 tabular-nums">{{ number_format($totalItemsCount, 0, ',', '.') }}</div>
            <div class="mt-1 text-xs font-semibold text-teal-600 tabular-nums">{{ $inStockCount }} barang stok aman</div>
        </div>

        <div class="animate-fade-in-up stagger-2 group saas-card p-5 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div class="text-xs font-bold text-slate-500">Total Stok Fisik</div>
                <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-500 to-green-600 text-white shadow-sm shadow-emerald-500/20 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8" /></svg>
                </span>
            </div>
            <div class="mt-2 text-2xl sm:text-3xl font-black text-slate-900 tabular-nums">{{ number_format($totalStockCount, 0, ',', '.') }}</div>
            <div class="mt-1 text-xs font-semibold text-emerald-600">Unit siap operasional</div>
        </div>

        <div class="animate-fade-in-up stagger-3 group saas-card p-5 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div class="text-xs font-bold text-slate-500">Notifikasi Stok Menipis</div>
                <span class="w-9 h-9 rounded-xl bg-gradient-to-br {{ $criticalStockCount > 0 ? 'from-rose-500 to-orange-500 shadow-rose-500/20' : 'from-teal-500 to-emerald-600 shadow-teal-500/20' }} text-white shadow-sm flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                </span>
            </div>
            <div class="mt-2 text-2xl sm:text-3xl font-black tabular-nums {{ $criticalStockCount > 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                {{ number_format($criticalStockCount, 0, ',', '.') }}
            </div>
            <div class="mt-1 text-xs font-semibold text-slate-500 tabular-nums">{{ $lowStockCount }} menipis &bull; {{ $outOfStockCount }} habis</div>
        </div>

        <div class="animate-fade-in-up stagger-4 group saas-card p-5 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div class="text-xs font-bold text-slate-500">Aktivitas Saya Hari Ini</div>
                <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-blue-500 to-teal-500 text-white shadow-sm shadow-blue-500/20 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" /></svg>
                </span>
            </div>
            <div class="mt-2 flex items-center gap-3 tabular-nums">
                <span class="text-lg font-black text-teal-600">+{{ number_format($staffInTodayCount) }} Masuk</span>
                <span class="text-slate-300">|</span>
                <span class="text-lg font-black text-blue-600">-{{ number_format($staffOutTodayCount) }} Keluar</span>
            </div>
            <div class="mt-1 text-xs font-semibold text-slate-500 tabular-nums">Total riwayat saya: {{ number_format($staffTransactionsCount) }}</div>
        </div>
    </div>

    <!-- Quick Search & Instant Filter (Livewire) -->
    <livewire:dashboard-quick-search />

    <!-- Two Operational Lists: Low Stock Alerts & Staff Recent Jobs -->
    <div class="animate-fade-in-up stagger-5 grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Low Stock Priority -->
        <div class="saas-card overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Daftar Prioritas Restock (Stok Menipis)</h2>
                    <p class="text-xs text-slate-500">Barang dengan stok di bawah batas minimum</p>
                </div>
                <a href="{{ route('restocks.index') }}" class="text-xs font-bold text-teal-600 hover:text-teal-800">Pengadaan &rarr;</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($lowStockItems as $item)
                    <div class="px-6 py-3.5 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="text-sm font-bold text-slate-900 truncate">{{ $item->name }}</div>
                            <div class="text-xs text-slate-500">
                                <span class="font-mono">{{ $item->sku }}</span> &bull; Sisa: <strong class="tabular-nums {{ $item->stock <= 0 ? 'text-rose-600' : 'text-amber-600' }}">{{ $item->stock }}</strong> (Min: <span class="tabular-nums">{{ $item->min_stock ?? 5 }}</span>)
                            </div>
                        </div>
                        <a href="{{ route('transactions.create', ['item_id' => $item->id, 'type' => 'in']) }}"
                           class="px-3.5 py-2 rounded-xl text-xs font-bold text-white bg-teal-600 hover:bg-teal-700 active:scale-[0.98] shrink-0 transition">
                            + Masuk
                        </a>
                    </div>
                @empty
                    <x-empty-state accent="teal" title="Semua stok barang dalam kondisi aman" description="Tidak ada barang yang berada di bawah batas minimum saat ini." />
                @endforelse
            </div>
        </div>

        <!-- Staff Personal Activity History -->
        <div class="saas-card overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Riwayat Pekerjaan Terbaru</h2>
                    <p class="text-xs text-slate-500">Aktivitas transaksi pribadi yang Anda catat</p>
                </div>
                <a href="{{ route('transactions.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-800">Semua Riwayat &rarr;</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($recentTransactions as $tx)
                    <div class="px-6 py-3.5 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="inline-flex px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase {{ $tx->type === 'in' ? 'bg-teal-50 text-teal-700' : 'bg-blue-50 text-blue-700' }}">
                                    {{ $tx->type === 'in' ? 'Barang Masuk' : 'Barang Keluar' }}
                                </span>
                                <span class="text-sm font-bold text-slate-900 truncate">{{ $tx->item?->name ?? 'Barang' }}</span>
                            </div>
                            <div class="text-xs text-slate-500 mt-0.5">{{ $tx->created_at?->diffForHumans() }}</div>
                        </div>
                        <div class="text-sm font-black tabular-nums {{ $tx->type === 'in' ? 'text-teal-600' : 'text-blue-600' }} shrink-0">
                            {{ $tx->type === 'in' ? '+' : '-' }}{{ number_format($tx->quantity) }}
                        </div>
                    </div>
                @empty
                    <x-empty-state accent="teal" title="Belum ada aktivitas transaksi" description="Transaksi barang masuk dan keluar yang Anda catat akan muncul di sini." />
                @endforelse
            </div>
        </div>
    </div>

    @if ($expiringBatches->isNotEmpty())
        <div class="bg-amber-50/70 rounded-2xl border border-amber-200 p-5">
            <h2 class="text-sm font-extrabold text-amber-900 mb-3">Peringatan Batch Mendekati / Melewati Kedaluwarsa (&le; 30 Hari)</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                @foreach ($expiringBatches as $batch)
                    <div class="bg-white rounded-xl p-3.5 border border-amber-200/80">
                        <div class="text-xs font-bold text-slate-900 truncate">{{ $batch->item?->name ?? '-' }}</div>
                        <div class="text-[11px] text-slate-500 mt-0.5">Batch: {{ $batch->batch_number }} &bull; Qty: {{ $batch->quantity }}</div>
                        <div class="text-[11px] font-bold text-rose-600 mt-1">Exp: {{ $batch->expired_at?->format('d M Y') }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>
@endsection
