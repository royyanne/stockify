# STOCKIFY PRO — Enterprise Inventory & Warehouse Management System

**STOCKIFY PRO** adalah aplikasi web manajemen inventaris dan operasional gudang berbasis **Laravel** dan **Livewire** yang dirancang untuk menggantikan pencatatan stok manual menjadi sistem digital yang cepat, akurat, aman, dan memiliki jejak audit (*audit trail*) lengkap.

---

## Deskripsi Singkat Aplikasi

STOCKIFY PRO membantu pemilik usaha, administrator inventaris, dan staff gudang untuk memantau ketersediaan stok fisik secara *real-time*, mengelola pemasok dan lokasi rak penyimpanan, mencatat mutasi barang masuk/keluar secara atomik, melakukan *stock opname* dengan alur persetujuan, serta mengelola pengadaan (*restock*) barang secara bertahap.

---

## Fitur Utama

### 1. Autentikasi, RBAC 2 Role & Keamanan Akun
- **Multi-Role Access Control:**
  - **Administrator (`admin`):** Akses penuh terhadap valuasi aset finansial (Rupiah), grafik analitik, manajemen barang master, kategori, supplier, pengguna, persetujuan *stock opname*, audit log master data, dan ekspor laporan CSV/Cetak.
  - **Staff Gudang (`staff`):** Fokus pada operasional fisik gudang, daftar prioritas restok, pencatatan mutasi stok masuk/keluar, pengajuan *stock opname*, serta pembuatan dan penerimaan pengadaan barang.
- **Rate Limiting Login:** Pembatasan maksimal **5 percobaan login gagal** per kombinasi email & IP dengan blokir sementara 60 detik.
- **Forgot & Reset Password:** Pemulihan kata sandi melalui email menggunakan fitur bawaan Laravel (`Password::sendResetLink` & `Password::reset`).
- **Profil & Ganti Password Mandiri (`/profile`):** Setiap pengguna dapat memperbarui nama dan mengganti kata sandi dengan verifikasi password lama.

### 2. Dashboard Analitik & Pencarian Instan (Livewire)
- **Statistik KPI Adaptif:** 4 kartu statistik untuk Admin (termasuk *Estimasi Valuasi Aset*) dan 3 kartu statistik untuk Staff.
- **Pencarian Instan & Filter Cepat (`<livewire:dashboard-quick-search />`):** Pencarian nama barang atau kode SKU (`ITM-0001`), filter kategori, dan filter status stok (*Stok Aman*, *Menipis*, *Habis*) tanpa reload halaman.
- **Analitik Admin:** Grafik perbandingan Barang Masuk vs Keluar 7 hari terakhir (**Chart.js**), Top 5 barang paling sering keluar, serta klasifikasi **Fast Moving**, **Slow Moving**, dan **Dead Stock** (30 hari terakhir).
- **Prioritas Restok Staff & Peringatan Kedaluwarsa:** Daftar barang kritis dan peringatan batch yang kedaluwarsa atau mendekati kedaluwarsa ($\le 30$ hari).

### 3. Manajemen Inventaris, Foto Produk, Supplier & Lokasi Rak
- **Upload Foto Produk:** Mendukung unggah gambar (`jpg`, `jpeg`, `png`, `webp`, maks 2MB) dengan pratinjau langsung sebelum disimpan dan pembersihan file lama otomatis dari `storage/app/public/items`.
- **Master Data Supplier & Lokasi Rak:** Mengelola data pemasok (PIC, kontak, *lead time* pengiriman) dan kode lokasi rak/zona penyimpanan pada setiap barang untuk memudahkan *picking*.
- **Tabel Inventaris Reaktif (`<livewire:items-table />`):** Pencarian, filter kategori, filter status, pengurutan, dan paginasi instan tanpa reload halaman.

### 4. Mutasi Stok Atomik & Pelacakan Batch/Kedaluwarsa (FEFO)
- **Transaksi Masuk & Keluar:** Validasi ketat agar stok keluar tidak melebihi stok tersedia, dijalankan di dalam `DB::transaction()` dengan *row-level locking* (`lockForUpdate()`).
- **Pelacakan Batch/Lot & FEFO:** Input nomor batch dan tanggal kedaluwarsa saat barang masuk, serta pemotongan stok otomatis berdasarkan tanggal kedaluwarsa terdekat (**First Expired, First Out**) saat barang keluar.
- **Modal Mutasi Cepat Livewire (`<livewire:quick-stock-transaction />`):** Mutasi stok cepat langsung dari Dashboard atau Data Inventaris lengkap dengan estimasi stok akhir *real-time*.
- **Riwayat Transaksi Reaktif (`<livewire:transactions-table />`):** Filter jenis mutasi, barang, rentang tanggal, dan pencarian log secara instan.

### 5. Stock Opname & Alur Persetujuan (Approval)
- **Perhitungan Selisih Otomatis:** Membandingkan stok sistem dengan stok fisik aktual beserta field wajib **Kode Alasan** (*Barang Rusak*, *Hilang*, *Retur*, *Salah Input*, *Kedaluwarsa*, *Pengadaan/Restok*, *Lainnya*) dan catatan audit.
- **Hak Akses Bertingkat:** Penandaan otomatis **Selisih Besar** ($\ge 5$ unit) yang memerlukan persetujuan Admin, serta badge notifikasi *pending* *real-time* di navbar (`<livewire:pending-opname-badge />`).

### 6. Rekomendasi Restok & Multi-Item Purchase Order (PO)
- **Saran Jumlah Restok Otomatis:** Menghitung rekomendasi jumlah pengadaan berdasarkan `min_stock` dan pemakaian keluar 30 hari terakhir.
- **Multi-Item PO (Alpine.js):** Menambah dan menghapus banyak baris barang dalam 1 order pengadaan dengan status (*Draft* &rarr; *Dipesan* &rarr; *Diterima Sebagian* &rarr; *Selesai*) dan penerimaan barang bertahap.

### 7. Audit Log Master Data & Ekspor Laporan
- **Audit Log (`/audit-logs`, Khusus Admin):** Mencatat histori perubahan (`created`, `updated`, `deleted`) pada Barang Master dan Supplier lengkap dengan pelaku, waktu, `old_values`, dan `new_values`.
- **Ekspor CSV & Cetak Laporan:** Ekspor data inventaris, daftar stok kritis, riwayat transaksi, dan hasil stock opname dalam format CSV (UTF-8 BOM) serta tampilan cetak siap PDF.

---

## Teknologi yang Digunakan

- **Backend:** Laravel 13 (PHP 8.5)
- **Reactive UI:** Livewire 4 (`livewire/livewire`) & Alpine.js
- **Styling:** Tailwind CSS v4 (via Vite)
- **Database:** MySQL (SQLite in-memory untuk pengujian otomatis)
- **Visualisasi & Interaktivitas:** Chart.js (CDN) & SweetAlert2 (CDN)
- **Testing & Code Quality:** Pest PHP (`pestphp/pest`) & Laravel Pint (`laravel/pint`)

---

## Struktur Folder Project

```text
├── app/
│   ├── Http/
│   │   ├── Controllers/      # Auth, Dashboard, Item, Category, Supplier, Transaction, Opname, Restock, User, Profile, AuditLog
│   │   ├── Middleware/       # RoleMiddleware (RBAC admin/staff)
│   │   └── Requests/         # Form Request Validation
│   ├── Livewire/             # Komponen reaktif (DashboardQuickSearch, ItemsTable, TransactionsTable, QuickStockTransaction, PendingOpnameBadge)
│   ├── Models/               # User, Category, Item, ItemBatch, Supplier, StockTransaction, StockOpname, RestockOrder, RestockOrderItem, AuditLog
│   └── Providers/            # AppServiceProvider
├── database/
│   ├── factories/            # Factory untuk data uji
│   ├── migrations/           # Skema tabel & relasi database
│   └── seeders/              # DatabaseSeeder, CategorySeeder, SupplierSeeder, ItemSeeder, StockTransactionSeeder
├── resources/
│   ├── css/                  # Tailwind CSS v4 entry point
│   ├── js/                   # Vite JavaScript entry point
│   └── views/
│       ├── audit-logs/       # Halaman Audit Log Master Data
│       ├── auth/             # Login, Forgot Password, Reset Password
│       ├── categories/       # Manajemen Kategori
│       ├── errors/           # Halaman Error 403 Kustom
│       ├── items/            # Data Inventaris, Create, Edit, Detail, Cetak
│       ├── layouts/          # Layout utama & Navbar adaptif
│       ├── livewire/         # Template Blade komponen Livewire
│       ├── opnames/          # Stock Opname, Approval & Cetak
│       ├── profile/          # Pengaturan Profil & Ganti Password
│       ├── restocks/         # Rekomendasi Restok & Multi-Item PO
│       ├── suppliers/        # Manajemen Supplier
│       ├── transactions/     # Riwayat Mutasi, Form Mutasi & Cetak
│       ├── users/            # Manajemen Pengguna (Admin)
│       └── dashboard.blade.php
├── routes/
│   └── web.php               # Definisi seluruh route aplikasi
└── tests/
    └── Feature/              # Automated Feature Tests (Pest PHP)
```

---

## Cara Instalasi

1. **Clone repository:**
   ```bash
   git clone https://github.com/royyanne/stockify.git
   cd stockify
   ```

2. **Install dependensi PHP & Node.js:**
   ```bash
   composer install
   npm install
   ```

3. **Salin file konfigurasi `.env` dan generate application key:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi database MySQL pada file `.env`:**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=stockify
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   *(Pastikan database `stockify` sudah dibuat di MySQL).*

5. **Jalankan migrasi dan seeder database:**
   ```bash
   php artisan migrate --seed
   ```

6. **Buat symbolic link untuk penyimpanan foto produk:**
   ```bash
   php artisan storage:link
   ```

---

## Cara Menjalankan Project

1. **Build aset frontend (Tailwind CSS & Vite):**
   ```bash
   npm run build
   ```
   *(Atau gunakan `npm run dev` selama pengembangan).*

2. **Jalankan server aplikasi:**
   ```bash
   php artisan serve
   ```
   Akses aplikasi melalui browser di `http://127.0.0.1:8000` (atau `http://finalprojectstockifyroyyan.test` jika menggunakan Laravel Herd).

3. **Menjalankan pengujian otomatis (Pest PHP):**
   ```bash
   php artisan test
   ```

---

## Akun Demo Siap Pakai

Setelah menjalankan `php artisan migrate --seed`, Anda dapat langsung masuk menggunakan akun berikut:

| Role | Email | Password |
| :--- | :--- | :--- |
| **Administrator** | `admin@stockify.com` | `password` |
| **Staff Gudang** | `staff@stockify.com` | `password` |

*(Catatan: Pada mode `APP_ENV=production`, kotak kredensial demo di halaman login otomatis disembunyikan demi keamanan).*

---

## Preview Tampilan

### 1. Halaman Login (Rate Limiting & Forgot Password)
![Halaman Login STOCKIFY PRO](docs/screenshots/login.png)

### 2. Dashboard Analitik & Pencarian Instan (Livewire)
![Dashboard STOCKIFY PRO](docs/screenshots/dashboard.png)

### 3. Data Inventaris Barang Reaktif (Livewire)
![Data Inventaris STOCKIFY PRO](docs/screenshots/items.png)

### 4. Pengadaan & Multi-Item Purchase Order (PO)
![Pengadaan Multi-Item PO STOCKIFY PRO](docs/screenshots/restocks.png)
