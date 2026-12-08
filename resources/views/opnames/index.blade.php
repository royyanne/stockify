@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- Breadcrumb & Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <nav class="flex items-center gap-2 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">
                <a href="{{ route('dashboard') }}" class="hover:text-indigo-600 transition">Beranda</a>
                <span>/</span>
                <span class="text-indigo-600 font-bold">{{ auth()->user()->isAdmin() ? 'Approval & Penyesuaian Opname' : 'Stock Opname' }}</span>
            </nav>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                    {{ auth()->user()->isAdmin() ? 'Stock Opname & Penyesuaian Stok' : 'Stock Opname Gudang' }}
                </h1>
                @if ($pendingCount > 0)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                        {{ $pendingCount }} Menunggu Approval
                    </span>
                @endif
            </div>
            <p class="text-sm text-zinc-400 mt-1">
                @if (auth()->user()->isAdmin())
                    Tinjau pengajuan selisih stok dari Staff atau lakukan penyesuaian stok langsung (<em>stock adjustment</em>) dengan jejak audit alasan mutasi.
                @else
                    Laporkan hasil perhitungan fisik barang di gudang beserta alasan selisihnya. Stok master akan diperbarui setelah disetujui Administrator.
                @endif
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if (auth()->user()->isAdmin())
                <a href="{{ route('opnames.export', request()->query()) }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl text-xs font-bold text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 shadow-2xs transition">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Export CSV</span>
                </a>
            @endif
            <a href="{{ route('opnames.print', request()->query()) }}" target="_blank"
               class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl text-xs font-bold text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 shadow-2xs transition">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                <span>Cetak Laporan</span>
            </a>
        </div>
    </div>

    <!-- Summary Strip -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs flex items-center justify-between">
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Menunggu Persetujuan</div>
                <div class="text-2xl font-black text-amber-600 mt-1">{{ $pendingCount }}</div>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs flex items-center justify-between">
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Disetujui / Disesuaikan</div>
                <div class="text-2xl font-black text-emerald-600 mt-1">{{ $approvedCount }}</div>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs flex items-center justify-between">
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Ditolak (Rejected)</div>
                <div class="text-2xl font-black text-rose-600 mt-1">{{ $rejectedCount }}</div>
            </div>
            <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        {{-- Stock Opname / Adjustment Form (Staff submits pending; Admin can direct-adjust) --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 space-y-5 sticky top-24">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">
                        {{ auth()->user()->isAdmin() ? 'Input Opname / Penyesuaian Stok' : 'Input Hasil Hitung Fisik' }}
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Petugas pencatat: <strong class="text-slate-700">{{ auth()->user()->name }}</strong>
                    </p>
                </div>

                @if ($errors->any())
                    <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs space-y-1">
                        @foreach ($errors->all() as $error)
                            <p>&bull; {{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('opnames.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label for="opname_item_id" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                            Pilih Barang <span class="text-rose-500">*</span>
                        </label>
                        <select name="item_id" id="opname_item_id" required
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-900 focus:outline-none focus:border-indigo-600 focus:bg-white focus:ring-4 focus:ring-indigo-500/15 transition-all">
                            <option value="">-- Pilih Barang --</option>
                            @foreach ($items as $item)
                                <option value="{{ $item->id }}"
                                        data-name="{{ $item->name }}"
                                        data-sku="{{ $item->sku }}"
                                        data-location="{{ $item->storage_location ?? 'Gudang Utama' }}"
                                        data-image="{{ $item->image_url ?? '' }}"
                                        data-stock="{{ $item->stock }}"
                                        data-unit="{{ $item->unitLabel() }}"
                                        {{ (string) old('item_id') === (string) $item->id ? 'selected' : '' }}>
                                    [{{ $item->sku }}] {{ $item->name }} (Sistem: {{ $item->stock }} {{ $item->unitLabel() }}){{ $item->storage_location ? ' — '.$item->storage_location : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Live Product & Stock Preview Box -->
                    <div class="p-3.5 rounded-2xl bg-zinc-950/80 border border-zinc-800 space-y-3">
                        <div class="flex items-center gap-3">
                            <img id="opname-preview-img" src="" alt="Preview Barang" class="hidden w-12 h-12 rounded-xl object-cover border border-zinc-700 shadow-xs shrink-0">
                            <div id="opname-preview-svg" class="w-12 h-12 rounded-xl bg-zinc-900 border border-orange-500/30 flex items-center justify-center text-orange-400 shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div id="opname-preview-name" class="text-xs font-extrabold text-white truncate">Pilih barang untuk preview</div>
                                <div class="flex items-center gap-2 mt-0.5">
                                    <span id="opname-preview-sku" class="text-[11px] font-mono font-bold text-orange-400">#---</span>
                                    <span class="text-zinc-600">&bull;</span>
                                    <span id="opname-preview-location" class="text-[11px] text-zinc-400 truncate">Rak: -</span>
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-2.5">
                            <div class="p-2.5 rounded-xl bg-zinc-900 border border-zinc-800">
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-zinc-400">Stok Sistem</span>
                                <span id="opname-system-stock" class="text-base font-black text-white tabular-nums">-</span>
                            </div>
                            <div class="p-2.5 rounded-xl bg-zinc-900 border border-zinc-800">
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-zinc-400">Selisih</span>
                                <span id="opname-diff-preview" class="text-base font-black text-zinc-400 tabular-nums font-mono">-</span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="physical_stock" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                            Stok Fisik Aktual <span class="text-rose-500">*</span>
                        </label>
                        <input type="number" name="physical_stock" id="physical_stock" min="0" required
                               value="{{ old('physical_stock') }}"
                               placeholder="Contoh: 12"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm font-bold text-slate-900 focus:outline-none focus:border-indigo-600 focus:bg-white focus:ring-4 focus:ring-indigo-500/15 transition-all">
                    </div>

                    <div>
                        <label for="reason_code" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                            Kode / Jenis Alasan <span class="text-rose-500">*</span>
                        </label>
                        <select name="reason_code" id="reason_code" required
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-900 focus:outline-none focus:border-indigo-600 focus:bg-white focus:ring-4 focus:ring-indigo-500/15 transition-all">
                            <option value="">-- Pilih Alasan Audit --</option>
                            @foreach (\App\Models\StockOpname::REASON_CODES as $code => $label)
                                <option value="{{ $code }}" {{ old('reason_code') === $code ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="notes" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                            Catatan / Keterangan Audit <span class="text-rose-500">*</span>
                        </label>
                        <textarea name="notes" id="notes" rows="3" required
                                  placeholder="Jelaskan detail temuan fisik, kondisi barang, atau nomor referensi..."
                                  class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-900 focus:outline-none focus:border-indigo-600 focus:bg-white focus:ring-4 focus:ring-indigo-500/15 transition-all">{{ old('notes') }}</textarea>
                    </div>

                    @if (auth()->user()->isAdmin())
                        <label class="flex items-start gap-2.5 p-3 rounded-xl bg-orange-500/10 border border-orange-500/30 cursor-pointer">
                            <input type="checkbox" name="apply_adjustment" value="1" checked
                                   class="mt-0.5 w-4 h-4 rounded bg-zinc-950 border-zinc-700 text-orange-500 focus:ring-orange-500">
                            <div class="text-xs">
                                <span class="font-extrabold text-white block">Terapkan Penyesuaian Stok Langsung</span>
                                <span class="text-zinc-400 text-[11px]">Otomatis perbarui stok master &amp; catat log ke Riwayat Stok.</span>
                            </div>
                        </label>
                    @endif

                    <button type="submit"
                            class="btn-shimmer w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl text-sm font-bold text-zinc-950 bg-orange-500 hover:bg-orange-600 active:scale-[0.98] shadow-lg shadow-orange-500/20 transition-all cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ auth()->user()->isAdmin() ? 'Simpan & Sesuaikan Stok' : 'Kirim Pengajuan Opname' }}</span>
                    </button>
                </form>
            </div>
        </div>

        {{-- Opname List Table --}}
        <div class="lg:col-span-2">
            <div class="saas-card overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">
                            {{ auth()->user()->isAdmin() ? 'Antrean & Riwayat Opname / Penyesuaian' : 'Riwayat Pengajuan Opname Saya' }}
                        </h2>
                        <p class="text-xs text-slate-500 mt-0.5">Daftar laporan pemeriksaan stok fisik gudang beserta alasan audit</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-1.5">
                        @foreach (['' => 'Semua', 'pending' => 'Pending', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'] as $key => $label)
                            <a href="{{ route('opnames.index', $key ? ['status' => $key] : []) }}"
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
                                <th class="py-3.5 px-5">Waktu & Petugas</th>
                                <th class="py-3.5 px-4">Barang</th>
                                <th class="py-3.5 px-4 text-center">Sistem</th>
                                <th class="py-3.5 px-4 text-center">Fisik</th>
                                <th class="py-3.5 px-4 text-center">Selisih</th>
                                <th class="py-3.5 px-4">Alasan & Catatan Audit</th>
                                <th class="py-3.5 px-4 text-center">Status</th>
                                @if (auth()->user()->isAdmin())
                                    <th class="py-3.5 px-5 text-center">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($opnames as $opname)
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    <td class="py-4 px-5 whitespace-nowrap">
                                        <div class="text-xs font-bold text-slate-900">{{ $opname->created_at->translatedFormat('d M Y, H:i') }}</div>
                                        <div class="text-[11px] text-slate-500 mt-0.5">{{ $opname->user->name }}</div>
                                    </td>
                                    <td class="py-4 px-4">
                                        <div class="font-bold text-slate-900">{{ $opname->item->name }}</div>
                                        <div class="text-[11px] font-mono text-indigo-600">
                                            #{{ $opname->item->sku }}
                                            @if ($opname->item->storage_location)
                                                <span class="font-sans text-slate-500 ml-1">&bull; {{ $opname->item->storage_location }}</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 text-center font-bold text-slate-700">
                                        {{ $opname->system_stock }} <span class="text-[10px] font-medium text-slate-400">{{ $opname->item?->unitLabel() ?? 'pcs' }}</span>
                                    </td>
                                    <td class="py-4 px-4 text-center font-black text-slate-900">
                                        {{ $opname->physical_stock }} <span class="text-[10px] font-medium text-slate-400">{{ $opname->item?->unitLabel() ?? 'pcs' }}</span>
                                    </td>
                                    <td class="py-4 px-4 text-center">
                                        @if ($opname->difference > 0)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-black bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                +{{ $opname->difference }}
                                            </span>
                                        @elseif ($opname->difference < 0)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-black bg-rose-50 text-rose-700 border border-rose-200">
                                                {{ $opname->difference }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-bold bg-slate-100 text-slate-600">
                                                0 (Cocok)
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-4 max-w-[220px]">
                                        <div class="flex flex-wrap items-center gap-1 mb-1">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase tracking-wider bg-indigo-50 text-indigo-700 border border-indigo-200">
                                                {{ \App\Models\StockOpname::reasonLabel($opname->reason_code) }}
                                            </span>
                                            @if ($opname->isLargeDiscrepancy())
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase tracking-wider bg-rose-50 text-rose-700 border border-rose-200" title="Selisih >= {{ \App\Models\StockOpname::LARGE_DISCREPANCY_THRESHOLD }} unit wajib otorisasi Admin">
                                                    Selisih Besar
                                                </span>
                                            @endif
                                        </div>
                                        <div class="text-xs text-slate-600 line-clamp-2" title="{{ $opname->notes }}">
                                            {{ $opname->notes ?: '—' }}
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 text-center">
                                        @if ($opname->status === 'pending')
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                                Pending
                                            </span>
                                        @elseif ($opname->status === 'approved')
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                {{ $opname->adjustment_type === 'direct' ? 'Penyesuaian' : 'Disetujui' }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                                Ditolak
                                            </span>
                                        @endif
                                    </td>
                                    @if (auth()->user()->isAdmin())
                                        <td class="py-4 px-5 text-center whitespace-nowrap">
                                            @if ($opname->status === 'pending')
                                                <div class="inline-flex items-center gap-1.5">
                                                    <form action="{{ route('opnames.approve', $opname) }}" method="POST" class="inline">
                                                        @csrf
                                                        <button type="submit"
                                                                class="px-3 py-1.5 rounded-lg text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 transition shadow-2xs"
                                                                title="Setujui & Perbarui Stok Master">
                                                            Setujui
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('opnames.reject', $opname) }}" method="POST" class="inline">
                                                        @csrf
                                                        <button type="submit"
                                                                class="px-3 py-1.5 rounded-lg text-xs font-bold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 transition"
                                                                title="Tolak Pengajuan">
                                                            Tolak
                                                        </button>
                                                    </form>
                                                </div>
                                            @else
                                                <span class="text-[11px] text-slate-400 font-medium">
                                                    oleh {{ $opname->approver?->name ?? 'Admin' }}
                                                </span>
                                            @endif
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ auth()->user()->isAdmin() ? 8 : 7 }}" class="p-0">
                                        <x-empty-state :accent="auth()->user()->isAdmin() ? 'indigo' : 'teal'" variant="clipboard" title="Belum ada pengajuan stock opname" description="Belum ada data pengajuan stock opname yang tercatat." />
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($opnames->hasPages())
                    <div class="p-5 border-t border-slate-100 bg-slate-50/50">
                        {{ $opnames->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const itemSelect = document.getElementById('opname_item_id');
        const physicalInput = document.getElementById('physical_stock');
        const sysEl = document.getElementById('opname-system-stock');
        const diffEl = document.getElementById('opname-diff-preview');
        const previewImg = document.getElementById('opname-preview-img');
        const previewSvg = document.getElementById('opname-preview-svg');
        const previewName = document.getElementById('opname-preview-name');
        const previewSku = document.getElementById('opname-preview-sku');
        const previewLoc = document.getElementById('opname-preview-location');

        function updateOpnamePreview() {
            const option = itemSelect.options[itemSelect.selectedIndex];
            if (!option || !option.value) {
                sysEl.textContent = '-';
                diffEl.textContent = '-';
                diffEl.className = 'text-base font-black text-slate-500 tabular-nums font-mono';
                if (previewName) previewName.textContent = 'Pilih barang untuk preview';
                if (previewSku) previewSku.textContent = '#---';
                if (previewLoc) previewLoc.textContent = 'Rak: -';
                if (previewImg) previewImg.classList.add('hidden');
                if (previewSvg) previewSvg.classList.remove('hidden');
                return;
            }

            if (previewName) previewName.textContent = option.getAttribute('data-name') || 'Barang';
            if (previewSku) previewSku.textContent = '#' + (option.getAttribute('data-sku') || '---');
            if (previewLoc) previewLoc.textContent = 'Rak: ' + (option.getAttribute('data-location') || '-');
            const imgUrl = option.getAttribute('data-image');
            if (imgUrl && previewImg && previewSvg) {
                previewImg.src = imgUrl;
                previewImg.classList.remove('hidden');
                previewSvg.classList.add('hidden');
            } else if (previewImg && previewSvg) {
                previewImg.classList.add('hidden');
                previewSvg.classList.remove('hidden');
            }

            const sysStock = parseInt(option.getAttribute('data-stock') || '0', 10);
            const unitLabel = option.getAttribute('data-unit') || 'pcs';
            sysEl.textContent = sysStock + ' ' + unitLabel;

            const physVal = physicalInput.value;
            if (physVal === '') {
                diffEl.textContent = '-';
                diffEl.className = 'text-base font-black text-slate-500 tabular-nums font-mono';
                return;
            }

            const physStock = parseInt(physVal, 10);
            const diff = physStock - sysStock;

            if (diff > 0) {
                diffEl.textContent = '+' + diff;
                diffEl.className = 'text-base font-black text-emerald-600 tabular-nums font-mono';
            } else if (diff < 0) {
                diffEl.textContent = String(diff);
                diffEl.className = 'text-base font-black text-rose-600 tabular-nums font-mono';
            } else {
                diffEl.textContent = '0 (Cocok)';
                diffEl.className = 'text-base font-black text-teal-600 tabular-nums font-mono';
            }
        }

        if (itemSelect && physicalInput) {
            itemSelect.addEventListener('change', updateOpnamePreview);
            physicalInput.addEventListener('input', updateOpnamePreview);
            updateOpnamePreview();
        }
    });
</script>
@endsection
