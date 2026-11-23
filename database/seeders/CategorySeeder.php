<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Elektronik',
                'description' => 'Perangkat keras elektronik, monitor, printer, dan display',
            ],
            [
                'name' => 'Alat Tulis Kantor (ATK)',
                'description' => 'Kebutuhan tulis-menulis, kertas, map, spidol, dan perlengkapan meja',
            ],
            [
                'name' => 'Makanan & Minuman',
                'description' => 'Pantry kantor, makanan ringan, kopi, teh, dan minuman kemasan',
            ],
            [
                'name' => 'Peralatan & Perkakas',
                'description' => 'Perkakas teknik, perbaikan, obeng, tang, dan perlengkapan montir',
            ],
            [
                'name' => 'Aksesoris Komputer',
                'description' => 'Aksesoris PC/laptop seperti mouse, keyboard, flashdisk, dan kabel data',
            ],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(
                ['name' => $cat['name']],
                ['description' => $cat['description']]
            );
        }
    }
}
