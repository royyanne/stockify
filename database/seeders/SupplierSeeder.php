<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $suppliers = [
            [
                'name' => 'PT Nusantara Teknologi',
                'contact_person' => 'Rizky Pratama',
                'phone' => '0812-8800-1122',
                'email' => 'order@nusantaratech.co.id',
                'address' => 'Jl. Sudirman Kav. 45, Jakarta Selatan',
                'lead_time_days' => 2,
            ],
            [
                'name' => 'CV Sentosa ATK & Perlengkapan',
                'contact_person' => 'Dewi Lestari',
                'phone' => '0813-7755-3344',
                'email' => 'sales@sentosaatk.id',
                'address' => 'Kawasan Industri Jababeka Blok C-12, Bekasi',
                'lead_time_days' => 3,
            ],
            [
                'name' => 'PT Pangan Segar Mandiri',
                'contact_person' => 'Hendra Wijaya',
                'phone' => '0811-9922-4455',
                'email' => 'distribusi@pangansegar.co.id',
                'address' => 'Jl. Raya Bogor KM 28, Jakarta Timur',
                'lead_time_days' => 1,
            ],
        ];

        foreach ($suppliers as $data) {
            Supplier::firstOrCreate(
                ['name' => $data['name']],
                $data
            );
        }
    }
}
