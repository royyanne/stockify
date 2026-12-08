@extends('layouts.app')

@section('content')
@php
    $isStaff = auth()->user() && ! auth()->user()->isAdmin();
@endphp
<div class="max-w-6xl mx-auto space-y-6">

    <!-- Breadcrumb & Header -->
    <div class="animate-fade-in-up flex items-center justify-between gap-4">
        <div>
            <nav class="flex items-center gap-2 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">
                <a href="{{ route('dashboard') }}" class="hover:text-teal-600 transition">Beranda</a>
                <span>/</span>
                <a href="{{ route('transactions.index') }}" class="hover:text-teal-600 transition">Riwayat Stok</a>
                <span>/</span>
                <span class="{{ $isStaff ? 'text-teal-600' : 'text-indigo-600' }} font-bold">Catat Mutasi</span>
            </nav>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Catat Transaksi Mutasi Stok</h1>
            <p class="text-sm text-slate-500 mt-1">
                Tambahkan stok masuk dari supplier atau kurangi stok keluar untuk penjualan/distribusi.
            </p>
        </div>
        <a href="{{ route('transactions.index') }}"
           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 shadow-2xs active:scale-[0.98] transition shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Riwayat Log</span>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left 8 Cols: Tactile Transaction Form -->
        <div class="lg:col-span-8 animate-fade-in-up stagger-1 saas-card p-6 sm:p-8 relative overflow-hidden">
            <form action="{{ route('transactions.store') }}" method="POST" id="transaction-form" class="space-y-6">
                @csrf

                <!-- Form Errors -->
                @if ($errors->any())
                    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                        <div class="flex items-center gap-2 font-bold mb-1">
                            <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <span>Terdapat kesalahan pada input transaksi:</span>
                        </div>
                        <ul class="list-disc list-inside text-xs space-y-0.5 text-rose-700">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- 1. Pilihan Barang -->
                <div>
                    <label for="item_id" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-2">
                        Pilih Barang Inventaris <span class="text-rose-500">*</span>
                    </label>
                    <select name="item_id"
                            id="item_id"
                            required
                            class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/70 text-sm text-slate-900 transition-all">
                        <option value="">-- Pilih Barang --</option>
                        @foreach ($items as $item)
                            <option value="{{ $item->id }}"
                                    data-name="{{ $item->name }}"
                                    data-sku="{{ $item->sku }}"
                                    data-category="{{ $item->category?->name ?? '-' }}"
                                    data-location="{{ $item->storage_location ?? 'Gudang Utama' }}"
                                    data-image="{{ $item->image_url ?? '' }}"
                                    data-stock="{{ $item->stock }}"
                                    data-unit="{{ $item->unitLabel() }}"
                                    data-min-stock="{{ $item->min_stock ?? 5 }}"
                                    data-price="{{ (float) $item->price }}"
                                    {{ (string) old('item_id', $selectedItem?->id) === (string) $item->id ? 'selected' : '' }}>
                                [{{ $item->sku }}] {{ $item->name }} (Stok: {{ $item->stock }} {{ $item->unitLabel() }}) — {{ $item->category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('item_id')
                        <p class="mt-2 text-xs font-bold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- 2. Jenis Transaksi: Radio Buttons (Masuk vs Keluar) -->
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-2.5">
                        Jenis Mutasi Stok <span class="text-rose-500">*</span>
                    </label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Masuk (In) -->
                        <label class="relative flex flex-col p-4 rounded-2xl border-2 cursor-pointer transition-all bg-zinc-950/60 border-zinc-800 hover:border-zinc-700 has-checked:border-emerald-500 has-checked:bg-emerald-500/10">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-9 h-9 rounded-xl bg-emerald-500/15 text-emerald-400 border border-emerald-500/30 flex items-center justify-center font-bold text-sm">
                                        &darr;
                                    </span>
                                    <div>
                                        <span class="text-sm font-extrabold text-white block">Stok Masuk (+)</span>
                                        <span class="text-[11px] text-zinc-400">Penerimaan dari supplier / restok</span>
                                    </div>
                                </div>
                                <input type="radio" name="type" value="in" {{ old('type', $defaultType) === 'in' ? 'checked' : '' }} class="w-4 h-4 text-emerald-500 focus:ring-emerald-500 bg-zinc-950 border-zinc-700">
                            </div>
                        </label>

                        <!-- Keluar (Out) -->
                        <label class="relative flex flex-col p-4 rounded-2xl border-2 cursor-pointer transition-all bg-zinc-950/60 border-zinc-800 hover:border-zinc-700 has-checked:border-rose-500 has-checked:bg-rose-500/10">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-9 h-9 rounded-xl bg-rose-500/15 text-rose-400 border border-rose-500/30 flex items-center justify-center font-bold text-sm">
                                        &uarr;
                                    </span>
                                    <div>
                                        <span class="text-sm font-extrabold text-white block">Stok Keluar (-)</span>
                                        <span class="text-[11px] text-zinc-400">Pengiriman, penjualan, atau sampel</span>
                                    </div>
                                </div>
                                <input type="radio" name="type" value="out" {{ old('type', $defaultType) === 'out' ? 'checked' : '' }} class="w-4 h-4 text-rose-500 focus:ring-rose-500 bg-zinc-950 border-zinc-700">
                            </div>
                        </label>
                    </div>
                </div>

                <!-- 2b. Supplier (Opsional untuk Stok Masuk) -->
                <div>
                    <label for="supplier_id" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-2">
                        Supplier / Pemasok <span class="text-slate-400 font-normal">(Opsional, khusus Stok Masuk)</span>
                    </label>
                    <select name="supplier_id" id="supplier_id"
                            class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/70 text-sm text-slate-900 transition-all">
                        <option value="">-- Tidak Ada / Internal --</option>
                        @foreach ($suppliers as $sup)
                            <option value="{{ $sup->id }}" {{ (string) old('supplier_id') === (string) $sup->id ? 'selected' : '' }}>
                                {{ $sup->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- 2c. Batch / Lot & Tanggal Kedaluwarsa (Opsional untuk Stok Masuk) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="batch_number" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-2">
                            Nomor Batch / Lot <span class="text-slate-400 font-normal">(Opsional)</span>
                        </label>
                        <input type="text" name="batch_number" id="batch_number" value="{{ old('batch_number') }}"
                               placeholder="Contoh: LOT-2026-A1"
                               class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/70 text-sm font-mono text-slate-900 transition-all">
                    </div>
                    <div>
                        <label for="expired_at" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-2">
                            Tanggal Kedaluwarsa <span class="text-slate-400 font-normal">(Opsional)</span>
                        </label>
                        <input type="date" name="expired_at" id="expired_at" value="{{ old('expired_at') }}"
                               class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/70 text-sm text-slate-900 transition-all">
                    </div>
                </div>

                <!-- 2d. Kode Alasan Mutasi (Opsional) -->
                <div>
                    <label for="reason_code" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-2">
                        Kode / Jenis Alasan <span class="text-slate-400 font-normal">(Opsional)</span>
                    </label>
                    <select name="reason_code" id="reason_code"
                            class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/70 text-sm text-slate-900 transition-all">
                        <option value="">-- Mutasi Normal (Penjualan / Pembelian) --</option>
                        @foreach (\App\Models\StockOpname::REASON_CODES as $code => $label)
                            <option value="{{ $code }}" {{ old('reason_code') === $code ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- 3. Kuantitas -->
                <div>
                    <label for="quantity" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-2">
                        Jumlah Kuantitas (Unit) <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="number"
                               name="quantity"
                               id="quantity"
                               value="{{ old('quantity', 1) }}"
                               min="1"
                               step="1"
                               required
                               class="w-full px-4 py-3 pr-16 rounded-2xl border border-slate-200 bg-slate-50/70 text-sm text-slate-900 font-bold tabular-nums transition-all">
                        <div id="quantity-unit-suffix" class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-xs font-bold text-slate-400">
                            {{ $selectedItem?->unitLabel() ?? 'pcs' }}
                        </div>
                    </div>
                    @error('quantity')
                        <p class="mt-2 text-xs font-bold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- 4. Catatan Transaksi -->
                <div>
                    <label for="notes" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-2">
                        Catatan / Alasan Mutasi <span class="text-slate-400 font-normal lowercase">(opsional)</span>
                    </label>
                    <textarea name="notes"
                              id="notes"
                              rows="3"
                              placeholder="Contoh: Pengiriman barang ke cabang Bandung / Surat Jalan #SJ-2026-08..."
                              class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/70 text-sm text-slate-900 placeholder-slate-400 transition-all">{{ old('notes') }}</textarea>
                    @error('notes')
                        <p class="mt-2 text-xs font-bold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Buttons -->
                <div class="flex items-center justify-between pt-6 border-t border-slate-100">
                    <a href="{{ route('transactions.index') }}"
                       class="px-5 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:text-slate-900 hover:bg-slate-100 active:scale-[0.98] transition">
                        Batal
                    </a>

                    <button type="submit"
                            class="btn-shimmer inline-flex items-center gap-2 px-6 py-3 rounded-xl text-xs font-bold text-zinc-950 bg-orange-500 hover:bg-orange-600 shadow-lg shadow-orange-500/20 active:scale-[0.98] transition-all cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>Simpan &amp; Mutasikan Stok</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Right 4 Cols: Live Product & Stock Preview Panel -->
        <div class="lg:col-span-4 animate-fade-in-up stagger-2 saas-card p-6 sticky top-24 space-y-5">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-extrabold uppercase tracking-wider text-orange-400">Live Product &amp; Stock Preview</span>
                <span class="w-2 h-2 rounded-full bg-orange-500 animate-pulse"></span>
            </div>

            <!-- Product Photo / SVG Package Placeholder -->
            <div class="rounded-2xl bg-zinc-950/80 border border-zinc-800 p-4 flex flex-col items-center text-center">
                <img id="preview-item-img" src="" alt="Preview Barang" class="hidden w-24 h-24 rounded-2xl object-cover border border-zinc-700 shadow-sm mb-3">
                <div id="preview-item-svg" class="w-24 h-24 rounded-2xl bg-zinc-900 border border-orange-500/30 flex items-center justify-center text-orange-400 shadow-xs mb-3">
                    <svg class="w-11 h-11" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>

                <h3 id="preview-item-name" class="text-sm font-extrabold text-white">Pilih Barang di Form</h3>
                <p id="preview-item-meta" class="text-xs text-zinc-400 mt-0.5">Kategori &bull; Lokasi Rak</p>

                <!-- Decorative Barcode + SKU -->
                <div class="mt-3 px-3 py-2 rounded-xl bg-zinc-900 border border-zinc-800 w-full flex items-center justify-between">
                    <svg class="w-16 h-5 text-zinc-300" viewBox="0 0 64 20" fill="currentColor" aria-hidden="true">
                        <rect x="2" y="2" width="2" height="16" /><rect x="6" y="2" width="1" height="16" /><rect x="9" y="2" width="3" height="16" /><rect x="14" y="2" width="1" height="16" /><rect x="17" y="2" width="2" height="16" /><rect x="22" y="2" width="4" height="16" /><rect x="28" y="2" width="1" height="16" /><rect x="31" y="2" width="2" height="16" /><rect x="36" y="2" width="3" height="16" /><rect x="41" y="2" width="1" height="16" /><rect x="44" y="2" width="2" height="16" /><rect x="49" y="2" width="3" height="16" /><rect x="54" y="2" width="2" height="16" /><rect x="58" y="2" width="4" height="16" />
                    </svg>
                    <span id="preview-item-sku" class="text-xs font-mono font-bold text-orange-400">#---</span>
                </div>
            </div>

            <!-- Real-time Stock Calculation Simulation -->
            <div class="p-4 rounded-2xl bg-zinc-950/80 border border-zinc-800 space-y-2.5">
                <div class="flex items-center justify-between text-xs text-zinc-400">
                    <span>Stok Fisik Saat Ini:</span>
                    <strong id="preview-current-stock" class="text-white font-bold tabular-nums">0 Unit</strong>
                </div>
                <div class="flex items-center justify-between text-xs text-zinc-400">
                    <span>Simulasi Perubahan:</span>
                    <strong id="preview-change" class="font-bold text-emerald-400 tabular-nums">+1 Unit</strong>
                </div>
                <div class="flex items-center justify-between text-sm pt-2.5 border-t border-zinc-800">
                    <span class="font-extrabold text-zinc-200">Estimasi Stok Akhir:</span>
                    <strong id="preview-final-stock" class="text-base font-black text-emerald-400 tabular-nums">1 Unit</strong>
                </div>
            </div>
        </div>

    </div>

</div>

@push('scripts')
<script>
    const itemSelect = document.getElementById('item_id');
    const quantityInput = document.getElementById('quantity');
    const typeRadios = document.querySelectorAll('input[name="type"]');
    const previewCurrentStock = document.getElementById('preview-current-stock');
    const previewChange = document.getElementById('preview-change');
    const previewFinalStock = document.getElementById('preview-final-stock');
    const previewItemName = document.getElementById('preview-item-name');
    const previewItemMeta = document.getElementById('preview-item-meta');
    const previewItemSku = document.getElementById('preview-item-sku');
    const previewItemImg = document.getElementById('preview-item-img');
    const previewItemSvg = document.getElementById('preview-item-svg');
    const quantityUnitSuffix = document.getElementById('quantity-unit-suffix');

    function updateStockPreview() {
        const selectedOption = itemSelect.options[itemSelect.selectedIndex];
        const hasItem = selectedOption && selectedOption.value !== '';
        const currentStock = hasItem ? (parseInt(selectedOption.getAttribute('data-stock')) || 0) : 0;
        const unitLabel = hasItem ? (selectedOption.getAttribute('data-unit') || 'pcs') : 'pcs';
        const qty = parseInt(quantityInput.value) || 0;
        let selectedType = 'in';
        typeRadios.forEach(r => { if (r.checked) selectedType = r.value; });
        if (quantityUnitSuffix) {
            quantityUnitSuffix.textContent = unitLabel;
        }

        if (hasItem) {
            previewItemName.textContent = selectedOption.getAttribute('data-name') || 'Barang';
            previewItemMeta.textContent = `${selectedOption.getAttribute('data-category') || '-'} • Rak: ${selectedOption.getAttribute('data-location') || '-'}`;
            previewItemSku.textContent = `#${selectedOption.getAttribute('data-sku') || '---'}`;
            const imgUrl = selectedOption.getAttribute('data-image');
            if (imgUrl) {
                previewItemImg.src = imgUrl;
                previewItemImg.classList.remove('hidden');
                previewItemSvg.classList.add('hidden');
            } else {
                previewItemImg.classList.add('hidden');
                previewItemSvg.classList.remove('hidden');
            }
        } else {
            previewItemName.textContent = 'Pilih Barang di Form';
            previewItemMeta.textContent = 'Kategori • Lokasi Rak';
            previewItemSku.textContent = '#---';
            previewItemImg.classList.add('hidden');
            previewItemSvg.classList.remove('hidden');
        }

        previewCurrentStock.textContent = currentStock.toLocaleString('id-ID') + ' ' + unitLabel;

        if (selectedType === 'in') {
            previewChange.textContent = '+' + qty.toLocaleString('id-ID') + ' ' + unitLabel;
            previewChange.className = 'font-bold text-emerald-600 tabular-nums';
            const finalStock = currentStock + qty;
            previewFinalStock.textContent = finalStock.toLocaleString('id-ID') + ' ' + unitLabel;
            previewFinalStock.className = 'text-base font-black text-emerald-700 tabular-nums';
        } else {
            previewChange.textContent = '-' + qty.toLocaleString('id-ID') + ' ' + unitLabel;
            previewChange.className = 'font-bold text-rose-600 tabular-nums';
            const finalStock = currentStock - qty;
            previewFinalStock.textContent = finalStock.toLocaleString('id-ID') + ' ' + unitLabel;
            if (finalStock < 0) {
                previewFinalStock.className = 'text-base font-black text-rose-600 tabular-nums';
            } else {
                previewFinalStock.className = 'text-base font-black text-amber-600 tabular-nums';
            }
        }
    }

    if (itemSelect && quantityInput) {
        itemSelect.addEventListener('change', updateStockPreview);
        quantityInput.addEventListener('input', updateStockPreview);
        typeRadios.forEach(r => r.addEventListener('change', updateStockPreview));
        updateStockPreview();
    }
</script>
@endpush
@endsection
