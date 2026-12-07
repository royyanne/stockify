<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('stock_opnames', function (Blueprint $table): void {
            $table->string('reason_code', 50)->default('miscount')->after('difference');
            $table->enum('adjustment_type', ['approval', 'direct'])->default('approval')->after('status');
        });

        Schema::table('stock_transactions', function (Blueprint $table): void {
            $table->string('reason_code', 50)->nullable()->after('notes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stock_opnames', function (Blueprint $table): void {
            $table->dropColumn(['reason_code', 'adjustment_type']);
        });

        Schema::table('stock_transactions', function (Blueprint $table): void {
            $table->dropColumn('reason_code');
        });
    }
};
