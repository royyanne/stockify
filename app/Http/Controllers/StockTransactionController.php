<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStockTransactionRequest;
use App\Models\Item;
use App\Models\StockOpname;
use App\Models\StockTransaction;
use App\Models\Supplier;
use App\Services\StockMutationService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StockTransactionController extends Controller
{
    /**
     * Display a listing of stock transactions.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        $query = StockTransaction::with(['item.category', 'user', 'supplier'])->latest('id');

        // Role-based visibility scoping
        if (! $user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        // Filter by Type (in / out)
        if ($request->filled('type')) {
            $query->type($request->query('type'));
        }

        // Filter by Item
        if ($request->filled('item_id')) {
            $query->where('item_id', (int) $request->query('item_id'));
        }

        // Search by Item Name, Notes, or User Name
        if ($request->filled('search')) {
            $term = trim($request->query('search'));
            $query->where(function ($q) use ($term) {
                $q->whereHas('item', fn ($iq) => $iq->where('name', 'like', "%{$term}%"))
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$term}%"))
                    ->orWhere('notes', 'like', "%{$term}%");
            });
        }

        // Date range filters
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->query('start_date'));
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->query('end_date'));
        }

        // Calculate summary metrics on scoped query
        $totalInQty = (clone $query)->where('type', 'in')->sum('quantity');
        $totalOutQty = (clone $query)->where('type', 'out')->sum('quantity');

        $transactions = $query->paginate(15)->withQueryString();
        $items = Item::with('category')->orderBy('name')->get();

        return view('transactions.index', [
            'transactions' => $transactions,
            'items' => $items,
            'totalInQty' => (int) $totalInQty,
            'totalOutQty' => (int) $totalOutQty,
            'selectedType' => $request->query('type'),
            'selectedItemId' => $request->query('item_id'),
            'searchTerm' => $request->query('search'),
            'startDate' => $request->query('start_date'),
            'endDate' => $request->query('end_date'),
            'preselectedItem' => $request->query('item') ? Item::find($request->query('item')) : null,
            'preselectedType' => $request->query('preset_type', 'in'),
        ]);
    }

    /**
     * Show the form for creating a new stock transaction.
     */
    public function create(Request $request): View
    {
        $items = Item::with('category')->orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();
        $selectedItem = $request->query('item_id') ? Item::find($request->query('item_id')) : null;
        $defaultType = $request->query('type', 'in');

        return view('transactions.create', [
            'items' => $items,
            'suppliers' => $suppliers,
            'selectedItem' => $selectedItem,
            'defaultType' => in_array($defaultType, ['in', 'out'], true) ? $defaultType : 'in',
        ]);
    }

    /**
     * Store a newly created stock transaction and adjust physical stock.
     */
    public function store(StoreStockTransactionRequest $request, StockMutationService $stockMutationService): RedirectResponse
    {
        $validated = $request->validated();
        $type = $validated['type'];
        $quantity = (int) $validated['quantity'];

        try {
            $result = $stockMutationService->mutate(
                itemId: (int) $validated['item_id'],
                type: $type,
                quantity: $quantity,
                userId: (int) Auth::id(),
                supplierId: isset($validated['supplier_id']) ? (int) $validated['supplier_id'] : null,
                reasonCode: $validated['reason_code'] ?? null,
                notes: $validated['notes'] ?? null,
                batchNumber: $validated['batch_number'] ?? null,
                expiredAt: $validated['expired_at'] ?? null,
            );

            $typeLabel = $type === 'in' ? 'Stok Masuk (+)' : 'Stok Keluar (-)';

            return redirect()
                ->route('transactions.index')
                ->with('success', "Transaksi {$typeLabel} sebanyak {$quantity} unit untuk '{$result['item']->name}' berhasil dicatat! Sisa stok: {$result['item']->stock} unit.");
        } catch (\InvalidArgumentException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Terjadi kesalahan sistem saat memproses transaksi stok: '.$e->getMessage());
        }
    }

    /**
     * Export stock transactions to native CSV (Admin only).
     */
    public function export(Request $request): StreamedResponse
    {
        $filename = 'stockify-riwayat-transaksi-'.date('Ymd-His').'.csv';

        $query = $this->buildFilteredQuery($request);

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($query) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM for Microsoft Excel compatibility
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            // CSV Header Row
            fputcsv($handle, [
                'ID Transaksi',
                'Tanggal & Waktu',
                'Kode SKU',
                'Nama Barang',
                'Kategori',
                'Petugas (User)',
                'Supplier',
                'Jenis Transaksi',
                'Jumlah (Unit)',
                'Alasan Mutasi',
                'Catatan / Keterangan',
            ]);

            $query->chunk(100, function ($transactions) use ($handle) {
                foreach ($transactions as $tx) {
                    fputcsv($handle, [
                        '#TX-'.str_pad($tx->id, 5, '0', STR_PAD_LEFT),
                        $tx->created_at->format('Y-m-d H:i:s'),
                        '#ITM-'.str_pad($tx->item_id, 4, '0', STR_PAD_LEFT),
                        $tx->item?->name ?? 'Barang Dihapus',
                        $tx->item?->category?->name ?? '-',
                        $tx->user?->name ?? 'User Terhapus',
                        $tx->supplier?->name ?? '-',
                        $tx->type === 'in' ? 'MASUK' : 'KELUAR',
                        $tx->quantity,
                        StockOpname::reasonLabel($tx->reason_code) ?? '-',
                        $tx->notes ?? '-',
                    ]);
                }
            });

            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Display a clean printable view for stock transactions report.
     */
    public function printReport(Request $request): View
    {
        $query = $this->buildFilteredQuery($request);

        if (! Auth::user()->isAdmin()) {
            $query->where('user_id', Auth::id());
        }

        $transactions = $query->get();

        return view('transactions.print', [
            'transactions' => $transactions,
            'totalIn' => $transactions->where('type', 'in')->sum('quantity'),
            'totalOut' => $transactions->where('type', 'out')->sum('quantity'),
        ]);
    }

    /**
     * Build a filtered StockTransaction query consistent with the index listing.
     *
     * @return Builder<StockTransaction>
     */
    private function buildFilteredQuery(Request $request): Builder
    {
        $query = StockTransaction::with(['item.category', 'user', 'supplier'])->latest('id');

        if ($request->filled('type')) {
            $query->type($request->query('type'));
        }

        if ($request->filled('item_id')) {
            $query->where('item_id', (int) $request->query('item_id'));
        }

        if ($request->filled('search')) {
            $term = trim((string) $request->query('search'));
            $query->where(function (Builder $q) use ($term): void {
                $q->whereHas('item', fn (Builder $iq) => $iq->where('name', 'like', "%{$term}%"))
                    ->orWhereHas('user', fn (Builder $uq) => $uq->where('name', 'like', "%{$term}%"))
                    ->orWhere('notes', 'like', "%{$term}%");
            });
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->query('start_date'));
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->query('end_date'));
        }

        return $query;
    }
}
