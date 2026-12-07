<?php

namespace App\Providers;

use App\Models\StockOpname;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.app', function ($view): void {
            $pendingOpnamesCount = 0;

            if (Auth::check() && Auth::user()->isAdmin() && Schema::hasTable('stock_opnames')) {
                $pendingOpnamesCount = StockOpname::where('status', 'pending')->count();
            }

            $view->with('pendingOpnamesCount', $pendingOpnamesCount);
        });
    }
}
