<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStockOpnameRequest;
use App\Models\Item;
use App\Models\StockOpname;
use App\Models\StockTransaction;
use App\Services\StockMutationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StockOpnameController extends Controller
{
    /**
     * Display stock opname submissions (Staff sees own; Admin sees all for approval).
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        $statusFilter = $request->input('status');

        $query = StockOpname::with(['item.category', 'user', 'approver'])
            ->latest('id');

        if (! $user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        if (in_array($statusFilter, ['pending', 'approved', 'rejected'], true)) {
            $query->where('status', $statusFilter);
        }

        $opnames = $query->paginate(12)->withQueryString();

        // Accurate counts independent of status filter
        $baseStatsQuery = StockOpname::query();
        if (! $user->isAdmin()) {
            $baseStatsQuery->where('user_id', $user->id);
        }

        $pendingCount = (clone $baseStatsQuery)->where('status', 'pending')->count();
        $approvedCount = (clone $baseStatsQuery)->where('status', 'approved')->count();
        $rejectedCount = (clone $baseStatsQuery)->where('status', 'rejected')->count();

        $items = Item::with('category')->orderBy('name')->get();

        return view('opnames.index', [
            'opnames' => $opnames,
            'items' => $items,
            'statusFilter' => $statusFilter,
            'pendingCount' => $pendingCount,
            'approvedCount' => $approvedCount,
            'rejectedCount' => $rejectedCount,
        ]);
    }

    /**
     * Store a new stock opname submission (or direct stock adjustment for Admin).
     */
    public function store(StoreStockOpnameRequest $request, StockMutationService $stockMutationService): RedirectResponse
    {
        $validated = $request->validated();
        $user = Auth::user();

        if ($user->isAdmin() && $request->boolean('apply_adjustment')) {
            $result = DB::transaction(function () use ($validated, $user, $stockMutationService): array {
                $item = Item::lockForUpdate()->findOrFail($validated['item_id']);
                $systemStock = (int) $item->stock;
                $physicalStock = (int) $validated['physical_stock'];
                $difference = $physicalStock - $systemStock;

                $item->stock = $physicalStock;
                $item->save();

                $stockMutationService->syncBatchesForAdjustment($item, $difference);

                $opname = StockOpname::create([
                    'item_id' => $item->id,
                    'user_id' => $user->id,
                    'system_stock' => $systemStock,
                    'physical_stock' => $physicalStock,
                    'difference' => $difference,
                    'reason_code' => $validated['reason_code'],
                    'notes' => $validated['notes'],
                    'status' => 'approved',
                    'adjustment_type' => 'direct',
                    'approved_by' => $user->id,
                ]);

                if ($difference !== 0) {
                    StockTransaction::create([
                        'item_id' => $item->id,
                        'user_id' => $user->id,
                        'type' => $difference > 0 ? 'in' : 'out',
                        'quantity' => abs($difference),
                        'reason_code' => $validated['reason_code'],
                        'notes' => "Penyesuaian Stok Opname #{$opname->id}: {$validated['notes']}",
                    ]);
                }

                return ['item_name' => $item->name, 'new_stock' => $physicalStock];
            });

            return redirect()->route('opnames.index')
                ->with('success', "Penyesuaian stok {$result['item_name']} langsung diterapkan ({$result['new_stock']} unit) dan tercatat di Riwayat Stok.");
        }

        $item = Item::findOrFail($validated['item_id']);
        $systemStock = (int) $item->stock;
        $physicalStock = (int) $validated['physical_stock'];
        $difference = $physicalStock - $systemStock;

        StockOpname::create([
            'item_id' => $item->id,
            'user_id' => $user->id,
            'system_stock' => $systemStock,
            'physical_stock' => $physicalStock,
            'difference' => $difference,
            'reason_code' => $validated['reason_code'],
            'notes' => $validated['notes'],
            'status' => 'pending',
            'adjustment_type' => 'approval',
            'requires_admin_approval' => abs($difference) >= StockOpname::LARGE_DISCREPANCY_THRESHOLD,
        ]);

        return redirect()->route('opnames.index')
            ->with('success', "Pengajuan Stock Opname untuk {$item->name} berhasil dikirim dan menunggu persetujuan Admin.");
    }

    /**
     * Approve a pending stock opname (Admin only) and adjust item stock & audit trail.
     */
    public function approve(StockOpname $opname, StockMutationService $stockMutationService): RedirectResponse
    {
        $result = DB::transaction(function () use ($opname, $stockMutationService): array {
            $lockedOpname = StockOpname::lockForUpdate()->findOrFail($opname->id);

            if ($lockedOpname->status !== 'pending') {
                return ['ok' => false, 'message' => 'Pengajuan stock opname ini sudah diproses sebelumnya.'];
            }

            $item = Item::lockForUpdate()->findOrFail($lockedOpname->item_id);
            $previousStock = (int) $item->stock;
            $newStock = (int) $lockedOpname->physical_stock;
            $actualDiff = $newStock - $previousStock;

            $item->stock = $newStock;
            $item->save();

            $stockMutationService->syncBatchesForAdjustment($item, $actualDiff);

            $lockedOpname->update([
                'status' => 'approved',
                'approved_by' => Auth::id(),
            ]);

            if ($actualDiff !== 0) {
                $notePrefix = "Penyesuaian Stock Opname #{$lockedOpname->id}";
                $fullNote = $lockedOpname->notes
                    ? "{$notePrefix}: {$lockedOpname->notes}"
                    : "{$notePrefix} (Sistem: {$previousStock} -> Fisik: {$newStock})";

                StockTransaction::create([
                    'item_id' => $item->id,
                    'user_id' => Auth::id(),
                    'type' => $actualDiff > 0 ? 'in' : 'out',
                    'quantity' => abs($actualDiff),
                    'reason_code' => $lockedOpname->reason_code,
                    'notes' => $fullNote,
                ]);
            }

            return ['ok' => true, 'item_name' => $item->name, 'new_stock' => $newStock];
        });

        if (! $result['ok']) {
            return redirect()->route('opnames.index')->with('error', $result['message']);
        }

        return redirect()->route('opnames.index')
            ->with('success', "Stock Opname disetujui! Stok {$result['item_name']} kini diperbarui menjadi {$result['new_stock']} unit.");
    }

    /**
     * Reject a pending stock opname (Admin only).
     */
    public function reject(StockOpname $opname): RedirectResponse
    {
        if ($opname->status !== 'pending') {
            return redirect()->route('opnames.index')
                ->with('error', 'Pengajuan stock opname ini sudah diproses sebelumnya.');
        }

        $opname->update([
            'status' => 'rejected',
            'approved_by' => Auth::id(),
        ]);

        return redirect()->route('opnames.index')
            ->with('success', 'Pengajuan Stock Opname telah ditolak. Stok sistem tidak berubah.');
    }

    /**
     * Export stock opname results as CSV (Admin only).
     */
    public function export(Request $request): StreamedResponse
    {
        $statusFilter = $request->query('status');
        $query = StockOpname::with(['item', 'user', 'approver'])->latest('id');

        if (in_array($statusFilter, ['pending', 'approved', 'rejected'], true)) {
            $query->where('status', $statusFilter);
        }

        $opnames = $query->get();
        $fileName = 'laporan-stock-opname-'.now()->format('Y-m-d_His').'.csv';

        return response()->streamDownload(function () use ($opnames): void {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'No',
                'Tanggal & Waktu',
                'Petugas Pencatat',
                'SKU',
                'Nama Barang',
                'Stok Sistem',
                'Stok Fisik',
                'Selisih',
                'Alasan Audit',
                'Catatan',
                'Status',
                'Diproses Oleh',
            ]);

            foreach ($opnames as $index => $opname) {
                fputcsv($handle, [
                    $index + 1,
                    $opname->created_at->format('Y-m-d H:i:s'),
                    $opname->user?->name ?? '-',
                    $opname->item?->sku ?? '-',
                    $opname->item?->name ?? 'Barang Dihapus',
                    $opname->system_stock,
                    $opname->physical_stock,
                    $opname->difference,
                    StockOpname::reasonLabel($opname->reason_code) ?? '-',
                    $opname->notes ?? '-',
                    ucfirst($opname->status),
                    $opname->approver?->name ?? '-',
                ]);
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Display a clean printable report of stock opname results.
     */
    public function printReport(Request $request): View
    {
        $user = Auth::user();
        $statusFilter = $request->query('status');

        $query = StockOpname::with(['item', 'user', 'approver'])->latest('id');
        if (! $user->isAdmin()) {
            $query->where('user_id', $user->id);
        }
        if (in_array($statusFilter, ['pending', 'approved', 'rejected'], true)) {
            $query->where('status', $statusFilter);
        }

        return view('opnames.print', [
            'opnames' => $query->get(),
            'statusFilter' => $statusFilter,
        ]);
    }
}
