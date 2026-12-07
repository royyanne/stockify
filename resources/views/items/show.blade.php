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

        <div class="flex items-center gap-2.5">
            <a href="{{ route('items.edit', $item) }}" 
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold text-amber-800 bg-amber-50 hover:bg-amber-100 border border-amber-200/80 shadow-2xs transition">
                <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200/80 shadow-2xs transition">
                    <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    <span>Hapus</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Main Item Card -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        
        <!-- Top Status Bar -->
        <div class="p-6 sm:p-8 bg-gradient-to-r from-slate-50 via-indigo-50/20 to-slate-50 border-b border-slate-100 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                @if ($item->image_url)
                    <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-16 h-16 rounded-2xl object-cover border border-slate-200 shadow-xs">
                @else
                    <div class="w-16 h-16 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-slate-300 shadow-xs">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                @endif
                <div class="flex flex-wrap items-center gap-2">
                <span class="px-3.5 py-1.5 rounded-full text-xs font-bold bg-white text-indigo-700 border border-indigo-200 shadow-2xs">
                    Kategori: {{ $item->category->name }}
                </span>

                @if ($item->stock <= 0)
                    <span class="px-3.5 py-1.5 rounded-full text-xs font-black bg-rose-50 text-rose-700 border border-rose-200 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                        Status: Stok Habis
                    </span>
                @elseif ($item->stock <= 5)
                    <span class="px-3.5 py-1.5 rounded-full text-xs font-black bg-amber-50 text-amber-700 border border-amber-200 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                        Status: Stok Kritis (&le; 5 Unit)
                    </span>
                @else
                    <span class="px-3.5 py-1.5 rounded-full text-xs font-black bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        Status: Stok Aman
                    </span>
                @endif
                </div>
            </div>

            <div class="text-xs font-mono font-bold text-slate-500">
                SKU <span class="text-indigo-600">#ITM-{{ str_pad($item->id, 5, '0', STR_PAD_LEFT) }}</span>
            </div>
        </div>

        <!-- 3 Key Metric Boxes -->
        <div class="p-6 sm:p-8 grid grid-cols-1 sm:grid-cols-3 gap-6 border-b border-slate-100">
            
            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-100">
                <span class="text-xs font-extrabold uppercase tracking-wider text-slate-400 block mb-1">Stok Fisik Tersedia</span>
                <div class="text-3xl font-black text-slate-900">{{ number_format($item->stock, 0, ',', '.') }} <span class="text-xs font-semibold text-slate-500">Unit</span></div>
            </div>

            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-100">
                <span class="text-xs font-extrabold uppercase tracking-wider text-slate-400 block mb-1">Harga Satuan</span>
                <div class="text-3xl font-black text-indigo-600">{{ $item->formatted_price }}</div>
            </div>

            <div class="p-5 rounded-2xl bg-indigo-50/60 border border-indigo-100">
                <span class="text-xs font-extrabold uppercase tracking-wider text-indigo-600 block mb-1">Total Nilai Valuasi Aset</span>
                <div class="text-3xl font-black text-indigo-900">{{ $item->formatted_total_value }}</div>
            </div>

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

            {{-- Batch & Expiry Tracking Section --}}
            <div class="pt-4 border-t border-slate-100 space-y-3">
                <div class="flex items-center justify-between">
                    <h3 class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">Pelacakan Batch / Lot & Kedaluwarsa</h3>
                    @if ($item->category?->track_expiry)
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                            Kategori Sensitif Kedaluwarsa
                        </span>
                    @endif
                </div>

                @if ($item->batches->isNotEmpty())
                    <div class="overflow-x-auto rounded-2xl border border-slate-200/80">
                        <table class="w-full text-left text-xs text-slate-600">
                            <thead class="bg-slate-50 text-[10px] font-extrabold text-slate-400 uppercase tracking-wider border-b border-slate-200/80">
                                <tr>
                                    <th class="py-2.5 px-4">No. Batch / Lot</th>
                                    <th class="py-2.5 px-4 text-center">Kuantitas</th>
                                    <th class="py-2.5 px-4">Tanggal Kedaluwarsa</th>
                                    <th class="py-2.5 px-4 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($item->batches as $batch)
                                    <tr>
                                        <td class="py-2.5 px-4 font-mono font-bold text-slate-900">{{ $batch->batch_number }}</td>
                                        <td class="py-2.5 px-4 text-center font-bold">{{ $batch->quantity }} Unit</td>
                                        <td class="py-2.5 px-4">{{ $batch->expired_at ? $batch->expired_at->translatedFormat('d M Y') : '-' }}</td>
                                        <td class="py-2.5 px-4 text-center">
                                            @if ($batch->isExpired())
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-rose-50 text-rose-700 border border-rose-200">Kedaluwarsa</span>
                                            @elseif ($batch->isExpiringSoon())
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-amber-50 text-amber-700 border border-amber-200">Mendekati Expired</span>
                                            @else
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-emerald-50 text-emerald-700 border border-emerald-200">Aman</span>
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

        <!-- Footer Back Link -->
        <div class="px-6 sm:px-8 py-4 bg-slate-50/70 border-t border-slate-100 flex items-center justify-between">
            <a href="{{ route('items.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 hover:text-slate-900 transition">
                <span>&larr;</span>
                <span>Kembali ke Data Inventaris</span>
            </a>
            <a href="{{ route('items.edit', $item) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-indigo-600 hover:underline">
                <span>Update Stok Barang</span>
                <span>&rarr;</span>
            </a>
        </div>

    </div>

</div>
@endsection
