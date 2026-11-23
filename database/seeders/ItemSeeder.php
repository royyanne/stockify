<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::all()->keyBy('name');

        if ($categories->isEmpty()) {
            $this->call(CategorySeeder::class);
            $categories = Category::all()->keyBy('name');
        }

        $items = [
            // Elektronik
            [
                'category' => 'Elektronik',
                'name' => 'Laptop Stand Aluminium Adjustable',
                'stock' => 25,
                'price' => 175000,
                'description' => 'Stand laptop berbahan aluminium kokoh dengan 6 sudut kemiringan.',
            ],
            [
                'category' => 'Elektronik',
                'name' => 'Monitor LED 24 Inch Full HD 75Hz',
                'stock' => 8,
                'price' => 1450000,
                'description' => 'Monitor bezel-less panel IPS dengan port HDMI dan VGA.',
            ],
            [
                'category' => 'Elektronik',
                'name' => 'Printer Kasir Thermal Bluetooth 58mm',
                'stock' => 4,
                'price' => 380000,
                'description' => 'Printer struk portabel hemat daya, support Android dan PC.',
            ],
            // Alat Tulis Kantor (ATK)
            [
                'category' => 'Alat Tulis Kantor (ATK)',
                'name' => 'Kertas HVS A4 80 GSM (1 Rim / 500 Lembar)',
                'stock' => 45,
                'price' => 54000,
                'description' => 'Kertas fotokopi putih bersih dan tidak mudah tembus tinta.',
            ],
            [
                'category' => 'Alat Tulis Kantor (ATK)',
                'name' => 'Pulpen Gel Hitam 0.5mm Box 12 Pcs',
                'stock' => 30,
                'price' => 36000,
                'description' => 'Tinta cepat kering dan nyaman digunakan untuk tanda tangan dokumen.',
            ],
            [
                'category' => 'Alat Tulis Kantor (ATK)',
                'name' => 'Stapler Heavy Duty No. 10 Joyko',
                'stock' => 12,
                'price' => 42000,
                'description' => 'Stapler berbahan baja kuat, mampu menstaples hingga 30 lembar.',
            ],
            [
                'category' => 'Alat Tulis Kantor (ATK)',
                'name' => 'Whiteboard Marker Set 4 Warna',
                'stock' => 3,
                'price' => 28000,
                'description' => 'Spidol papan tulis mudah dihapus isi warna Hitam, Biru, Merah, Hijau.',
            ],
            // Makanan & Minuman
            [
                'category' => 'Makanan & Minuman',
                'name' => 'Biji Kopi Arabika Robusta Blend 500g',
                'stock' => 20,
                'price' => 75000,
                'description' => 'Kopi sangrai fresh medium dark roast untuk mesin espresso dan manual brew.',
            ],
            [
                'category' => 'Makanan & Minuman',
                'name' => 'Biskuit Kaleng Aneka Rasa 300g',
                'stock' => 15,
                'price' => 48000,
                'description' => 'Camilan biskuit renyah aneka bentuk untuk ruang tamu dan pantry.',
            ],
            [
                'category' => 'Makanan & Minuman',
                'name' => 'Teh Celup Melati Wangi Box 50 Kantong',
                'stock' => 0,
                'price' => 18000,
                'description' => 'Teh celup aroma melati asli, praktis diseduh untuk konsumsi harian.',
            ],
            // Peralatan & Perkakas
            [
                'category' => 'Peralatan & Perkakas',
                'name' => 'Set Obeng Presisi Magnetik 24-in-1',
                'stock' => 14,
                'price' => 85000,
                'description' => 'Mata obeng lengkap berbahan alloy S2 untuk servis HP dan gadget.',
            ],
            [
                'category' => 'Peralatan & Perkakas',
                'name' => 'Tang Kombinasi 8 Inch Chrome Vanadium',
                'stock' => 9,
                'price' => 62000,
                'description' => 'Gagang ergonomis berlapis karet anti slip dengan mata potong presisi.',
            ],
            [
                'category' => 'Peralatan & Perkakas',
                'name' => 'Bor Baterai Cordless 12V Li-ion',
                'stock' => 2,
                'price' => 320000,
                'description' => 'Bor tanpa kabel 2 kecepatan dengan lampu LED indikator.',
            ],
            // Aksesoris Komputer
            [
                'category' => 'Aksesoris Komputer',
                'name' => 'Mouse Wireless Silent Click 2.4GHz',
                'stock' => 22,
                'price' => 110000,
                'description' => 'Mouse tanpa bunyi klik dengan baterai tahan hingga 6 bulan.',
            ],
            [
                'category' => 'Aksesoris Komputer',
                'name' => 'Keyboard Mechanical Tenkeyless RGB Brown Switch',
                'stock' => 6,
                'price' => 425000,
                'description' => 'Keyboard kompak dengan tactile switch nyaman untuk mengetik lama.',
            ],
            [
                'category' => 'Aksesoris Komputer',
                'name' => 'Flashdisk 64GB USB 3.0 Metal Casing',
                'stock' => 18,
                'price' => 65000,
                'description' => 'Kecepatan transfer data hingga 100MB/s dengan gantungan kunci.',
            ],
        ];

        foreach ($items as $data) {
            $cat = $categories->get($data['category']);
            if ($cat) {
                Item::firstOrCreate(
                    [
                        'name' => $data['name'],
                        'category_id' => $cat->id,
                    ],
                    [
                        'stock' => $data['stock'],
                        'price' => $data['price'],
                        'description' => $data['description'],
                    ]
                );
            }
        }
    }
}
