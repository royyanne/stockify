@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Breadcrumb & Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <nav class="flex items-center gap-2 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">
                <a href="{{ route('dashboard') }}" class="hover:text-indigo-600 transition">Beranda</a>
                <span>/</span>
                <a href="{{ route('items.index') }}" class="hover:text-indigo-600 transition">Inventaris Barang</a>
                <span>/</span>
                <span class="text-indigo-600 font-bold">Detail Barang</span>
            </nav>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">{{ $item->name }}</h1>
            </div>
        </div>

        @if (auth()->user()->isAdmin())
            <div class="flex items-center gap-2.5">
                <a href="{{ route('items.edit', $item) }}" 
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold text-amber-300 bg-amber-500/15 hover:bg-amber-500/25 border border-amber-500/30 transition">
                    <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    <span>Edit Data</span>
                </a>

                <form action="{{ route('items.destroy', $item) }}" 
                      method="POST" 
                      class="confirm-delete-form inline"
                      data-item-name="{{ $item->name }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold text-rose-300 bg-rose-500/15 hover:bg-rose-500/25 border border-rose-500/30 transition cursor-pointer">
                        <svg class="w-4 h-4 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        <span>Hapus</span>
                    </button>
                </form>
            </div>
        @endif
    </div>

    <!-- Main Item Card -->
    <div class="bg-zinc-900/90 rounded-2xl border border-zinc-800 shadow-lg shadow-black/20 overflow-hidden">
        
        <!-- Top Status Bar -->
        <div class="p-6 sm:p-8 bg-zinc-950/70 border-b border-zinc-800 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                @if ($item->image_url)
                    <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-16 h-16 rounded-2xl object-cover border border-zinc-700 shadow-xs">
                @else
                    <div class="w-16 h-16 rounded-2xl bg-zinc-900 border border-zinc-800 flex items-center justify-center text-orange-400 shadow-xs">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                @endif
                <div class="flex flex-wrap items-center gap-2">
                <span class="px-3.5 py-1.5 rounded-full text-xs font-bold bg-zinc-900 text-orange-400 border border-orange-500/30">
                    Kategori: {{ $item->category->name }}
                </span>

                @if ($item->stock <= 0)
                    <span class="px-3.5 py-1.5 rounded-full text-xs font-black bg-rose-500/15 text-rose-300 border border-rose-500/30 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                        Status: Stok Habis
                    </span>
                @elseif ($item->isLowStock())
                    <span class="px-3.5 py-1.5 rounded-full text-xs font-black bg-amber-500/15 text-amber-300 border border-amber-500/30 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                        Status: Stok Kritis (&le; {{ $item->min_stock ?? 5 }} Unit)
                    </span>
                @else
                    <span class="px-3.5 py-1.5 rounded-full text-xs font-black bg-emerald-500/15 text-emerald-300 border border-emerald-500/30 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        Status: Stok Aman
                    </span>
                @endif
                </div>
            </div>

            <div class="text-xs font-mono font-bold text-zinc-400">
                SKU <span class="text-orange-400">#{{ $item->sku }}</span>
            </div>
        </div>

        <!-- Key Metric Boxes (Valuation hidden for Staff) -->
        <div class="p-6 sm:p-8 grid grid-cols-1 {{ auth()->user()->isAdmin() ? 'sm:grid-cols-3' : 'sm:grid-cols-2' }} gap-6 border-b border-zinc-800">
            
            <div class="p-5 rounded-2xl bg-zinc-950/70 border border-zinc-800">
                <span class="text-xs font-extrabold uppercase tracking-wider text-zinc-400 block mb-1">Stok Fisik Tersedia</span>
                <div class="text-3xl font-black text-white tabular-nums">{{ number_format($item->stock, 0, ',', '.') }} <span class="text-xs font-semibold text-zinc-400">{{ $item->unitLabel() }}</span></div>
                <div class="mt-1 text-xs text-zinc-400 tabular-nums">Batas Min: {{ $item->min_stock ?? 5 }} {{ $item->unitLabel() }}</div>
            </div>

            @if (auth()->user()->isAdmin())
                <div class="p-5 rounded-2xl bg-zinc-950/70 border border-zinc-800">
                    <span class="text-xs font-extrabold uppercase tracking-wider text-zinc-400 block mb-1">Harga Satuan</span>
                    <div class="text-3xl font-black text-orange-400 tabular-nums">{{ $item->formatted_price }}</div>
                </div>

                <div class="p-5 rounded-2xl bg-orange-500/10 border border-orange-500/30">
                    <span class="text-xs font-extrabold uppercase tracking-wider text-orange-400 block mb-1">Total Nilai Valuasi Aset</span>
                    <div class="text-3xl font-black text-white tabular-nums">{{ $item->formatted_total_value }}</div>
                </div>
            @endif

        </div>

        <!-- Details & Notes -->
        <div class="p-6 sm:p-8 space-y-6">
            <div>
                <h3 class="text-xs font-extrabold text-slate-400 uppercase tracking-wider mb-2.5">Deskripsi & Catatan Barang</h3>
                @if ($item->description)
                    <div class="text-sm text-slate-700 leading-relaxed bg-slate-50 p-5 rounded-2xl border border-slate-100">
                        {{ $item->description }}
                    </div>
                @else
                    <p class="text-sm text-slate-400 italic bg-slate-50 p-5 rounded-2xl border border-slate-100">
                        Tidak ada spesifikasi atau keterangan khusus yang dicatat untuk barang ini.
                    </p>
                @endif
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 border-t border-slate-100 text-xs text-slate-500">
                <div>
                    <span class="font-bold text-slate-700">Lokasi Rak / Zona:</span>
                    <div class="mt-0.5 text-slate-600">{{ $item->storage_location ?: 'Belum ditentukan' }}</div>
                </div>
                <div>
                    <span class="font-bold text-slate-700">Supplier Utama:</span>
                    <div class="mt-0.5 text-slate-600">{{ $item->supplier?->name ?? 'Belum ditentukan' }}</div>
                </div>
                <div>
                    <span class="font-bold text-slate-700">Tanggal Pencatatan Awal:</span>
                    <div class="mt-0.5 text-slate-600">{{ $item->created_at->translatedFormat('l, d F Y — H:i') }} WIB</div>
                </div>
                <div>
                    <span class="font-bold text-slate-700">Terakhir Kali Diperbarui:</span>
                    <div class="mt-0.5 text-slate-600">{{ $item->updated_at->translatedFormat('l, d F Y — H:i') }} WIB</div>
                </div>
            </div>

            {{-- Tabbed Ledger & Batch Tracking Section --}}
            <div class="pt-4 border-t border-zinc-800 space-y-4" x-data="{ activeTab: 'stock-card' }">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="inline-flex items-center gap-1.5 p-1 rounded-xl bg-zinc-950 border border-zinc-800">
                        <button type="button"
                                @click="activeTab = 'stock-card'"
                                :class="activeTab === 'stock-card' ? 'bg-orange-500 text-zinc-950 shadow-xs' : 'text-zinc-400 hover:text-white'"
                                class="px-3.5 py-2 rounded-lg text-xs font-bold transition cursor-pointer">
                            Kartu Stok ({{ $stockCardEntries->count() }})
                        </button>
                        <button type="button"
                                @click="activeTab = 'batches'"
                                :class="activeTab === 'batches' ? 'bg-orange-500 text-zinc-950 shadow-xs' : 'text-zinc-400 hover:text-white'"
                                class="px-3.5 py-2 rounded-lg text-xs font-bold transition cursor-pointer">
                            Batch &amp; Kedaluwarsa ({{ $item->batches->count() }})
                        </button>
                    </div>

                    @if ($item->category?->track_expiry)
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                            Kategori Sensitif Kedaluwarsa
                        </span>
                    @endif
                </div>

                {{-- Tab 1: Kartu Stok (Running Balance) --}}
                <div x-show="activeTab === 'stock-card'"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="space-y-3">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">Kartu Stok &amp; Running Balance</h3>
                        <span class="text-[11px] font-semibold text-slate-500">Satuan: <strong class="text-slate-700">{{ $item->unitLabel() }}</strong></span>
                    </div>

                    @if ($stockCardEntries->isNotEmpty())
                        <div class="overflow-x-auto rounded-2xl border border-slate-200/80">
                            <table class="w-full text-left text-xs text-slate-600">
                                <thead class="bg-slate-50 text-[10px] font-extrabold text-slate-400 uppercase tracking-wider border-b border-slate-200/80">
                                    <tr>
                                        <th class="py-2.5 px-4">Tanggal &amp; ID</th>
                                        <th class="py-2.5 px-4">Jenis</th>
                                        <th class="py-2.5 px-4 text-center">Saldo Sebelum</th>
                                        <th class="py-2.5 px-4 text-center">Mutasi</th>
                                        <th class="py-2.5 px-4 text-center">Saldo Sesudah</th>
                                        <th class="py-2.5 px-4">Petugas &amp; Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach ($stockCardEntries as $entry)
                                        @php
                                            $tx = $entry['transaction'];
                                        @endphp
                                        <tr class="hover:bg-slate-50/70">
                                            <td class="py-2.5 px-4 whitespace-nowrap">
                                                <div class="font-bold text-slate-900">{{ $tx->created_at->translatedFormat('d M Y, H:i') }}</div>
                                                <div class="text-[10px] font-mono text-indigo-600">#TX-{{ str_pad((string) $tx->id, 5, '0', STR_PAD_LEFT) }}</div>
                                            </td>
                                            <td class="py-2.5 px-4">
                                                @if ($tx->type === 'in')
                                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-emerald-50 text-emerald-700 border border-emerald-200">Masuk</span>
                                                @else
                                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-rose-50 text-rose-700 border border-rose-200">Keluar</span>
                                                @endif
                                            </td>
                                            <td class="py-2.5 px-4 text-center font-semibold text-slate-600 tabular-nums">
                                                {{ number_format($entry['balance_before'], 0, ',', '.') }} {{ $item->unitLabel() }}
                                            </td>
                                            <td class="py-2.5 px-4 text-center font-black tabular-nums {{ $tx->type === 'in' ? 'text-emerald-700' : 'text-rose-700' }}">
                                                {{ $tx->type === 'in' ? '+' : '-' }}{{ number_format($tx->quantity, 0, ',', '.') }} {{ $item->unitLabel() }}
                                            </td>
                                            <td class="py-2.5 px-4 text-center font-black text-slate-900 tabular-nums">
                                                {{ number_format($entry['balance_after'], 0, ',', '.') }} {{ $item->unitLabel() }}
                                            </td>
                                            <td class="py-2.5 px-4">
                                                <div class="font-semibold text-slate-800">{{ $tx->user?->name ?? 'User Terhapus' }}</div>
                                                <div class="text-[11px] text-slate-500">
                                                    @if ($tx->reason_code)
                                                        <span class="font-bold text-indigo-600">[{{ \App\Models\StockOpname::reasonLabel($tx->reason_code) }}]</span>
                                                    @endif
                                                    {{ $tx->notes ?: '-' }}
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-xs text-slate-400 italic bg-slate-50 p-4 rounded-2xl border border-slate-100">
                            Belum ada riwayat mutasi stok untuk barang ini.
                        </p>
                    @endif
                </div>

                {{-- Tab 2: Batch & Expiry Tracking Section --}}
                <div x-show="activeTab === 'batches'"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="space-y-3">
                    <h3 class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">Pelacakan Batch / Lot &amp; Kedaluwarsa</h3>

                    @if ($item->batches->isNotEmpty())
                        <div class="overflow-x-auto rounded-2xl border border-slate-200/80">
                            <table class="w-full text-left text-xs text-slate-600">
                                <thead class="bg-slate-50 text-[10px] font-extrabold text-slate-400 uppercase tracking-wider border-b border-slate-200/80">
                                    <tr>
                                        <th class="py-2.5 px-4">No. Batch / Lot</th>
                                        <th class="py-2.5 px-4 text-center">Kuantitas</th>
                                        <th class="py-2.5 px-4">Tanggal Kedaluwarsa</th>
                                        <th class="py-2.5 px-4 text-center">Status</th>
                                        <th class="py-2.5 px-4 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach ($item->batches as $batch)
                                        <tr>
                                            <td class="py-2.5 px-4 font-mono font-bold text-slate-900">{{ $batch->batch_number }}</td>
                                            <td class="py-2.5 px-4 text-center font-bold tabular-nums">{{ $batch->quantity }} {{ $item->unitLabel() }}</td>
                                            <td class="py-2.5 px-4">{{ $batch->expired_at ? $batch->expired_at->translatedFormat('d M Y') : '-' }}</td>
                                            <td class="py-2.5 px-4 text-center">
                                                @if ($batch->quantity <= 0)
                                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-slate-100 text-slate-500 border border-slate-200">Habis</span>
                                                @elseif ($batch->isExpired())
                                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-rose-50 text-rose-700 border border-rose-200">Kedaluwarsa</span>
                                                @elseif ($batch->isExpiringSoon())
                                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-amber-50 text-amber-700 border border-amber-200">Mendekati Expired</span>
                                                @else
                                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-emerald-50 text-emerald-700 border border-emerald-200">Aman</span>
                                                @endif
                                            </td>
                                            <td class="py-2.5 px-4 text-center">
                                                @if ($batch->isExpired() && $batch->quantity > 0)
                                                    <form action="{{ route('batches.write-off', $batch) }}" method="POST" onsubmit="return confirm('Musnahkan / write-off batch kedaluwarsa ini? Stok master akan berkurang otomatis.');" class="inline">
                                                        @csrf
                                                        <button type="submit" class="px-2.5 py-1 rounded-lg text-[11px] font-bold text-white bg-rose-600 hover:bg-rose-700 transition">
                                                            Write-Off Expired
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="text-slate-300">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-xs text-slate-400 italic bg-slate-50 p-4 rounded-2xl border border-slate-100">
                            Belum ada catatan batch/lot untuk barang ini. Anda dapat menginput Nomor Batch saat mencatat Stok Masuk.
                        </p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Footer Back Link -->
        <div class="px-6 sm:px-8 py-4 bg-slate-50/70 border-t border-slate-100 flex items-center justify-between">
            <a href="{{ route('items.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 hover:text-slate-900 transition">
                <span>&larr;</span>
                <span>Kembali ke Data Inventaris</span>
            </a>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('items.edit', $item) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-indigo-600 hover:underline">
                    <span>Update Stok Barang</span>
                    <span>&rarr;</span>
                </a>
            @else
                <a href="{{ route('transactions.create', ['item_id' => $item->id]) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-teal-600 hover:underline">
                    <span>Catat Mutasi Stok</span>
                    <span>&rarr;</span>
                </a>
            @endif
        </div>

    </div>

</div>
@endsection
