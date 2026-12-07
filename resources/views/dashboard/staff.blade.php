@extends('layouts.app')

@section('content')
<div class="relative z-10 space-y-6">

    <!-- Welcome Operational Banner with Custom Isometric Logistics & Scanner SVG -->
    <div class="animate-fade-in-up relative overflow-hidden rounded-2xl bg-gradient-to-br from-white via-white to-emerald-50/70 p-6 sm:p-8 border border-slate-200/80 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
        <div class="absolute -right-12 -top-12 w-64 h-64 bg-emerald-400/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 relative z-10">
            <div class="space-y-3 max-w-2xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-extrabold uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>STAFF OPERASIONAL &bull; MODE GUDANG</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                    Halo, {{ auth()->user()->name }}!
                </h1>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Kelola penerimaan barang masuk, pengiriman keluar, dan cek stok rak fisik dengan cepat dan akurat hari ini.
                </p>

                <!-- Big, Clear Primary Action Buttons for Staff -->
                <div class="pt-1 flex flex-wrap items-center gap-3">
                    <a href="{{ route('transactions.create', ['type' => 'in']) }}"
                       class="btn-shimmer inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl text-sm font-extrabold text-white bg-gradient-to-r from-teal-600 to-emerald-600 hover:from-teal-700 hover:to-emerald-700 shadow-md shadow-emerald-600/20 active:scale-[0.98] transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m0 0l-4-4m4 4l4-4" />
                        </svg>
                        <span>Barang Masuk</span>
                    </a>

                    <a href="{{ route('transactions.create', ['type' => 'out']) }}"
                       class="btn-shimmer inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl text-sm font-extrabold text-white bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 shadow-md shadow-blue-600/20 active:scale-[0.98] transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 20V4m0 0l-4 4m4-4l4 4" />
                        </svg>
                        <span>Barang Keluar</span>
                    </a>

                    <a href="{{ route('items.index') }}"
                       class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl text-sm font-extrabold text-slate-700 bg-slate-100/90 hover:bg-slate-200/80 active:scale-[0.98] transition">
                        <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <span>Lihat Inventaris</span>
                    </a>
                </div>
            </div>

            <!-- Isometric Logistics Boxes & Scanner SVG Illustration -->
            <div class="hidden xl:flex items-center justify-center shrink-0 pr-2" aria-hidden="true">
                <svg class="w-56 h-40 drop-shadow-sm" viewBox="0 0 240 170" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <ellipse cx="120" cy="146" rx="88" ry="12" fill="#D1FAE5" fill-opacity="0.7" />
                    <!-- Back Isometric Box -->
                    <path d="M72 48L114 26L156 48V96L114 118L72 96V48Z" fill="#ECFDF5" stroke="#0D9488" stroke-width="2" stroke-linejoin="round" />
                    <path d="M72 48L114 70L156 48" stroke="#0D9488" stroke-width="2" stroke-linejoin="round" />
                    <path d="M114 70V118" stroke="#0D9488" stroke-width="2" />
                    <path d="M93 37L135 59" stroke="#10B981" stroke-width="4" stroke-linecap="round" opacity="0.4" />
                    <!-- Front Right Isometric Box -->
                    <path d="M132 82L168 64L204 82V122L168 140L132 122V82Z" fill="#FFFFFF" stroke="#0F766E" stroke-width="2" stroke-linejoin="round" />
                    <path d="M132 82L168 100L204 82" stroke="#0F766E" stroke-width="2" stroke-linejoin="round" />
                    <path d="M168 100V140" stroke="#0F766E" stroke-width="2" />
                    <!-- Barcode Label on Front Box -->
                    <rect x="142" y="103" width="18" height="12" rx="2" fill="#CCFBF1" stroke="#0D9488" stroke-width="1.2" />
                    <path d="M145 106V112M148 106V112M152 106V112M155 106V112" stroke="#0F766E" stroke-width="1.4" stroke-linecap="round" />
                    <!-- Handheld Scanner Silhouette -->
                    <rect x="34" y="88" width="44" height="24" rx="7" transform="rotate(-14 34 88)" fill="#0B1120" />
                    <rect x="44" y="104" width="14" height="32" rx="5" transform="rotate(-8 44 104)" fill="#1E293B" />
                    <path d="M80 86L106 80" stroke="#10B981" stroke-width="2.5" stroke-dasharray="4 3" stroke-linecap="round" />
                    <circle cx="80" cy="86" r="4" fill="#10B981" />
                </svg>
            </div>
        </div>
    </div>

    <!-- Daily Operational Summary Cards with 3D Gradient Icons & Mini Decorative Charts -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="animate-fade-in-up stagger-1 group saas-card p-5 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Barang Masuk Hari Ini</div>
                    <div class="mt-2 text-2xl sm:text-3xl font-black text-teal-600 tabular-nums">+{{ number_format($staffInTodayCount, 0, ',', '.') }}</div>
                </div>
                <span class="w-11 h-11 rounded-2xl bg-gradient-to-br from-teal-500 to-emerald-600 text-white shadow-md shadow-teal-500/25 flex items-center justify-center group-hover:scale-105 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m0 0l-4-4m4 4l4-4" /></svg>
                </span>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500">Total jenis: <strong class="text-slate-700 tabular-nums">{{ number_format($totalItemsCount) }}</strong></span>
                <svg class="w-16 h-5 text-emerald-500" viewBox="0 0 64 20" fill="none"><path d="M2 16L14 11L26 14L38 6L50 9L62 2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
            </div>
        </div>

        <div class="animate-fade-in-up stagger-2 group saas-card p-5 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Barang Keluar Hari Ini</div>
                    <div class="mt-2 text-2xl sm:text-3xl font-black text-blue-600 tabular-nums">-{{ number_format($staffOutTodayCount, 0, ',', '.') }}</div>
                </div>
                <span class="w-11 h-11 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 text-white shadow-md shadow-blue-500/25 flex items-center justify-center group-hover:scale-105 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 20V4m0 0l-4 4m4-4l4 4" /></svg>
                </span>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500">Riwayat saya: <strong class="text-slate-700 tabular-nums">{{ number_format($staffTransactionsCount) }}</strong></span>
                <svg class="w-16 h-5 text-blue-500" viewBox="0 0 64 20" fill="none"><rect x="4" y="10" width="6" height="8" rx="1.5" fill="currentColor" opacity="0.35" /><rect x="16" y="6" width="6" height="12" rx="1.5" fill="currentColor" opacity="0.55" /><rect x="28" y="8" width="6" height="10" rx="1.5" fill="currentColor" opacity="0.45" /><rect x="40" y="3" width="6" height="15" rx="1.5" fill="currentColor" opacity="0.8" /><rect x="52" y="5" width="6" height="13" rx="1.5" fill="currentColor" /></svg>
            </div>
        </div>

        <div class="animate-fade-in-up stagger-3 group saas-card p-5 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Stok Fisik</div>
                    <div class="mt-2 text-2xl sm:text-3xl font-black text-slate-900 tabular-nums">{{ number_format($totalStockCount, 0, ',', '.') }}</div>
                </div>
                <span class="w-11 h-11 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white shadow-md shadow-emerald-500/25 flex items-center justify-center group-hover:scale-105 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                </span>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="font-semibold text-emerald-600 tabular-nums">{{ $inStockCount }} SKU stok aman</span>
                <span class="font-semibold text-slate-400">Total Jenis Barang: {{ number_format($totalItemsCount) }}</span>
            </div>
        </div>

        <div class="animate-fade-in-up stagger-4 group saas-card p-5 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-xs font-bold uppercase tracking-wider text-slate-500">Status Opname Pending</div>
                    <div class="mt-2 text-2xl sm:text-3xl font-black tabular-nums {{ $staffPendingOpnamesCount > 0 ? 'text-amber-600' : 'text-slate-900' }}">
                        {{ number_format($staffPendingOpnamesCount, 0, ',', '.') }}
                    </div>
                </div>
                <span class="w-11 h-11 rounded-2xl bg-gradient-to-br {{ $criticalStockCount > 0 ? 'from-amber-500 to-rose-500 shadow-amber-500/25' : 'from-slate-600 to-slate-800 shadow-slate-500/20' }} text-white shadow-md flex items-center justify-center group-hover:scale-105 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2m-6 9l2 2 4-4" /></svg>
                </span>
            </div>
            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="font-semibold {{ $criticalStockCount > 0 ? 'text-rose-600' : 'text-emerald-600' }} tabular-nums">
                    {{ $criticalStockCount }} stok menipis/habis
                </span>
                <a href="{{ route('opnames.index') }}" class="font-bold text-teal-600 hover:underline">Opname &rarr;</a>
            </div>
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
                    <div class="px-6 py-3.5 flex items-center justify-between gap-3 hover:bg-emerald-50/40 transition">
                        <div class="flex items-center gap-3 min-w-0">
                            @if ($item->image_url)
                                <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-10 h-10 rounded-xl object-cover border border-slate-200 shadow-xs shrink-0">
                            @else
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-50 to-slate-100 border border-emerald-200/70 flex items-center justify-center text-teal-600 shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                                </div>
                            @endif
                            <div class="min-w-0">
                                <div class="text-sm font-bold text-slate-900 truncate">{{ $item->name }}</div>
                                <div class="text-xs text-slate-500">
                                    <span class="font-mono text-teal-700">#{{ $item->sku }}</span> &bull; Sisa: <strong class="tabular-nums {{ $item->stock <= 0 ? 'text-rose-600' : 'text-amber-600' }}">{{ $item->stock }}</strong> (Min: <span class="tabular-nums">{{ $item->min_stock ?? 5 }}</span>)
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('transactions.create', ['item_id' => $item->id, 'type' => 'in']) }}"
                           class="px-3.5 py-2 rounded-xl text-xs font-bold text-white bg-teal-600 hover:bg-teal-700 active:scale-[0.98] shrink-0 transition">
                            + Masuk
                        </a>
                    </div>
                @empty
                    <x-empty-state accent="teal" variant="warehouse" title="Semua stok barang dalam kondisi aman" description="Tidak ada barang yang berada di bawah batas minimum saat ini." />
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
                <a href="{{ route('transactions.index') }}" class="text-xs font-bold text-teal-600 hover:text-teal-800">Semua Riwayat &rarr;</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($recentTransactions as $tx)
                    <div class="px-6 py-3.5 flex items-center justify-between gap-3 hover:bg-emerald-50/40 transition">
                        <div class="flex items-center gap-3 min-w-0">
                            @if ($tx->item?->image_url)
                                <img src="{{ $tx->item->image_url }}" alt="{{ $tx->item->name }}" class="w-10 h-10 rounded-xl object-cover border border-slate-200 shadow-xs shrink-0">
                            @else
                                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-50 to-slate-100 border border-emerald-200/70 flex items-center justify-center text-teal-600 shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                                </div>
                            @endif
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase {{ $tx->type === 'in' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-blue-50 text-blue-700 border border-blue-200' }}">
                                        {{ $tx->type === 'in' ? 'Barang Masuk' : 'Barang Keluar' }}
                                    </span>
                                    <span class="text-sm font-bold text-slate-900 truncate">{{ $tx->item?->name ?? 'Barang' }}</span>
                                </div>
                                <div class="text-xs text-slate-500 mt-0.5">{{ $tx->created_at?->diffForHumans() }}</div>
                            </div>
                        </div>
                        <div class="text-sm font-black tabular-nums {{ $tx->type === 'in' ? 'text-teal-600' : 'text-blue-600' }} shrink-0">
                            {{ $tx->type === 'in' ? '+' : '-' }}{{ number_format($tx->quantity) }}
                        </div>
                    </div>
                @empty
                    <x-empty-state accent="teal" variant="clipboard" title="Belum ada aktivitas transaksi" description="Transaksi barang masuk dan keluar yang Anda catat akan muncul di sini." />
                @endforelse
            </div>
        </div>
    </div>

    @if ($expiringBatches->isNotEmpty())
        <div class="animate-fade-in-up stagger-6 bg-amber-50/80 rounded-2xl border border-amber-200 p-5 shadow-xs">
            <h2 class="text-sm font-extrabold text-amber-900 mb-3">Peringatan Batch Mendekati / Melewati Kedaluwarsa (&le; 30 Hari)</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                @foreach ($expiringBatches as $batch)
                    <div class="bg-white rounded-xl p-3.5 border border-amber-200/80">
                        <div class="text-xs font-bold text-slate-900 truncate">{{ $batch->item?->name ?? '-' }}</div>
                        <div class="text-[11px] text-slate-500 mt-0.5 font-mono">Batch: {{ $batch->batch_number }} &bull; Qty: <span class="tabular-nums">{{ $batch->quantity }}</span></div>
                        <div class="text-[11px] font-bold text-rose-600 mt-1">Exp: {{ $batch->expired_at?->format('d M Y') }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>
@endsection
