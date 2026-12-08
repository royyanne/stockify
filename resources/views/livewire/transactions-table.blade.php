<div class="space-y-6">
    <!-- Summary Metrics (Livewire Reactive) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="bg-zinc-900 border border-zinc-800 rounded-xl p-5 shadow-lg shadow-black/20 flex items-center justify-between">
            <div>
                <div class="text-xs font-semibold uppercase tracking-wider text-zinc-400">Total Unit Masuk (Terfilter)</div>
                <div class="text-2xl sm:text-3xl font-bold text-emerald-400 mt-1 tabular-nums">+{{ number_format($totalInQty, 0, ',', '.') }} <span class="text-xs font-semibold text-zinc-400">Unit</span></div>
            </div>
            <div class="w-11 h-11 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 flex items-center justify-center font-bold text-lg">&darr;</div>
        </div>

        <div class="bg-zinc-900 border border-zinc-800 rounded-xl p-5 shadow-lg shadow-black/20 flex items-center justify-between">
            <div>
                <div class="text-xs font-semibold uppercase tracking-wider text-zinc-400">Total Unit Keluar (Terfilter)</div>
                <div class="text-2xl sm:text-3xl font-bold text-rose-400 mt-1 tabular-nums">-{{ number_format($totalOutQty, 0, ',', '.') }} <span class="text-xs font-semibold text-zinc-400">Unit</span></div>
            </div>
            <div class="w-11 h-11 rounded-xl bg-rose-500/15 border border-rose-500/30 text-rose-400 flex items-center justify-center font-bold text-lg">&uarr;</div>
        </div>
    </div>

    <!-- Filter & Search Card -->
    <div class="bg-zinc-900/90 rounded-xl border border-zinc-800 shadow-lg shadow-black/20 p-5 sm:p-6 space-y-4">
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

        <div class="flex items-center justify-between pt-3 border-t border-zinc-800 text-xs">
            <div class="flex items-center gap-2 text-zinc-400">
                <span>Menampilkan <strong class="text-white tabular-nums">{{ $transactions->total() }}</strong> baris log transaksi</span>
                <span wire:loading class="text-orange-400 font-semibold animate-pulse">&bull; Memuat...</span>
            </div>

            @if ($search !== '' || $type !== '' || $itemId !== '' || $startDate !== '' || $endDate !== '')
                <button type="button" wire:click="resetFilters"
                        class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-lg font-semibold text-zinc-200 bg-zinc-800 hover:bg-zinc-700 border border-zinc-700 transition">
                    Reset Filter
                </button>
            @endif
        </div>
    </div>

    <!-- Transactions Table Container -->
    <div class="bg-zinc-900/90 rounded-xl border border-zinc-800 shadow-lg shadow-black/20 overflow-hidden" wire:loading.class="opacity-60">
        <div wire:loading.delay.shortest class="p-4 space-y-2.5 border-b border-zinc-800/80">
            <div class="animate-pulse bg-zinc-800/70 rounded-lg h-10 w-full"></div>
            <div class="animate-pulse bg-zinc-800/70 rounded-lg h-10 w-full"></div>
            <div class="animate-pulse bg-zinc-800/70 rounded-lg h-10 w-full"></div>
            <div class="animate-pulse bg-zinc-800/70 rounded-lg h-10 w-full"></div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-zinc-300">
                <thead class="bg-zinc-950/70 text-xs font-semibold text-zinc-400 uppercase tracking-wider border-b border-zinc-800">
                    <tr>
                        <th class="py-4 px-4 w-12 text-center">No</th>
                        <th class="py-4 px-4 min-w-[130px]">ID Mutasi</th>
                        <th class="py-4 px-4 min-w-[150px]">Tanggal &amp; Jam</th>
                        <th class="py-4 px-5 min-w-[200px]">Barang Inventaris</th>
                        <th class="py-4 px-4 text-center min-w-[130px]">Jenis Transaksi</th>
                        <th class="py-4 px-4 text-center min-w-[110px]">Kuantitas</th>
                        <th class="py-4 px-4 min-w-[140px]">Petugas (User)</th>
                        <th class="py-4 px-5 min-w-[200px]">Catatan / Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800/80">
                    @forelse ($transactions as $index => $tx)
                        <tr wire:key="tx-row-{{ $tx->id }}" class="group hover:bg-zinc-800/50 transition-colors duration-150">
                            <td class="py-4 px-4 text-center text-xs font-mono font-semibold text-zinc-400 tabular-nums">
                                {{ $transactions->firstItem() + $index }}
                            </td>
                            <td class="py-4 px-4">
                                <span class="font-mono text-xs font-semibold text-orange-400 bg-orange-500/15 px-2.5 py-1 rounded-md border border-orange-500/30">
                                    #TX-{{ str_pad($tx->id, 5, '0', STR_PAD_LEFT) }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-xs text-zinc-400 whitespace-nowrap">
                                <div class="font-semibold text-white">{{ $tx->created_at->translatedFormat('d M Y') }}</div>
                                <div class="text-[11px] text-zinc-400 tabular-nums">{{ $tx->created_at->format('H:i:s') }} WIB</div>
                            </td>
                            <td class="py-4 px-5">
                                @if ($tx->item)
                                    <div class="flex items-center gap-3">
                                        @if ($tx->item->image_url)
                                            <img src="{{ $tx->item->image_url }}" alt="{{ $tx->item->name }}" class="w-9 h-9 rounded-lg object-cover bg-zinc-800 border border-zinc-700 group-hover:scale-105 transition-transform duration-200 shrink-0">
                                        @else
                                            <div class="w-9 h-9 rounded-lg bg-zinc-800 border border-zinc-700 flex items-center justify-center text-orange-400 group-hover:scale-105 transition-transform duration-200 shrink-0">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <a href="{{ route('items.show', $tx->item) }}" class="font-medium text-white hover:text-orange-400 transition block truncate">
                                                {{ $tx->item->name }}
                                            </a>
                                            <div class="text-[11px] text-zinc-400">
                                                {{ $tx->item->category?->name ?? '-' }} &bull; <span class="font-mono text-zinc-400">#{{ $tx->item->sku }}</span>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-rose-400 italic">Barang telah dihapus</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-center">
                                @if ($tx->type === 'in')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" /></svg>
                                        Stok Masuk
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-rose-500/15 text-rose-400 border border-rose-500/30">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                                        Stok Keluar
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-center tabular-nums">
                                <span class="text-sm font-bold {{ $tx->type === 'in' ? 'text-emerald-400' : 'text-rose-400' }}">
                                    {{ $tx->type === 'in' ? '+' : '-' }}{{ number_format($tx->quantity, 0, ',', '.') }}
                                </span>
                                <span class="text-[10px] text-zinc-400 block font-medium">{{ $tx->item?->unitLabel() ?? 'pcs' }}</span>
                            </td>
                            <td class="py-4 px-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-lg {{ $tx->user?->isAdmin() ? 'bg-orange-500/20 text-orange-400' : 'bg-zinc-800 text-zinc-200' }} flex items-center justify-center font-bold text-xs">
                                        {{ strtoupper(substr($tx->user?->name ?? 'U', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="text-xs font-semibold text-white">{{ $tx->user?->name ?? 'User Terhapus' }}</div>
                                        <div class="text-[10px] text-zinc-400 uppercase font-semibold">{{ $tx->user?->role ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-5 text-xs text-zinc-400">
                                @if ($tx->reason_code)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold uppercase tracking-wider bg-orange-500/15 text-orange-400 border border-orange-500/30 mb-1">
                                        {{ \App\Models\StockOpname::reasonLabel($tx->reason_code) }}
                                    </span>
                                @endif
                                @if ($tx->supplier)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-zinc-800 text-zinc-300 border border-zinc-700 mb-1">
                                        Supplier: {{ $tx->supplier->name }}
                                    </span>
                                @endif
                                @if ($tx->notes)
                                    <p class="truncate max-w-xs text-zinc-300" title="{{ $tx->notes }}">{{ $tx->notes }}</p>
                                @elseif (! $tx->reason_code && ! $tx->supplier)
                                    <span class="text-zinc-500 italic">- Tidak ada catatan -</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-0">
                                <x-empty-state accent="orange" variant="clipboard" title="Belum ada riwayat mutasi stok" description="Belum ada riwayat mutasi stok yang tercatat sesuai filter Anda." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($transactions->hasPages())
            <div class="p-5 border-t border-zinc-800 bg-zinc-950/50">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>
</div>
