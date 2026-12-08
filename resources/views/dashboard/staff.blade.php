@extends('layouts.app')

@section('content')
<div class="relative z-10 space-y-6">

    <!-- Industrial Operational Welcome Banner -->
    <div class="animate-fade-in-up relative overflow-hidden rounded-xl bg-zinc-900/90 p-6 sm:p-8 border border-zinc-800 shadow-lg shadow-black/20">
        <div class="absolute -right-12 -top-12 w-64 h-64 bg-orange-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 relative z-10">
            <div class="space-y-3 max-w-2xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold uppercase tracking-wider bg-orange-500/15 text-orange-400 border border-orange-500/30">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>STAFF OPERASIONAL &bull; MODE GUDANG</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight">
                    Halo, {{ auth()->user()->name }}!
                </h1>
                <p class="text-sm text-zinc-400 leading-relaxed">
                    Kelola penerimaan barang masuk, pengiriman keluar, dan cek stok rak fisik dengan cepat dan akurat hari ini.
                </p>

                <!-- Clear Primary & Secondary Action Buttons -->
                <div class="pt-1 flex flex-wrap items-center gap-3">
                    <a href="{{ route('transactions.create', ['type' => 'in']) }}"
                       class="btn-shimmer inline-flex items-center justify-center gap-2 px-5 py-3 rounded-lg text-sm font-semibold text-zinc-950 bg-orange-500 hover:bg-orange-600 focus:ring-2 focus:ring-orange-500 transition-all duration-150 active:scale-[0.97]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m0 0l-4-4m4 4l4-4" />
                        </svg>
                        <span>Barang Masuk</span>
                    </a>

                    <a href="{{ route('transactions.create', ['type' => 'out']) }}"
                       class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-lg text-sm font-semibold text-zinc-200 bg-zinc-800 hover:bg-zinc-700 border border-zinc-700 transition-all duration-150 active:scale-[0.97]">
                        <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 20V4m0 0l-4 4m4-4l4 4" />
                        </svg>
                        <span>Barang Keluar</span>
                    </a>

                    <a href="{{ route('items.index') }}"
                       class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-lg text-sm font-semibold text-zinc-200 bg-zinc-800 hover:bg-zinc-700 border border-zinc-700 transition-all duration-150 active:scale-[0.97]">
                        <svg class="w-5 h-5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <span>Lihat Inventaris</span>
                    </a>
                </div>
            </div>

            <!-- Dark Isometric Warehouse Illustration -->
            <div class="hidden xl:flex items-center justify-center shrink-0 pr-2" aria-hidden="true">
                <svg class="w-56 h-40 drop-shadow-sm" viewBox="0 0 240 170" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <ellipse cx="120" cy="146" rx="88" ry="12" fill="#F97316" fill-opacity="0.14" />
                    <path d="M72 48L114 26L156 48V96L114 118L72 96V48Z" fill="#18181B" stroke="#F97316" stroke-width="2" stroke-linejoin="round" />
                    <path d="M72 48L114 70L156 48" stroke="#F97316" stroke-width="2" stroke-linejoin="round" />
                    <path d="M114 70V118" stroke="#F97316" stroke-width="2" />
                    <path d="M93 37L135 59" stroke="#FBBF24" stroke-width="4" stroke-linecap="round" opacity="0.55" />
                    <path d="M132 82L168 64L204 82V122L168 140L132 122V82Z" fill="#27272A" stroke="#FBBF24" stroke-width="2" stroke-linejoin="round" />
                    <path d="M132 82L168 100L204 82" stroke="#FBBF24" stroke-width="2" stroke-linejoin="round" />
                    <path d="M168 100V140" stroke="#FBBF24" stroke-width="2" />
                    <rect x="142" y="103" width="18" height="12" rx="2" fill="#09090B" stroke="#F97316" stroke-width="1.2" />
                    <path d="M145 106V112M148 106V112M152 106V112M155 106V112" stroke="#FBBF24" stroke-width="1.4" stroke-linecap="round" />
                    <rect x="34" y="88" width="44" height="24" rx="7" transform="rotate(-14 34 88)" fill="#09090B" stroke="#3F3F46" stroke-width="1.5" />
                    <rect x="44" y="104" width="14" height="32" rx="5" transform="rotate(-8 44 104)" fill="#27272A" />
                    <path d="M80 86L106 80" stroke="#F97316" stroke-width="2.5" stroke-dasharray="4 3" stroke-linecap="round" />
                    <circle cx="80" cy="86" r="4" fill="#F97316" />
                </svg>
            </div>
        </div>
    </div>

    <!-- Daily Operational Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="animate-fade-in-up stagger-1 group bg-zinc-900 border border-zinc-800 p-5 rounded-xl shadow-lg shadow-black/20 transition-all duration-200 ease-out hover:-translate-y-0.5 hover:border-orange-500/40 hover:shadow-lg hover:shadow-orange-500/5">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-zinc-400">Barang Masuk Hari Ini</div>
                    <div wire:ignore x-data="{ val: 0, target: {{ (int) $staffInTodayCount }}, init() { const d = 700, t0 = performance.now(); const tick = (now) => { const p = Math.min((now - t0) / d, 1); this.val = Math.round(this.target * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(tick); }; requestAnimationFrame(tick); } }" x-text="'+' + val.toLocaleString('id-ID')" class="mt-2 text-2xl sm:text-3xl font-bold text-emerald-400 tabular-nums">+{{ number_format($staffInTodayCount, 0, ',', '.') }}</div>
                </div>
                <span class="w-11 h-11 rounded-xl bg-zinc-800 border border-zinc-700 text-orange-400 flex items-center justify-center group-hover:scale-105 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m0 0l-4-4m4 4l4-4" /></svg>
                </span>
            </div>
            <div class="mt-3 pt-3 border-t border-zinc-800 flex items-center justify-between">
                <span class="text-xs font-medium text-zinc-400">Total jenis: <strong class="text-white tabular-nums">{{ number_format($totalItemsCount) }}</strong></span>
                <svg class="w-16 h-5 text-orange-400" viewBox="0 0 64 20" fill="none"><path d="M2 16L14 11L26 14L38 6L50 9L62 2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
            </div>
        </div>

        <div class="animate-fade-in-up stagger-2 group bg-zinc-900 border border-zinc-800 p-5 rounded-xl shadow-lg shadow-black/20 transition-all duration-200 ease-out hover:-translate-y-0.5 hover:border-orange-500/40 hover:shadow-lg hover:shadow-orange-500/5">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-zinc-400">Barang Keluar Hari Ini</div>
                    <div wire:ignore x-data="{ val: 0, target: {{ (int) $staffOutTodayCount }}, init() { const d = 700, t0 = performance.now(); const tick = (now) => { const p = Math.min((now - t0) / d, 1); this.val = Math.round(this.target * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(tick); }; requestAnimationFrame(tick); } }" x-text="'-' + val.toLocaleString('id-ID')" class="mt-2 text-2xl sm:text-3xl font-bold text-rose-400 tabular-nums">-{{ number_format($staffOutTodayCount, 0, ',', '.') }}</div>
                </div>
                <span class="w-11 h-11 rounded-xl bg-zinc-800 border border-zinc-700 text-amber-400 flex items-center justify-center group-hover:scale-105 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 20V4m0 0l-4 4m4-4l4 4" /></svg>
                </span>
            </div>
            <div class="mt-3 pt-3 border-t border-zinc-800 flex items-center justify-between">
                <span class="text-xs font-medium text-zinc-400">Riwayat saya: <strong class="text-white tabular-nums">{{ number_format($staffTransactionsCount) }}</strong></span>
                <svg class="w-16 h-5 text-amber-400" viewBox="0 0 64 20" fill="none"><rect x="4" y="10" width="6" height="8" rx="1.5" fill="currentColor" opacity="0.35" /><rect x="16" y="6" width="6" height="12" rx="1.5" fill="currentColor" opacity="0.55" /><rect x="28" y="8" width="6" height="10" rx="1.5" fill="currentColor" opacity="0.45" /><rect x="40" y="3" width="6" height="15" rx="1.5" fill="currentColor" opacity="0.8" /><rect x="52" y="5" width="6" height="13" rx="1.5" fill="currentColor" /></svg>
            </div>
        </div>

        <div class="animate-fade-in-up stagger-3 group bg-zinc-900 border border-zinc-800 p-5 rounded-xl shadow-lg shadow-black/20 transition-all duration-200 ease-out hover:-translate-y-0.5 hover:border-orange-500/40 hover:shadow-lg hover:shadow-orange-500/5">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-zinc-400">Total Stok Fisik</div>
                    <div wire:ignore x-data="{ val: 0, target: {{ (int) $totalStockCount }}, init() { const d = 700, t0 = performance.now(); const tick = (now) => { const p = Math.min((now - t0) / d, 1); this.val = Math.round(this.target * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(tick); }; requestAnimationFrame(tick); } }" x-text="val.toLocaleString('id-ID')" class="mt-2 text-2xl sm:text-3xl font-bold text-white tabular-nums">{{ number_format($totalStockCount, 0, ',', '.') }}</div>
                </div>
                <span class="w-11 h-11 rounded-xl bg-zinc-800 border border-zinc-700 text-orange-400 flex items-center justify-center group-hover:scale-105 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                </span>
            </div>
            <div class="mt-3 pt-3 border-t border-zinc-800 flex items-center justify-between text-xs">
                <span class="font-semibold text-emerald-400 tabular-nums">{{ $inStockCount }} SKU stok aman</span>
                <span class="font-medium text-zinc-400">Total Jenis Barang: {{ number_format($totalItemsCount) }}</span>
            </div>
        </div>

        <div class="animate-fade-in-up stagger-4 group border-amber-500/50 bg-gradient-to-br from-zinc-900 via-zinc-900 to-amber-950/30 border p-5 rounded-xl shadow-lg shadow-black/20 transition-all duration-200 ease-out hover:-translate-y-0.5 hover:border-amber-500/60 hover:shadow-lg hover:shadow-amber-500/10">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-amber-300">Status Opname Pending</div>
                    <div wire:ignore x-data="{ val: 0, target: {{ (int) $staffPendingOpnamesCount }}, init() { const d = 700, t0 = performance.now(); const tick = (now) => { const p = Math.min((now - t0) / d, 1); this.val = Math.round(this.target * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(tick); }; requestAnimationFrame(tick); } }" x-text="val.toLocaleString('id-ID')" class="mt-2 text-2xl sm:text-3xl font-bold tabular-nums text-amber-400">
                        {{ number_format($staffPendingOpnamesCount, 0, ',', '.') }}
                    </div>
                </div>
                <span class="w-11 h-11 rounded-xl bg-amber-500/15 border border-amber-500/30 text-amber-400 flex items-center justify-center group-hover:scale-105 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2m-6 9l2 2 4-4" /></svg>
                </span>
            </div>
            <div class="mt-3 pt-3 border-t border-zinc-800 flex items-center justify-between text-xs">
                <span class="font-semibold {{ $criticalStockCount > 0 ? 'text-amber-400' : 'text-emerald-400' }} tabular-nums">
                    {{ $criticalStockCount }} stok menipis/habis
                </span>
                <a href="{{ route('opnames.index') }}" class="font-semibold text-orange-400 hover:text-orange-300">Opname &rarr;</a>
            </div>
        </div>
    </div>

    <!-- Quick Search & Instant Filter (Livewire) -->
    <livewire:dashboard-quick-search />

    <!-- Two Operational Lists: Low Stock Alerts & Staff Recent Jobs -->
    <div class="animate-fade-in-up stagger-5 grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-zinc-900/90 border border-zinc-800 rounded-xl shadow-lg shadow-black/20 overflow-hidden">
            <div class="px-6 py-4 border-b border-zinc-800 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold tracking-tight text-white">Daftar Prioritas Restock (Stok Menipis)</h2>
                    <p class="text-xs text-zinc-400">Barang dengan stok di bawah batas minimum</p>
                </div>
                <a href="{{ route('restocks.index') }}" class="text-xs font-semibold text-orange-400 hover:text-orange-300">Pengadaan &rarr;</a>
            </div>
            <div class="divide-y divide-zinc-800/80">
                @forelse ($lowStockItems as $item)
                    <div class="px-6 py-3.5 flex items-center justify-between gap-3 hover:bg-zinc-800/40 transition">
                        <div class="flex items-center gap-3 min-w-0">
                            @if ($item->image_url)
                                <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-10 h-10 rounded-lg object-cover bg-zinc-800 border border-zinc-700 shrink-0">
                            @else
                                <div class="w-10 h-10 rounded-lg bg-zinc-800 border border-zinc-700 flex items-center justify-center text-orange-400 shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                                </div>
                            @endif
                            <div class="min-w-0">
                                <div class="text-sm font-medium text-white truncate">{{ $item->name }}</div>
                                <div class="text-xs text-zinc-400">
                                    <span class="font-mono text-zinc-400">#{{ $item->sku }}</span> &bull; Sisa: <strong class="tabular-nums {{ $item->stock <= 0 ? 'text-red-400' : 'text-amber-400' }}">{{ $item->stock }}</strong> (Min: <span class="tabular-nums">{{ $item->min_stock ?? 5 }}</span>)
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('transactions.create', ['item_id' => $item->id, 'type' => 'in']) }}"
                           class="px-3.5 py-2 rounded-lg text-xs font-semibold text-zinc-950 bg-orange-500 hover:bg-orange-600 active:scale-[0.98] shrink-0 transition">
                            + Masuk
                        </a>
                    </div>
                @empty
                    <x-empty-state accent="orange" variant="warehouse" title="Semua stok barang dalam kondisi aman" description="Tidak ada barang yang berada di bawah batas minimum saat ini." />
                @endforelse
            </div>
        </div>

        <div class="bg-zinc-900/90 border border-zinc-800 rounded-xl shadow-lg shadow-black/20 overflow-hidden">
            <div class="px-6 py-4 border-b border-zinc-800 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold tracking-tight text-white">Riwayat Pekerjaan Terbaru</h2>
                    <p class="text-xs text-zinc-400">Aktivitas transaksi pribadi yang Anda catat</p>
                </div>
                <a href="{{ route('transactions.index') }}" class="text-xs font-semibold text-orange-400 hover:text-orange-300">Semua Riwayat &rarr;</a>
            </div>
            <div class="divide-y divide-zinc-800/80">
                @forelse ($recentTransactions as $tx)
                    <div class="px-6 py-3.5 flex items-center justify-between gap-3 hover:bg-zinc-800/40 transition">
                        <div class="flex items-center gap-3 min-w-0">
                            @if ($tx->item?->image_url)
                                <img src="{{ $tx->item->image_url }}" alt="{{ $tx->item->name }}" class="w-10 h-10 rounded-lg object-cover bg-zinc-800 border border-zinc-700 shrink-0">
                            @else
                                <div class="w-10 h-10 rounded-lg bg-zinc-800 border border-zinc-700 flex items-center justify-center text-orange-400 shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                                </div>
                            @endif
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $tx->type === 'in' ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/30' : 'bg-rose-500/15 text-rose-400 border border-rose-500/30' }}">
                                        {{ $tx->type === 'in' ? 'Barang Masuk' : 'Barang Keluar' }}
                                    </span>
                                    <span class="text-sm font-medium text-white truncate">{{ $tx->item?->name ?? 'Barang Dihapus' }}</span>
                                </div>
                                <div class="text-xs text-zinc-400 mt-0.5">{{ $tx->created_at?->diffForHumans() }}</div>
                            </div>
                        </div>
                        <div class="text-sm font-bold tabular-nums {{ $tx->type === 'in' ? 'text-emerald-400' : 'text-rose-400' }} shrink-0">
                            {{ $tx->type === 'in' ? '+' : '-' }}{{ number_format($tx->quantity) }}
                        </div>
                    </div>
                @empty
                    <x-empty-state accent="orange" variant="clipboard" title="Belum ada aktivitas transaksi" description="Transaksi barang masuk dan keluar yang Anda catat akan muncul di sini." />
                @endforelse
            </div>
        </div>
    </div>

    @if ($expiringBatches->isNotEmpty())
        <div class="animate-fade-in-up stagger-6 bg-amber-500/10 rounded-xl border border-amber-500/30 p-5 shadow-lg shadow-black/20">
            <h2 class="text-sm font-bold text-amber-300 mb-3">Peringatan Batch Mendekati / Melewati Kedaluwarsa (&le; 30 Hari)</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                @foreach ($expiringBatches as $batch)
                    <div class="bg-zinc-900 rounded-lg p-3.5 border border-zinc-800">
                        <div class="text-xs font-semibold text-white truncate">{{ $batch->item?->name ?? '-' }}</div>
                        <div class="text-[11px] text-zinc-400 mt-0.5 font-mono">Batch: {{ $batch->batch_number }} &bull; Qty: <span class="tabular-nums">{{ $batch->quantity }}</span></div>
                        <div class="text-[11px] font-semibold text-rose-400 mt-1">Exp: {{ $batch->expired_at?->format('d M Y') }}</div>
                        @if ($batch->isExpired())
                            <form action="{{ route('batches.write-off', $batch) }}" method="POST" class="mt-2">
                                @csrf
                                <button type="submit" class="w-full px-2.5 py-1.5 rounded-lg text-[11px] font-semibold bg-rose-500/15 hover:bg-rose-500/25 text-rose-400 border border-rose-500/30 transition">
                                    Write-Off Expired
                                </button>
                            </form>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>
@endsection
