<div class="space-y-6">
    <!-- Summary Metrics (Livewire Reactive) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="saas-card p-5 flex items-center justify-between">
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Unit Masuk (Terfilter)</div>
                <div class="text-2xl sm:text-3xl font-black text-emerald-600 mt-1 tabular-nums">+{{ number_format($totalInQty, 0, ',', '.') }} <span class="text-xs font-bold text-slate-400">Unit</span></div>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-teal-500 to-emerald-600 text-white shadow-sm shadow-teal-500/20 flex items-center justify-center font-black text-lg">&darr;</div>
        </div>

        <div class="saas-card p-5 flex items-center justify-between">
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Unit Keluar (Terfilter)</div>
                <div class="text-2xl sm:text-3xl font-black text-rose-600 mt-1 tabular-nums">-{{ number_format($totalOutQty, 0, ',', '.') }} <span class="text-xs font-bold text-slate-400">Unit</span></div>
            </div>
            <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-rose-500 to-pink-600 text-white shadow-sm shadow-rose-500/20 flex items-center justify-center font-black text-lg">&uarr;</div>
        </div>
    </div>

    <!-- Filter & Search Card -->
    <div class="saas-card p-5 sm:p-6 space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3.5">
            <div class="lg:col-span-4">
                <label for="tx-search" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">Cari Log / Catatan</label>
                <input type="text" wire:model.live.debounce.250ms="search" id="tx-search"
                       placeholder="Cari barang, petugas, atau catatan..."
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-800 focus:outline-none focus:border-indigo-500 focus:bg-white transition">
            </div>

            <div class="lg:col-span-2">
                <label for="tx-type" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">Jenis Mutasi</label>
                <select wire:model.live="type" id="tx-type"
                        class="w-full py-2.5 px-3 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-800 focus:outline-none focus:border-indigo-500 focus:bg-white transition">
                    <option value="">Semua Jenis</option>
                    <option value="in">Stok Masuk (+)</option>
                    <option value="out">Stok Keluar (-)</option>
                </select>
            </div>

            <div class="lg:col-span-3">
                <label for="tx-item" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">Filter Barang</label>
                <select wire:model.live="itemId" id="tx-item"
                        class="w-full py-2.5 px-3 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-800 focus:outline-none focus:border-indigo-500 focus:bg-white transition">
                    <option value="">Semua Barang</option>
                    @foreach ($items as $item)
                        <option value="{{ $item->id }}" wire:key="tx-item-opt-{{ $item->id }}">
                            {{ $item->name }} (Sisa: {{ $item->stock }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-3 grid grid-cols-2 gap-2">
                <div>
                    <label for="tx-start" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">Dari Tanggal</label>
                    <input type="date" wire:model.live="startDate" id="tx-start" class="w-full py-2 px-2.5 rounded-xl border border-slate-200 bg-slate-50/70 text-xs text-slate-800 focus:outline-none focus:border-indigo-500 focus:bg-white transition">
                </div>
                <div>
                    <label for="tx-end" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">Sampai Tanggal</label>
                    <input type="date" wire:model.live="endDate" id="tx-end" class="w-full py-2 px-2.5 rounded-xl border border-slate-200 bg-slate-50/70 text-xs text-slate-800 focus:outline-none focus:border-indigo-500 focus:bg-white transition">
                </div>
            </div>
        </div>

        <div class="flex items-center justify-between pt-3 border-t border-slate-100 text-xs">
            <div class="flex items-center gap-2 text-slate-500">
                <span>Menampilkan <strong class="text-slate-800">{{ $transactions->total() }}</strong> baris log transaksi</span>
                <span wire:loading class="text-indigo-600 font-bold animate-pulse">&bull; Memuat...</span>
            </div>

            @if ($search !== '' || $type !== '' || $itemId !== '' || $startDate !== '' || $endDate !== '')
                <button type="button" wire:click="resetFilters"
                        class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-xl font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">
                    Reset Filter
                </button>
            @endif
        </div>
    </div>

    <!-- Transactions Table Container -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden" wire:loading.class="opacity-60">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50/80 text-[11px] font-extrabold text-slate-400 uppercase tracking-wider border-b border-slate-200/80">
                    <tr>
                        <th class="py-4 px-4 w-12 text-center">No</th>
                        <th class="py-4 px-4 min-w-[130px]">ID Mutasi</th>
                        <th class="py-4 px-4 min-w-[150px]">Tanggal & Jam</th>
                        <th class="py-4 px-5 min-w-[200px]">Barang Inventaris</th>
                        <th class="py-4 px-4 text-center min-w-[130px]">Jenis Transaksi</th>
                        <th class="py-4 px-4 text-center min-w-[110px]">Kuantitas</th>
                        <th class="py-4 px-4 min-w-[140px]">Petugas (User)</th>
                        <th class="py-4 px-5 min-w-[200px]">Catatan / Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($transactions as $index => $tx)
                        <tr wire:key="tx-row-{{ $tx->id }}" class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-4 px-4 text-center text-xs font-mono font-bold text-slate-400">
                                {{ $transactions->firstItem() + $index }}
                            </td>
                            <td class="py-4 px-4">
                                <span class="font-mono text-xs font-bold text-indigo-700 bg-indigo-50 px-2.5 py-1 rounded-lg border border-indigo-100">
                                    #TX-{{ str_pad($tx->id, 5, '0', STR_PAD_LEFT) }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-xs text-slate-600 whitespace-nowrap">
                                <div class="font-bold text-slate-900">{{ $tx->created_at->translatedFormat('d M Y') }}</div>
                                <div class="text-[11px] text-slate-400">{{ $tx->created_at->format('H:i:s') }} WIB</div>
                            </td>
                            <td class="py-4 px-5">
                                @if ($tx->item)
                                    <div class="flex items-center gap-3">
                                        @if ($tx->item->image_url)
                                            <img src="{{ $tx->item->image_url }}" alt="{{ $tx->item->name }}" class="w-9 h-9 rounded-lg object-cover border border-slate-200 shadow-xs shrink-0">
                                        @else
                                            <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-emerald-50 to-slate-100 border border-emerald-200/70 flex items-center justify-center text-teal-600 shrink-0">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <a href="{{ route('items.show', $tx->item) }}" class="font-bold text-slate-900 hover:text-teal-600 transition block truncate">
                                                {{ $tx->item->name }}
                                            </a>
                                            <div class="text-[11px] text-slate-400">
                                                {{ $tx->item->category?->name ?? '-' }} &bull; <span class="font-mono text-slate-500">#{{ $tx->item->sku }}</span>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-rose-500 italic">Barang telah dihapus</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-center">
                                @if ($tx->type === 'in')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black bg-emerald-50 text-emerald-700 border border-emerald-200 shadow-2xs">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" /></svg>
                                        Stok Masuk
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black bg-rose-50 text-rose-700 border border-rose-200 shadow-2xs">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                                        Stok Keluar
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-center tabular-nums">
                                <span class="text-sm font-black {{ $tx->type === 'in' ? 'text-emerald-700' : 'text-rose-700' }}">
                                    {{ $tx->type === 'in' ? '+' : '-' }}{{ number_format($tx->quantity, 0, ',', '.') }}
                                </span>
                                <span class="text-[10px] text-slate-400 block font-medium">Unit</span>
                            </td>
                            <td class="py-4 px-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-lg {{ $tx->user?->isAdmin() ? 'bg-indigo-100 text-indigo-700' : 'bg-emerald-100 text-emerald-700' }} flex items-center justify-center font-bold text-xs">
                                        {{ strtoupper(substr($tx->user?->name ?? 'U', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="text-xs font-bold text-slate-800">{{ $tx->user?->name ?? 'User Terhapus' }}</div>
                                        <div class="text-[10px] text-slate-400 uppercase font-semibold">{{ $tx->user?->role ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-5 text-xs text-slate-600">
                                @if ($tx->reason_code)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase tracking-wider bg-indigo-50 text-indigo-700 border border-indigo-200 mb-1">
                                        {{ \App\Models\StockOpname::reasonLabel($tx->reason_code) }}
                                    </span>
                                @endif
                                @if ($tx->supplier)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-extrabold bg-blue-50 text-blue-700 border border-blue-200 mb-1">
                                        Supplier: {{ $tx->supplier->name }}
                                    </span>
                                @endif
                                @if ($tx->notes)
                                    <p class="truncate max-w-xs" title="{{ $tx->notes }}">{{ $tx->notes }}</p>
                                @elseif (! $tx->reason_code && ! $tx->supplier)
                                    <span class="text-slate-300 italic">- Tidak ada catatan -</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-0">
                                <x-empty-state :accent="auth()->user()->isAdmin() ? 'indigo' : 'teal'" variant="clipboard" title="Belum ada riwayat mutasi stok" description="Belum ada riwayat mutasi stok yang tercatat sesuai filter Anda." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($transactions->hasPages())
            <div class="p-5 border-t border-slate-100 bg-slate-50/50">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>
</div>
