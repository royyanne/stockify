<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\StockTransaction;
use App\Models\User;
use Illuminate\Database\Seeder;

class StockTransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $staff = User::where('role', 'staff')->first();

        if (! $admin || ! $staff) {
            return;
        }

        $items = Item::take(6)->get();

        if ($items->isEmpty()) {
            return;
        }

        $transactions = [
            [
                'item' => $items[0] ?? null,
                'user' => $admin,
                'type' => 'in',
                'quantity' => 20,
                'notes' => 'Penerimaan stok awal dari supplier resmi',
                'created_at' => now()->subDays(3)->subHours(2),
            ],
            [
                'item' => $items[0] ?? null,
                'user' => $staff,
                'type' => 'out',
                'quantity' => 2,
                'notes' => 'Pengeluaran untuk display toko & sample pelanggan',
                'created_at' => now()->subDays(2)->subHours(5),
            ],
            [
                'item' => $items[1] ?? null,
                'user' => $staff,
                'type' => 'in',
                'quantity' => 10,
                'notes' => 'Restok mingguan gudang utama',
                'created_at' => now()->subDays(2)->subHours(1),
            ],
            [
                'item' => $items[2] ?? null,
                'user' => $admin,
                'type' => 'in',
                'quantity' => 15,
                'notes' => 'Penambahan kuota inventaris kantor',
                'created_at' => now()->subDay()->subHours(4),
            ],
            [
                'item' => $items[2] ?? null,
                'user' => $staff,
                'type' => 'out',
                'quantity' => 3,
                'notes' => 'Distribusi kebutuhan divisi operasional',
                'created_at' => now()->subHours(6),
            ],
            [
                'item' => $items[3] ?? null,
                'user' => $staff,
                'type' => 'in',
                'quantity' => 25,
                'notes' => 'Pengiriman supplier batch #B-2026',
                'created_at' => now()->subHours(2),
            ],
        ];

        foreach ($transactions as $t) {
            if ($t['item']) {
                StockTransaction::create([
                    'item_id' => $t['item']->id,
                    'user_id' => $t['user']->id,
                    'type' => $t['type'],
                    'quantity' => $t['quantity'],
                    'notes' => $t['notes'],
                    'created_at' => $t['created_at'],
                    'updated_at' => $t['created_at'],
                ]);
            }
        }
    }
}
