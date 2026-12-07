<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\ItemBatch;
use App\Models\StockTransaction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the inventory dashboard with statistical summary and quick filters.
     */
    public function __invoke(Request $request): View
    {
        $user = Auth::user();

        $searchTerm = $request->query('search');
        $selectedCategoryId = $request->filled('category_id') ? (int) $request->query('category_id') : null;
        $selectedStatus = $request->query('status');

        $quickFilterItems = $this->buildQuickFilterQuery($searchTerm, $selectedCategoryId, $selectedStatus)
            ->take(8)
            ->get();

        $totalItemsCount = Item::count();
        $totalStockCount = (int) Item::sum('stock');
        $totalCategoriesCount = Category::count();

        // Calculate total inventory value using database aggregate
        $totalInventoryValue = (float) Item::select(DB::raw('SUM(stock * price) as total'))->value('total') ?? 0;

        $lowStockCount = Item::where('stock', '>', 0)->whereRaw('stock <= COALESCE(min_stock, 5)')->count();
        $outOfStockCount = Item::where('stock', '<=', 0)->count();

        // Recent items added
        $recentItems = Item::with('category')
            ->latest()
            ->take(6)
            ->get();

        // Low stock alerts (up to 10 for Staff restock priority list)
        $lowStockItems = Item::with('category')
            ->whereRaw('stock <= COALESCE(min_stock, 5)')
            ->orderBy('stock', 'asc')
            ->take(10)
            ->get();

        // Category breakdown with item count and sum of stock
        $categoryBreakdown = Category::withCount('items')
            ->withSum('items', 'stock')
            ->get();

        // Recent Stock Transactions
        $txQuery = StockTransaction::with(['item', 'user'])->latest('id');
        if (! $user->isAdmin()) {
            $txQuery->where('user_id', $user->id);
        }
        $recentTransactions = $txQuery->take(5)->get();

        // Admin Analytics: 7-Day Stock Movement Chart & Top 5 Outgoing Items
        $chartLabels = [];
        $chartInData = [];
        $chartOutData = [];
        $topOutgoingItems = collect();
        $fastMovingItems = collect();
        $slowMovingItems = collect();
        $deadStockItems = collect();

        if ($user->isAdmin()) {
            $startDate = now()->subDays(6)->startOfDay();
            $dailyMovements = StockTransaction::select(
                DB::raw('DATE(created_at) as tx_date'),
                'type',
                DB::raw('SUM(quantity) as total_qty')
            )
                ->where('created_at', '>=', $startDate)
                ->groupBy(DB::raw('DATE(created_at)'), 'type')
                ->get()
                ->groupBy('tx_date');

            for ($i = 6; $i >= 0; $i--) {
                $date = now()->subDays($i);
                $dateKey = $date->format('Y-m-d');
                $chartLabels[] = $date->translatedFormat('d M');

                $dayRecords = $dailyMovements->get($dateKey, collect());
                $chartInData[] = (int) ($dayRecords->firstWhere('type', 'in')?->total_qty ?? 0);
                $chartOutData[] = (int) ($dayRecords->firstWhere('type', 'out')?->total_qty ?? 0);
            }

            $topOutgoingItems = StockTransaction::with('item.category')
                ->select(
                    'item_id',
                    DB::raw('SUM(quantity) as total_out'),
                    DB::raw('COUNT(*) as tx_count')
                )
                ->where('type', 'out')
                ->groupBy('item_id')
                ->orderByDesc('total_out')
                ->take(5)
                ->get();

            // Movement Analytics (30 Days): Fast Moving, Slow Moving, Dead Stock
            $movementItems = Item::with('category')
                ->withSum(['stockTransactions as outgoing_30d' => function ($query): void {
                    $query->where('type', 'out')
                        ->where('created_at', '>=', now()->subDays(30));
                }], 'quantity')
                ->get();

            $fastMovingItems = $movementItems
                ->filter(fn (Item $i): bool => (int) ($i->outgoing_30d ?? 0) >= 10)
                ->sortByDesc('outgoing_30d')
                ->take(5)
                ->values();

            $slowMovingItems = $movementItems
                ->filter(fn (Item $i): bool => (int) ($i->outgoing_30d ?? 0) > 0 && (int) ($i->outgoing_30d ?? 0) < 10)
                ->sortBy('outgoing_30d')
                ->take(5)
                ->values();

            $deadStockItems = $movementItems
                ->filter(fn (Item $i): bool => (int) ($i->outgoing_30d ?? 0) === 0 && $i->stock > 0)
                ->sortByDesc('stock')
                ->take(5)
                ->values();
        }

        // Expiring soon / expired batches (within 30 days)
        $expiringBatches = ItemBatch::with('item.category')
            ->whereNotNull('expired_at')
            ->where('quantity', '>', 0)
            ->whereDate('expired_at', '<=', now()->addDays(30)->toDateString())
            ->orderBy('expired_at', 'asc')
            ->take(8)
            ->get();

        return view('dashboard', [
            'totalItemsCount' => $totalItemsCount,
            'totalStockCount' => $totalStockCount,
            'totalCategoriesCount' => $totalCategoriesCount,
            'totalInventoryValue' => $totalInventoryValue,
            'lowStockCount' => $lowStockCount,
            'outOfStockCount' => $outOfStockCount,
            'recentItems' => $recentItems,
            'lowStockItems' => $lowStockItems,
            'categoryBreakdown' => $categoryBreakdown,
            'recentTransactions' => $recentTransactions,
            'chartLabels' => $chartLabels,
            'chartInData' => $chartInData,
            'chartOutData' => $chartOutData,
            'topOutgoingItems' => $topOutgoingItems,
            'fastMovingItems' => $fastMovingItems,
            'slowMovingItems' => $slowMovingItems,
            'deadStockItems' => $deadStockItems,
            'categories' => $categoryBreakdown,
            'quickFilterItems' => $quickFilterItems,
            'searchTerm' => $searchTerm,
            'selectedCategoryId' => $selectedCategoryId,
            'selectedStatus' => $selectedStatus,
            'expiringBatches' => $expiringBatches,
            'user' => $user,
        ]);
    }

    /**
     * Instant search & quick filter JSON endpoint for Dashboard.
     */
    public function quickSearch(Request $request): JsonResponse
    {
        $searchTerm = $request->query('search');
        $categoryId = $request->filled('category_id') ? (int) $request->query('category_id') : null;
        $status = $request->query('status');

        $query = $this->buildQuickFilterQuery($searchTerm, $categoryId, $status);
        $totalMatches = (clone $query)->count();
        $items = $query->take(8)->get()->map(function (Item $item): array {
            $stockStatus = 'in_stock';
            if ($item->isOutOfStock()) {
                $stockStatus = 'out_of_stock';
            } elseif ($item->isLowStock()) {
                $stockStatus = 'low_stock';
            }

            return [
                'id' => $item->id,
                'sku' => $item->sku,
                'name' => $item->name,
                'category_name' => $item->category?->name ?? '-',
                'stock' => $item->stock,
                'min_stock' => $item->min_stock ?? 5,
                'stock_status' => $stockStatus,
                'show_url' => route('items.show', $item),
                'restock_url' => route('transactions.create', ['item_id' => $item->id, 'type' => 'in']),
                'mutate_url' => route('transactions.create', ['item_id' => $item->id]),
            ];
        });

        return response()->json([
            'items' => $items,
            'total' => $totalMatches,
        ]);
    }

    /**
     * Build a filtered Item query for Dashboard quick search & filters.
     *
     * @return Builder<Item>
     */
    private function buildQuickFilterQuery(?string $searchTerm, ?int $categoryId, ?string $status): Builder
    {
        return Item::query()
            ->with('category')
            ->search($searchTerm)
            ->category($categoryId)
            ->stockStatus($status)
            ->orderBy('stock', 'asc')
            ->latest('id');
    }
}
