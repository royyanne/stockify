@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Breadcrumb & Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <nav class="flex items-center gap-2 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">
                <a href="{{ route('dashboard') }}" class="hover:text-indigo-600 transition">Beranda</a>
                <span>/</span>
                <a href="{{ route('restocks.index') }}" class="hover:text-indigo-600 transition">Pengadaan</a>
                <span>/</span>
                <span class="text-indigo-600 font-bold">{{ $order->order_number }}</span>
            </nav>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight font-mono">{{ $order->order_number }}</h1>
                @if ($order->status === 'draft')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700">Draft</span>
                @elseif ($order->status === 'ordered')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">Dipesan</span>
                @elseif ($order->status === 'partial')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">Diterima Sebagian</span>
                @elseif ($order->status === 'completed')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Selesai</span>
                @else
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">Dibatalkan</span>
                @endif
            </div>
            <p class="text-xs text-slate-500 mt-1">
                Dibuat oleh <strong>{{ $order->user->name }}</strong> pada {{ $order->created_at->translatedFormat('d M Y, H:i') }}
                @if ($order->supplier_name)
                    &bull; Supplier: <strong>{{ $order->supplier_name }}</strong>
                @endif
            </p>
        </div>

        <a href="{{ route('restocks.index') }}"
           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 transition self-start sm:self-auto">
            &larr; Kembali ke Daftar PO
        </a>
    </div>

    <!-- Order Status Actions (Draft -> Ordered / Cancel) -->
    @if ($order->status === 'draft')
        <div class="bg-indigo-50/70 border border-indigo-200 rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h3 class="text-sm font-extrabold text-indigo-950">Order Masih Berstatus Draft</h3>
                <p class="text-xs text-indigo-700 mt-0.5">Konfirmasi pesanan agar status berubah menjadi <strong>Dipesan</strong> dan siap menerima kedatangan stok.</p>
            </div>
            <div class="flex items-center gap-2">
                <form action="{{ route('restocks.mark-ordered', $order) }}" method="POST">
                    @csrf
                    <button type="submit" class="px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition">
                        Tandai Sudah Dipesan
                    </button>
                </form>
                @if (auth()->user()->isAdmin())
                    <form action="{{ route('restocks.cancel', $order) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-4 py-2.5 rounded-xl text-xs font-bold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 transition">
                            Batalkan
                        </button>
                    </form>
                @endif
            </div>
        </div>
    @elseif ($order->status === 'ordered' && auth()->user()->isAdmin())
        <div class="flex justify-end">
            <form action="{{ route('restocks.cancel', $order) }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-2 rounded-xl text-xs font-bold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 transition">
                    Batalkan Order
                </button>
            </form>
        </div>
    @endif

    <!-- Line Items & Incremental Receiving Form -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="p-6 border-b border-slate-100">
            <h2 class="text-base font-extrabold text-slate-900">Rincian Barang & Penerimaan Stok Bertahap</h2>
            <p class="text-xs text-slate-500 mt-0.5">
                @if (in_array($order->status, ['ordered', 'partial'], true))
                    Masukkan jumlah unit yang baru tiba di gudang. Stok master & Riwayat Stok akan otomatis diperbarui.
                @else
                    Daftar item pada order pengadaan ini.
                @endif
            </p>
        </div>

        <form action="{{ route('restocks.receive', $order) }}" method="POST">
            @csrf

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50/80 text-[11px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-100">
                        <tr>
                            <th class="py-3.5 px-5">Barang & SKU</th>
                            <th class="py-3.5 px-4 text-center">Dipesan</th>
                            <th class="py-3.5 px-4 text-center">Sudah Diterima</th>
                            <th class="py-3.5 px-4 text-center">Sisa</th>
                            @if (in_array($order->status, ['ordered', 'partial'], true))
                                <th class="py-3.5 px-4 text-center">No. Batch (Opsional)</th>
                                <th class="py-3.5 px-4 text-center">Kedaluwarsa (Opsional)</th>
                                <th class="py-3.5 px-5 text-center">Terima Sekarang</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($order->items as $line)
                            <tr>
                                <td class="py-4 px-5">
                                    <a href="{{ route('items.show', $line->item) }}" class="font-bold text-slate-900 hover:text-indigo-600 block">
                                        {{ $line->item->name }}
                                    </a>
                                    <span class="text-[11px] font-mono text-indigo-600">#{{ $line->item->sku }}</span>
                                    <span class="text-xs text-slate-400 ml-1">&bull; Stok Gudang: {{ $line->item->stock }} {{ $line->item->unitLabel() }}</span>
                                </td>
                                <td class="py-4 px-4 text-center font-bold text-slate-800">
                                    {{ $line->ordered_qty }} {{ $line->item->unitLabel() }}
                                </td>
                                <td class="py-4 px-4 text-center font-bold text-emerald-700">
                                    {{ $line->received_qty }} {{ $line->item->unitLabel() }}
                                </td>
                                <td class="py-4 px-4 text-center font-black {{ $line->remainingQty() > 0 ? 'text-amber-600' : 'text-slate-400' }}">
                                    {{ $line->remainingQty() }} {{ $line->item->unitLabel() }}
                                </td>
                                @if (in_array($order->status, ['ordered', 'partial'], true))
                                    <td class="py-4 px-4 text-center">
                                        @if ($line->remainingQty() > 0)
                                            <input type="text"
                                                   name="batch_number[{{ $line->id }}]"
                                                   placeholder="LOT-..."
                                                   class="w-28 px-2.5 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs font-mono text-slate-900 focus:outline-none focus:border-indigo-600 focus:bg-white">
                                        @else
                                            <span class="text-xs text-slate-300">-</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-4 text-center">
                                        @if ($line->remainingQty() > 0)
                                            <input type="date"
                                                   name="expired_at[{{ $line->id }}]"
                                                   class="px-2.5 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs text-slate-900 focus:outline-none focus:border-indigo-600 focus:bg-white">
                                        @else
                                            <span class="text-xs text-slate-300">-</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-5 text-center">
                                        @if ($line->remainingQty() > 0)
                                            <input type="number"
                                                   name="receive_qty[{{ $line->id }}]"
                                                   min="0"
                                                   max="{{ $line->remainingQty() }}"
                                                   value="{{ $line->remainingQty() }}"
                                                   class="w-24 px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-center text-sm font-bold text-slate-900 focus:outline-none focus:border-indigo-600 focus:bg-white">
                                        @else
                                            <span class="text-xs font-bold text-emerald-600">Lengkap</span>
                                        @endif
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if (in_array($order->status, ['ordered', 'partial'], true))
                <div class="p-6 border-t border-slate-100 bg-slate-50/50 space-y-4">
                    <div>
                        <label for="receive_notes" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                            Catatan Penerimaan / Nomor Surat Jalan
                        </label>
                        <input type="text" name="notes" id="receive_notes"
                               placeholder="Contoh: SJ-2026-011 / Diterima bertahap batch 1"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm text-slate-900 focus:outline-none focus:border-indigo-600">
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                                class="inline-flex items-center gap-2 px-6 py-3 rounded-xl text-sm font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-md shadow-emerald-600/20 active:scale-95 transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Konfirmasi Penerimaan Stok Masuk</span>
                        </button>
                    </div>
                </div>
            @endif
        </form>
    </div>

</div>
@endsection
