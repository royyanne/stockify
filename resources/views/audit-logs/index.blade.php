@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- Breadcrumb & Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <nav class="flex items-center gap-2 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">
                <a href="{{ route('dashboard') }}" class="hover:text-indigo-600 transition">Beranda</a>
                <span>/</span>
                <span class="text-indigo-600 font-bold">Audit Log Master Data</span>
            </nav>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Riwayat Audit Perubahan Master Data</h1>
            <p class="text-sm text-slate-500 mt-1">
                Pantau setiap penambahan, perubahan harga/nama/stok minimum, dan penghapusan pada Barang Master serta Supplier.
            </p>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-4 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-1.5">
            <span class="text-xs font-bold text-slate-500 mr-1">Event:</span>
            @foreach (['' => 'Semua', 'created' => 'Dibuat', 'updated' => 'Diubah', 'deleted' => 'Dihapus'] as $evKey => $evLabel)
                <a href="{{ route('audit-logs.index', array_filter(['event' => $evKey, 'type' => $typeFilter])) }}"
                   class="px-3 py-1.5 rounded-lg text-xs font-bold transition {{ (string) $eventFilter === (string) $evKey ? 'bg-indigo-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    {{ $evLabel }}
                </a>
            @endforeach
        </div>

        <div class="flex flex-wrap items-center gap-1.5">
            <span class="text-xs font-bold text-slate-500 mr-1">Entitas:</span>
            @foreach (['' => 'Semua', 'item' => 'Barang Master', 'supplier' => 'Supplier'] as $tpKey => $tpLabel)
                <a href="{{ route('audit-logs.index', array_filter(['event' => $eventFilter, 'type' => $tpKey])) }}"
                   class="px-3 py-1.5 rounded-lg text-xs font-bold transition {{ (string) $typeFilter === (string) $tpKey ? 'bg-slate-900 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    {{ $tpLabel }}
                </a>
            @endforeach
        </div>
    </div>

    <!-- Audit Logs Table -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50/80 text-[11px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="py-3.5 px-5">Waktu & Pelaku</th>
                        <th class="py-3.5 px-4">Entitas</th>
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                        <th class="py-3.5 px-4">Nilai Lama</th>
                        <th class="py-3.5 px-5">Nilai Baru</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($logs as $log)
                        <tr class="hover:bg-slate-50/70 transition-colors align-top">
                            <td class="py-4 px-5 whitespace-nowrap">
                                <div class="text-xs font-bold text-slate-900">{{ $log->created_at?->translatedFormat('d M Y, H:i:s') }}</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">{{ $log->user?->name ?? 'Sistem' }}</div>
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="text-xs font-bold text-slate-800">{{ $log->modelLabel() }}</span>
                                <span class="block text-[11px] font-mono text-indigo-600">ID #{{ $log->auditable_id }}</span>
                            </td>
                            <td class="py-4 px-4 text-center">
                                @if ($log->event === 'created')
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Dibuat</span>
                                @elseif ($log->event === 'updated')
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">Diubah</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">Dihapus</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-xs">
                                @if ($log->old_values)
                                    <div class="space-y-1 bg-rose-50/50 border border-rose-100 rounded-xl p-2.5">
                                        @foreach ($log->old_values as $field => $val)
                                            <div><strong class="text-slate-700">{{ $field }}:</strong> <span class="text-rose-700">{{ is_array($val) ? json_encode($val) : ($val ?? '-') }}</span></div>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-slate-300 italic">—</span>
                                @endif
                            </td>
                            <td class="py-4 px-5 text-xs">
                                @if ($log->new_values)
                                    <div class="space-y-1 bg-emerald-50/50 border border-emerald-100 rounded-xl p-2.5">
                                        @foreach ($log->new_values as $field => $val)
                                            <div><strong class="text-slate-700">{{ $field }}:</strong> <span class="text-emerald-700 font-semibold">{{ is_array($val) ? json_encode($val) : ($val ?? '-') }}</span></div>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-slate-300 italic">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-sm text-slate-400">
                                Belum ada riwayat audit perubahan master data yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($logs->hasPages())
            <div class="p-5 border-t border-slate-100 bg-slate-50/50">
                {{ $logs->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
