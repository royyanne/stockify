<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table): void {
            $table->boolean('track_expiry')->default(false)->after('description');
        });

        // Automatically enable expiry tracking for sensitive Food & Beverage category
        DB::table('categories')
            ->where('name', 'like', '%Makanan%')
            ->update(['track_expiry' => true]);

        Schema::table('stock_opnames', function (Blueprint $table): void {
            $table->boolean('requires_admin_approval')->default(true)->after('adjustment_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table): void {
            $table->dropColumn('track_expiry');
        });

        Schema::table('stock_opnames', function (Blueprint $table): void {
            $table->dropColumn('requires_admin_approval');
        });
    }
};
