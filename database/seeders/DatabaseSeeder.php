<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Admin Account
        User::firstOrCreate(
            ['email' => 'admin@stockify.com'],
            [
                'name' => 'Administrator Stockify',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // 2. Staff Account
        User::firstOrCreate(
            ['email' => 'staff@stockify.com'],
            [
                'name' => 'Staff Gudang Stockify',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'email_verified_at' => now(),
            ]
        );

        // 3. Categories, Suppliers, Items & Transactions
        $this->call([
            CategorySeeder::class,
            SupplierSeeder::class,
            ItemSeeder::class,
            StockTransactionSeeder::class,
        ]);
    }
}
