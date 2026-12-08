@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- Breadcrumb & Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <nav class="flex items-center gap-2 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">
                <a href="{{ route('dashboard') }}" class="hover:text-indigo-600 transition">Beranda</a>
                <span>/</span>
                <span class="text-indigo-600 font-bold">Pengadaan & Restok</span>
            </nav>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Rekomendasi Restok & Pengadaan</h1>
            <p class="text-sm text-slate-500 mt-1">
                Saran jumlah pengadaan otomatis berbasis batas minimum & pemakaian 30 hari, serta pelacakan penerimaan stok bertahap.
            </p>
        </div>
    </div>

    <!-- Status Summary Strip -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
            <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Draft PO</div>
            <div class="text-2xl font-black text-slate-700 mt-1">{{ $statusCounts['draft'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
            <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Sedang Dipesan</div>
            <div class="text-2xl font-black text-indigo-600 mt-1">{{ $statusCounts['ordered'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
            <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Diterima Sebagian</div>
            <div class="text-2xl font-black text-amber-600 mt-1">{{ $statusCounts['partial'] }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
            <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Selesai</div>
            <div class="text-2xl font-black text-emerald-600 mt-1">{{ $statusCounts['completed'] }}</div>
        </div>
    </div>

    <!-- Critical Items with Automatic Restock Recommendations -->
    <div class="bg-zinc-900/90 rounded-2xl border border-amber-500/30 shadow-lg shadow-black/20 overflow-hidden">
        <div class="p-6 border-b border-zinc-800 bg-zinc-950/70 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-base font-extrabold text-white">Rekomendasi Restok Otomatis (Stok Kritis)</h2>
                <p class="text-xs text-zinc-400 mt-0.5">Barang dengan stok &le; batas minimum beserta kalkulasi saran jumlah pemesanan</p>
            </div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-500/15 text-amber-300 border border-amber-500/30 self-start sm:self-auto">
                {{ $criticalItems->count() }} Item Perlu Restok
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50/80 text-[11px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="py-3 px-5">SKU & Barang</th>
                        <th class="py-3 px-4 text-center">Stok Saat Ini</th>
                        <th class="py-3 px-4 text-center">Min Stok</th>
                        <th class="py-3 px-4 text-center">Keluar (30 Hr)</th>
                        <th class="py-3 px-4 text-center">Saran Restok</th>
                        <th class="py-3 px-5 text-center">Aksi Cepat PO</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($criticalItems as $cItem)
                        <tr class="hover:bg-amber-50/20 transition-colors">
                            <td class="py-3.5 px-5">
                                <a href="{{ route('items.show', $cItem) }}" class="font-bold text-slate-900 hover:text-indigo-600 block">
                                    {{ $cItem->name }}
                                </a>
                                <span class="text-[11px] font-mono text-indigo-600">#{{ $cItem->sku }}</span>
                                <span class="text-slate-300 mx-1">&bull;</span>
                                <span class="text-xs text-slate-400">{{ $cItem->category?->name ?? '-' }}</span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @if ($cItem->stock <= 0)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-black bg-rose-50 text-rose-700 border border-rose-200">
                                        0 (Habis)
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-black bg-amber-50 text-amber-700 border border-amber-200">
                                        {{ $cItem->stock }} {{ $cItem->unitLabel() }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center text-xs font-bold text-slate-500">
                                {{ $cItem->min_stock ?? 5 }} {{ $cItem->unitLabel() }}
                            </td>
                            <td class="py-3.5 px-4 text-center text-xs font-bold text-slate-600">
                                {{ (int) ($cItem->outgoing_30d ?? 0) }} {{ $cItem->unitLabel() }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-black bg-indigo-50 text-indigo-700 border border-indigo-200">
                                    +{{ $cItem->suggested_qty }} {{ $cItem->unitLabel() }}
                                </span>
                            </td>
                            <td class="py-3.5 px-5 text-center whitespace-nowrap">
                                <form action="{{ route('restocks.store') }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="item_id" value="{{ $cItem->id }}">
                                    <input type="hidden" name="ordered_qty" value="{{ max(1, $cItem->suggested_qty) }}">
                                    <input type="hidden" name="status" value="ordered">
                                    <input type="hidden" name="notes" value="Restok otomatis berdasarkan saran sistem (+{{ $cItem->suggested_qty }} unit)">
                                    <button type="submit"
                                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 transition shadow-2xs">
                                        + Buat PO ({{ max(1, $cItem->suggested_qty) }})
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-sm text-emerald-700 font-semibold bg-emerald-50/30">
                                Seluruh stok barang saat ini berada di atas batas minimum!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Create Custom Procurement Order -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 space-y-5 sticky top-24">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Buat Order Pengadaan (PO)</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Buat pesanan restok baru berstatus Draft atau langsung Dipesan.</p>
                </div>

                @if ($errors->any())
                    <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs space-y-1">
                        @foreach ($errors->all() as $error)
                            <p>&bull; {{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('restocks.store') }}" method="POST" class="space-y-4" x-data="{ rows: [{ item_id: '', ordered_qty: 10 }] }">
                    @csrf

                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-extrabold text-slate-700 uppercase tracking-wider">
                                Daftar Barang PO <span class="text-rose-500">*</span>
                            </span>
                            <button type="button"
                                    @click="rows.push({ item_id: '', ordered_qty: 10 })"
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-bold text-indigo-700 bg-indigo-50 hover:bg-indigo-100 border border-indigo-200 transition">
                                + Tambah Baris Barang
                            </button>
                        </div>

                        <template x-for="(row, idx) in rows" :key="idx">
                            <div class="p-3 rounded-2xl bg-slate-50/80 border border-slate-200/80 space-y-2 relative">
                                <div class="flex items-center justify-between">
                                    <span class="text-[10px] font-bold uppercase text-slate-400" x-text="'Item #' + (idx + 1)"></span>
                                    <button type="button"
                                            x-show="rows.length > 1"
                                            @click="rows.splice(idx, 1)"
                                            class="text-[11px] font-bold text-rose-600 hover:underline">
                                        Hapus
                                    </button>
                                </div>
                                <select :name="`items[${idx}][item_id]`" x-model="row.item_id" required
                                        class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs text-slate-900 focus:outline-none focus:border-indigo-600 transition">
                                    <option value="">-- Pilih Barang --</option>
                                    @foreach ($allItems as $item)
                                        <option value="{{ $item->id }}">
                                            [{{ $item->sku }}] {{ $item->name }} (Stok: {{ $item->stock }} {{ $item->unitLabel() }})
                                        </option>
                                    @endforeach
                                </select>
                                <input type="number" :name="`items[${idx}][ordered_qty]`" x-model="row.ordered_qty" min="1" required
                                       placeholder="Jumlah pesan (unit)"
                                       class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-900 focus:outline-none focus:border-indigo-600 transition">
                            </div>
                        </template>
                    </div>

                    <div>
                        <label for="supplier_id" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                            Pilih Supplier Terdaftar
                        </label>
                        <select name="supplier_id" id="supplier_id"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-900 focus:outline-none focus:border-indigo-600 focus:bg-white transition">
                            <option value="">-- Pilih Master Supplier (Opsional) --</option>
                            @foreach ($suppliers as $sup)
                                <option value="{{ $sup->id }}" {{ (string) old('supplier_id') === (string) $sup->id ? 'selected' : '' }}>
                                    {{ $sup->name }} (Lead Time: {{ $sup->lead_time_days }} hari)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="supplier_name" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                            Atau Nama Supplier Manual
                        </label>
                        <input type="text" name="supplier_name" id="supplier_name"
                               value="{{ old('supplier_name') }}"
                               placeholder="Contoh: PT Sumber Makmur"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-900 focus:outline-none focus:border-indigo-600 focus:bg-white transition">
                    </div>

                    <div>
                        <label for="status" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                            Status Awal Order
                        </label>
                        <select name="status" id="status"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-900 focus:outline-none focus:border-indigo-600 focus:bg-white transition">
                            <option value="draft">Draft (Rencana Pengadaan)</option>
                            <option value="ordered" selected>Dipesan (Siap Terima Barang)</option>
                        </select>
                    </div>

                    <div>
                        <label for="po_notes" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                            Catatan Pengadaan
                        </label>
                        <textarea name="notes" id="po_notes" rows="2"
                                  placeholder="Catatan pengiriman atau estimasi tiba..."
                                  class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-900 focus:outline-none focus:border-indigo-600 focus:bg-white transition">{{ old('notes') }}</textarea>
                    </div>

                    <button type="submit"
                            class="btn-shimmer w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl text-sm font-bold text-zinc-950 bg-orange-500 hover:bg-orange-600 active:scale-[0.98] shadow-lg shadow-orange-500/20 transition-all cursor-pointer">
                        Simpan Order Pengadaan
                    </button>
                </form>
            </div>
        </div>

        <!-- Procurement Orders List -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">Daftar Order Pengadaan (PO)</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Pantau status pesanan dan proses penerimaan barang bertahap</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-1.5">
                        @foreach (['' => 'Semua', 'draft' => 'Draft', 'ordered' => 'Dipesan', 'partial' => 'Sebagian', 'completed' => 'Selesai'] as $key => $label)
                            <a href="{{ route('restocks.index', $key ? ['status' => $key] : []) }}"
                               class="px-3 py-1.5 rounded-lg text-xs font-bold transition {{ (string) $statusFilter === (string) $key ? 'bg-indigo-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                                {{ $label }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-600">
                        <thead class="bg-slate-50/80 text-[11px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-100">
                            <tr>
                                <th class="py-3.5 px-5">No. PO & Tanggal</th>
                                <th class="py-3.5 px-4">Barang & Supplier</th>
                                <th class="py-3.5 px-4 text-center">Progres Terima</th>
                                <th class="py-3.5 px-4 text-center">Status</th>
                                <th class="py-3.5 px-5 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($orders as $order)
                                @php
                                    $orderedQty = $order->totalOrderedQty();
                                    $receivedQty = $order->totalReceivedQty();
                                    $pct = $orderedQty > 0 ? min(100, round(($receivedQty / $orderedQty) * 100)) : 0;
                                @endphp
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    <td class="py-4 px-5 whitespace-nowrap">
                                        <a href="{{ route('restocks.show', $order) }}" class="font-mono text-xs font-black text-indigo-700 hover:underline">
                                            {{ $order->order_number }}
                                        </a>
                                        <div class="text-[11px] text-slate-400 mt-0.5">
                                            {{ $order->created_at->translatedFormat('d M Y, H:i') }}
                                        </div>
                                    </td>
                                    <td class="py-4 px-4">
                                        <div class="font-bold text-slate-900">
                                            {{ $order->items->first()?->item?->name ?? '-' }}
                                            @if ($order->items->count() > 1)
                                                <span class="text-xs text-slate-400 font-normal">(+{{ $order->items->count() - 1 }} lainnya)</span>
                                            @endif
                                        </div>
                                        <div class="text-[11px] text-slate-500">
                                            Supplier: {{ $order->supplier_name ?: 'Belum ditentukan' }} &bull; oleh {{ $order->user->name }}
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 text-center">
                                        <div class="text-xs font-black text-slate-800">{{ $receivedQty }} / {{ $orderedQty }} Unit</div>
                                        <div class="w-24 mx-auto h-1.5 rounded-full bg-slate-100 mt-1.5 overflow-hidden">
                                            <div class="h-full bg-indigo-600 rounded-full" style="width: {{ $pct }}%"></div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 text-center">
                                        @if ($order->status === 'draft')
                                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700">Draft</span>
                                        @elseif ($order->status === 'ordered')
                                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">Dipesan</span>
                                        @elseif ($order->status === 'partial')
                                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">Diterima Sebagian</span>
                                        @elseif ($order->status === 'completed')
                                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Selesai</span>
                                        @else
                                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">Dibatalkan</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-5 text-center whitespace-nowrap">
                                        <a href="{{ route('restocks.show', $order) }}"
                                           class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-bold text-indigo-700 bg-indigo-50 hover:bg-indigo-100 transition">
                                            Detail / Terima
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-0">
                                        <x-empty-state :accent="auth()->user()->isAdmin() ? 'indigo' : 'teal'" title="Belum ada order pengadaan" description="Belum ada order pengadaan yang dibuat." />
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($orders->hasPages())
                    <div class="p-5 border-t border-slate-100 bg-slate-50/50">
                        {{ $orders->links() }}
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection
