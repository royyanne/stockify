@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- Page Header & Action CTA -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <nav class="flex items-center gap-2 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5">
                <a href="{{ route('dashboard') }}" class="hover:text-indigo-600 transition">Beranda</a>
                <span>/</span>
                <span class="text-indigo-600 font-bold">Riwayat Stok</span>
            </nav>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Audit Trail & Riwayat Stok</h1>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                    {{ $transactions->total() }} Catatan Mutasi
                </span>
            </div>
            <p class="text-sm text-slate-500 mt-1">
                @if (auth()->user()->isAdmin())
                    Seluruh log pergerakan stok barang masuk dan keluar yang tercatat di sistem oleh semua user.
                @else
                    Log pergerakan mutasi stok barang masuk dan keluar yang Anda inputkan ke sistem.
                @endif
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <!-- + Catat Transaksi Stok (All) -->
            <a href="{{ route('transactions.create') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-white bg-gradient-to-r from-indigo-600 via-indigo-700 to-blue-600 hover:brightness-110 active:scale-95 shadow-lg shadow-indigo-600/25 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                </svg>
                <span>+ Catat Transaksi Stok</span>
            </a>

            <!-- Admin-Only Export & Print -->
            @if (auth()->user()->isAdmin())
                <a href="{{ route('transactions.export', request()->query()) }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl text-xs font-bold text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 shadow-2xs transition"
                   title="Export Log ke CSV">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Export CSV</span>
                </a>

                <a href="{{ route('transactions.print', request()->query()) }}" target="_blank"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl text-xs font-bold text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 shadow-2xs transition"
                   title="Cetak Log Riwayat Transaksi">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    <span>Cetak Log</span>
                </a>
            @endif
        </div>
    </div>

    <!-- Livewire Reactive Transactions Table -->
    <livewire:transactions-table />

</div>
@endsection
