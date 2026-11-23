<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the inventory dashboard with statistical summary.
     */
    public function __invoke(): View
    {
        $totalItemsCount = Item::count();
        $totalStockCount = (int) Item::sum('stock');
        $totalCategoriesCount = Category::count();

        // Calculate total inventory value using database aggregate
        $totalInventoryValue = (float) Item::select(DB::raw('SUM(stock * price) as total'))->value('total') ?? 0;

        $lowStockCount = Item::where('stock', '>', 0)->where('stock', '<=', 5)->count();
        $outOfStockCount = Item::where('stock', '<=', 0)->count();

        // Recent items added
        $recentItems = Item::with('category')
            ->latest()
            ->take(6)
            ->get();

        // Low stock alerts
        $lowStockItems = Item::with('category')
            ->where('stock', '<=', 5)
            ->orderBy('stock', 'asc')
            ->take(5)
            ->get();

        // Category breakdown with item count and sum of stock
        $categoryBreakdown = Category::withCount('items')
            ->withSum('items', 'stock')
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
        ]);
    }
}
