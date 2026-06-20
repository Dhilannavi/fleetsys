# Dokumentasi Sistem - Fleet Management System

> Versi dokumen: 2.2
> Terakhir diperbarui: 2026-06-15
> Bahasa antarmuka: Indonesia
> Stack utama: Laravel 12, PHP 8.2+, MySQL, Blade, Tailwind CSS, Vanilla JavaScript, Python FastAPI
> Fokus sistem: manajemen armada, pencatatan operasional, maintenance, ringkasan performa, dan analisis efisiensi DEA

---

## Daftar Isi

1. Gambaran Umum
2. Stack dan Layanan Sistem
3. Arsitektur Aplikasi
4. Struktur Direktori
5. Model Data dan Relasi
6. Alur Penggunaan Sistem
7. Modul Aplikasi
8. Standar UI, Bahasa, dan Tombol Aksi
9. Hak Akses Pengguna
10. Ekspor CSV
11. Analisis DEA
12. Instalasi dan Menjalankan Sistem
13. Perawatan Proyek dan File Sementara
14. Riwayat Perubahan

---

## 1. Gambaran Umum

Fleet Management System adalah aplikasi web untuk membantu pengelolaan armada kendaraan. Sistem ini menyimpan data master, mencatat delivery order, mencatat maintenance, memantau performa armada, dan menghitung efisiensi operasional menggunakan DEA.

Fitur utama:

| Fitur | Fungsi |
|---|---|
| Data master | Mengelola klien, kontrak, driver, armada, pengguna, role, dan tipe maintenance |
| Delivery order | Mencatat pengiriman, rute, jarak, biaya uang jalan, pendapatan, dan status |
| Maintenance | Mencatat riwayat perawatan per armada, termasuk odometer, tipe, biaya, dan deskripsi |
| Ringkasan armada | Melihat pendapatan, biaya, margin, jarak, dan status armada |
| DEA | Menganalisis efisiensi biaya armada berdasarkan biaya, pendapatan, dan jarak |
| CSV | Mengekspor tabel penting agar bisa diproses di spreadsheet |
| RBAC | Memisahkan akses Admin dan Staff |

---

## 2. Stack dan Layanan Sistem

| Komponen | Teknologi | Catatan |
|---|---|---|
| Backend web | Laravel 12 | Mengatur route, controller, model, validasi, dan autentikasi |
| Bahasa backend | PHP 8.2+ | Sesuai konfigurasi `composer.json` |
| Database | MySQL | Konfigurasi default proyek menggunakan MySQL |
| Frontend | Blade + Tailwind CSS | UI dirender server-side melalui Blade |
| JavaScript | Vanilla JS | Dipakai untuk sidebar, modal, tab, grafik canvas, dan ekspor CSV |
| DEA service | Python FastAPI | File `stapp.py` menjalankan perhitungan DEA |
| Optimasi DEA | PuLP | Solver linear programming untuk DEA |
| Data processing | Pandas | Membantu pengolahan data tabular di layanan Python |

Catatan penting:

- Tailwind CSS dipanggil dari layout Blade utama.
- Vite tetap tersedia melalui `package.json`, tetapi UI aktif saat ini berada di `resources/views`.
- Folder `vendor` dan `node_modules` adalah dependensi, bukan file sampah.

---

## 3. Arsitektur Aplikasi

Alur teknis aplikasi:

```text
Browser
  -> Laravel route (routes/web.php)
  -> Controller (app/Http/Controllers)
  -> Model Eloquent (app/Models)
  -> Database MySQL
  -> Blade view (resources/views)
  -> Browser menampilkan UI
```

Alur analisis DEA:

```text
Pengguna memilih periode dan armada
  -> DeaAnalysisController mengumpulkan data biaya, jarak, dan pendapatan
  -> Laravel mengirim payload ke layanan Python/FastAPI
  -> stapp.py menghitung skor DEA dengan PuLP
  -> Laravel menyimpan sesi analisis ke dea_analyses dan dea_results
  -> Pengguna melihat hasil dan dapat mengekspor CSV
```

---

## 4. Struktur Direktori

```text
app/
  Http/Controllers/       Controller setiap modul
  Http/Middleware/        Middleware RoleMiddleware
  Models/                 Model Eloquent

database/
  migrations/             Struktur tabel
  seeders/                Data awal dan data contoh

resources/
  views/
    layouts/app.blade.php Layout utama aplikasi
    components/           Komponen Blade reusable
    dashboard.blade.php   Dasbor operasional
    dea/                  Analisis DEA dan riwayat
    fleet_overview/       Ringkasan dan detail performa armada
    delivery_orders/      CRUD delivery order
    maintenances/         CRUD dan detail maintenance
    armadas/              CRUD armada
    clients/              CRUD klien
    contracts/            CRUD kontrak
    drivers/              CRUD driver
    app_users/            Manajemen pengguna
    roles/                Manajemen role
    maintenance_types/    Manajemen tipe maintenance
    auth/                 Login
    errors/               Halaman error kustom

routes/
  web.php                 Definisi URL aplikasi

public/
  index.php               Entry point Laravel

stapp.py                  Layanan Python/FastAPI untuk DEA
SYSTEM_DOCUMENTATION.md   Dokumentasi sistem ini
```

Komponen UI baru:

| File | Fungsi |
|---|---|
| `resources/views/components/action-button.blade.php` | Standar tombol aksi dengan varian warna, ikon, ukuran, title, dan aria-label |
| `resources/views/components/action-button-group.blade.php` | Pembungkus tombol aksi agar jarak dan perataan tombol seragam |

Aturan konsistensi tampilan:

1. Tombol buka/tutup sidebar berada di kiri judul header halaman sebagai kontrol navigasi utama.
2. Header utama memakai tinggi minimum 105px agar area judul, subtitle, dan profil konsisten.
3. Tombol header memakai ukuran tetap agar posisi judul tidak berubah-ubah antar halaman.
4. Toolbar halaman seperti "Daftar Armada" dan tombol "Tambah Armada" memakai tinggi minimum yang sama dengan tombol aksi.
5. Label tombol dan header tabel menggunakan bahasa Indonesia agar tidak tercampur dengan istilah Inggris.

---

## 5. Model Data dan Relasi

Tabel utama:

| Tabel | Fungsi |
|---|---|
| `roles` | Menyimpan role pengguna, misalnya Admin dan Staff |
| `app_users` | Akun login aplikasi |
| `clients` | Data klien |
| `contracts` | Data kontrak yang terhubung ke klien |
| `drivers` | Data driver |
| `armadas` | Data kendaraan armada |
| `delivery_orders` | Catatan pengiriman |
| `maintenance_types` | Master tipe maintenance |
| `maintenances` | Riwayat maintenance per armada |
| `dea_analyses` | Header sesi analisis DEA |
| `dea_results` | Hasil DEA per armada |

Relasi penting:

```text
roles 1 -> n app_users
clients 1 -> n contracts
clients 1 -> n delivery_orders
contracts 1 -> n delivery_orders
drivers 1 -> n delivery_orders
armadas 1 -> n delivery_orders
armadas 1 -> n maintenances
maintenance_types 1 -> n maintenances
dea_analyses 1 -> n dea_results
armadas 1 -> n dea_results
```

Field penting untuk DEA:

| Sumber | Field | Peran |
|---|---|---|
| `delivery_orders` | `uang_jalan` | Input biaya |
| `maintenances` | `biaya_maintenance` | Input biaya |
| `delivery_orders` | `income` | Output pendapatan |
| `delivery_orders` | `jarak` | Output jarak |

---

## 6. Alur Penggunaan Sistem

1. Pengguna masuk ke aplikasi.
2. Pengguna mengisi data master: klien, kontrak, driver, armada, dan tipe maintenance.
3. Pengguna mencatat delivery order harian.
4. Pengguna mencatat maintenance armada.
5. Pengguna memantau ringkasan di Dasbor dan Ringkasan Armada.
6. Pengguna membuka Analisis DEA, memilih periode, lalu menjalankan analisis.
7. Sistem menampilkan skor efisiensi, status efisien/tidak efisien, biaya ideal, dan potensi penghematan.
8. Pengguna dapat melihat riwayat analisis dan mengekspor CSV.

---

## 7. Modul Aplikasi

### 7.1 Dasbor

File utama: `resources/views/dashboard.blade.php`

Menampilkan ringkasan operasional:

- Total armada
- Armada aktif
- Armada maintenance
- Delivery order bulan ini
- Total jarak
- Total pendapatan
- Total uang jalan
- Total biaya maintenance
- Margin operasional
- Grafik pendapatan dibanding biaya
- Delivery order terbaru
- Maintenance terbaru

### 7.2 Data Master

Modul:

- Klien
- Kontrak
- Driver
- Armada

Setiap modul memiliki halaman daftar, tambah, ubah, dan hapus. Tombol aksi di tabel sudah memakai komponen tombol aksi bersama.

### 7.3 Delivery Order

File utama:

- `resources/views/delivery_orders/index.blade.php`
- `resources/views/delivery_orders/create.blade.php`
- `resources/views/delivery_orders/edit.blade.php`

Fungsi:

- Filter status, armada, driver, klien, tanggal, area muat, dan tujuan
- Urut terbaru atau terlama
- Ekspor CSV
- Tambah, ubah, dan hapus data sesuai hak akses

### 7.4 Maintenance

File utama:

- `resources/views/maintenances/index.blade.php`
- `resources/views/maintenances/show.blade.php`
- `resources/views/maintenances/create.blade.php`
- `resources/views/maintenances/edit.blade.php`

Pola modul:

- Halaman index menampilkan daftar armada.
- Tombol Detail membuka riwayat maintenance armada tertentu.
- Halaman detail mendukung filter, ekspor CSV, tambah, ubah, dan hapus maintenance.

### 7.5 Ringkasan Armada

File utama:

- `resources/views/fleet_overview/index.blade.php`
- `resources/views/fleet_overview/show.blade.php`

Fungsi:

- Menampilkan pendapatan, biaya, margin, jarak, dan jumlah delivery order per armada.
- Menampilkan tren pendapatan dan biaya.
- Menampilkan detail delivery order dan maintenance untuk satu armada.
- Menyediakan ekspor CSV pada halaman ringkasan.

### 7.6 Analisis DEA

File utama:

- `resources/views/dea/index.blade.php`
- `resources/views/dea/history.blade.php`
- `resources/views/dea/history-detail.blade.php`
- `app/Http/Controllers/DeaAnalysisController.php`
- `stapp.py`

Fungsi:

- Memilih periode analisis.
- Memilih armada yang akan dianalisis.
- Menghitung efisiensi armada.
- Menyimpan riwayat analisis.
- Melihat detail hasil lama tanpa menghitung ulang.
- Mengekspor hasil ke CSV.

---

## 8. Standar UI, Bahasa, dan Tombol Aksi

Antarmuka aplikasi distandarkan menggunakan bahasa Indonesia.

Standar label:

| Sebelumnya | Standar sekarang |
|---|---|
| Actions | Aksi |
| Edit | Ubah |
| Delete | Hapus |
| Save | Simpan |
| Update | Perbarui |
| Cancel | Batal |
| Export CSV | Ekspor CSV |
| View | Detail |
| Login | Masuk |
| Logout | Keluar |

Standar tombol aksi tabel:

| Aksi | Varian | Warna | Ikon |
|---|---|---|---|
| Detail | `primary` | Biru | Mata |
| Ubah | `primary` | Biru | Pensil |
| CSV / Ekspor CSV | `success` | Hijau | Dokumen |
| Hapus | `danger` | Merah | Tempat sampah |
| Tambah | `primary` | Biru | Plus |

Ukuran tombol aksi:

- Semua tombol aksi memakai tinggi tetap `h-9`.
- Tombol tabel memakai lebar minimum `min-w-[5.5rem]` agar label pendek seperti `Ubah` tidak lebih kecil dari `Hapus`.
- Teks tombol memakai `whitespace-nowrap` agar label tidak turun baris dan tidak membuat kolom terlihat patah.

Alasan dibuat komponen:

- Menghindari tampilan tombol yang berbeda-beda antarhalaman.
- Memudahkan perubahan warna/ikon di satu tempat.
- Menjaga aksesibilitas melalui `aria-label` dan `title`.
- Membuat Blade lebih mudah dibaca.

Cara memakai tombol aksi:

```blade
<x-action-button href="{{ route('armadas.edit', $item->id) }}" variant="primary" icon="edit">
    Ubah
</x-action-button>

<form action="{{ route('armadas.destroy', $item->id) }}" method="POST" class="delete-form">
    @csrf
    @method('DELETE')
    <x-action-button type="submit" variant="danger" icon="delete">Hapus</x-action-button>
</form>
```

Cara mengelompokkan tombol:

```blade
<x-action-button-group>
    <x-action-button href="#" variant="primary" icon="detail">Detail</x-action-button>
    <x-action-button href="#" variant="success" icon="csv">CSV</x-action-button>
</x-action-button-group>
```

---

## 9. Hak Akses Pengguna

Role utama:

| Role | Akses |
|---|---|
| Admin | Mengelola semua data, termasuk pengguna, role, tipe maintenance, dan hapus data |
| Staff | Mengelola data operasional sesuai route yang diizinkan |

Tombol Hapus pada beberapa modul hanya ditampilkan untuk Admin.

Middleware:

| File | Fungsi |
|---|---|
| `app/Http/Middleware/RoleMiddleware.php` | Memeriksa role pengguna sebelum route tertentu diakses |

Halaman error:

| File | Fungsi |
|---|---|
| `resources/views/errors/403.blade.php` | Menampilkan pesan akses ditolak dengan tombol kembali |

---

## 10. Ekspor CSV

CSV dipakai agar data bisa dibuka di Excel, Google Sheets, atau alat analisis lain.

Halaman dengan ekspor:

| Halaman | File | Catatan |
|---|---|---|
| Analisis DEA | `resources/views/dea/index.blade.php` | Ekspor hasil perhitungan aktif |
| Riwayat DEA | `resources/views/dea/history.blade.php` | Ekspor hasil sesi tersimpan |
| Detail Riwayat DEA | `resources/views/dea/history-detail.blade.php` | Ekspor detail sesi tersimpan |
| Delivery Order | `resources/views/delivery_orders/index.blade.php` | Ekspor tabel delivery order |
| Detail Maintenance | `resources/views/maintenances/show.blade.php` | Ekspor riwayat maintenance armada |
| Ringkasan Armada | `resources/views/fleet_overview/index.blade.php` | Ekspor performa armada |

Aturan ekspor:

- Kolom Aksi tidak ikut diekspor.
- Baris kosong atau empty-state dilewati.
- Format rupiah dan kilometer dibersihkan agar angka lebih mudah diproses.
- File CSV memakai BOM UTF-8 agar aman dibuka di Excel.

---

## 11. Analisis DEA

DEA atau Data Envelopment Analysis digunakan untuk menilai efisiensi relatif setiap armada.

Model yang digunakan:

- BCC
- Input-oriented
- Multi-output

Makna model:

- Input-oriented berarti sistem berfokus pada pengurangan biaya.
- Multi-output berarti sistem membandingkan lebih dari satu hasil, yaitu pendapatan dan jarak.
- BCC memperhitungkan perbedaan skala operasi antararmada.

Input:

```text
Biaya Operasional = total uang jalan + total biaya maintenance
```

Output:

```text
Output 1 = total jarak
Output 2 = total pendapatan
```

Interpretasi hasil:

| Skor | Status | Arti |
|---|---|---|
| >= 1.0000 | Efisien | Armada berada pada benchmark terbaik |
| < 1.0000 | Tidak efisien | Armada masih memiliki potensi perbaikan |

Perhitungan biaya ideal:

```text
Biaya Ideal = Skor Efisiensi x Biaya Operasional Aktual
```

Perhitungan potensi penghematan:

```text
Potensi Penghematan = Biaya Operasional Aktual - Biaya Ideal
```

---

## 12. Instalasi dan Menjalankan Sistem

### 12.1 Prasyarat

- PHP 8.2+
- Composer 2.x
- Node.js dan NPM
- MySQL
- Python 3.10+
- PuLP, Pandas, FastAPI, Uvicorn

### 12.2 Setup Laravel

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
```

### 12.3 Konfigurasi `.env`

```dotenv
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fleet_management
DB_USERNAME=root
DB_PASSWORD=

DEA_SERVICE_URL=http://127.0.0.1:8001
```

### 12.4 Setup Python DEA

```bash
pip install fastapi uvicorn pulp pandas
python stapp.py
```

### 12.5 Menjalankan semua layanan

```bash
composer dev
```

Perintah `composer dev` menjalankan:

| Proses | Fungsi |
|---|---|
| Laravel server | Menyajikan aplikasi web |
| Queue listener | Memproses antrean |
| Vite | Menjalankan pipeline aset frontend |
| Python service | Menyediakan API perhitungan DEA |

### 12.6 Pengujian

```bash
php artisan test
```

---

## 13. Perawatan Proyek dan File Sementara

File yang boleh dibersihkan:

| File/folder | Alasan |
|---|---|
| `.phpunit.result.cache` | Cache hasil test PHPUnit, akan dibuat ulang saat test berjalan |
| `__pycache__/` | Cache bytecode Python, akan dibuat ulang saat Python berjalan |
| `storage/logs/*.log` | Log lokal, boleh dibersihkan bila tidak sedang dibutuhkan untuk debugging |

File/folder yang jangan dihapus sembarangan:

| File/folder | Alasan |
|---|---|
| `vendor/` | Dependensi Composer |
| `node_modules/` | Dependensi NPM |
| `database/migrations/` | Riwayat struktur database |
| `database/seeders/` | Data awal dan data contoh |
| `design reference/` | Referensi desain, jangan dihapus tanpa konfirmasi |
| `.env` | Konfigurasi lokal aplikasi |

Catatan:

- `.phpunit.result.cache` sudah masuk `.gitignore`.
- `*.log` sudah masuk `.gitignore`.
- Pembersihan pada pembaruan ini hanya menargetkan cache sementara yang jelas tidak diperlukan untuk source code.

---

## 14. Riwayat Perubahan

### v2.2 - 2026-06-15

- Menambahkan komponen `action-button` untuk tombol aksi tabel.
- Menambahkan komponen `action-button-group` untuk pembungkus tombol aksi.
- Menyeragamkan label aksi menjadi bahasa Indonesia: Aksi, Ubah, Hapus, Detail, Simpan, Perbarui, Batal, Ekspor CSV.
- Mengunci tinggi dan lebar minimum tombol aksi agar ukuran tombol tabel tidak terlihat patah.
- Menyeragamkan tombol aksi di modul klien, kontrak, driver, armada, pengguna, role, tipe maintenance, delivery order, maintenance, riwayat DEA, dan ringkasan armada.
- Menyeragamkan teks global login, logout, dialog hapus, dan subtitle bawaan.
- Memperbarui dokumentasi sistem agar sesuai kondisi proyek saat ini.
- Membersihkan kandidat file sementara yang tidak perlu.

### v2.1 - 2026-05-28

- Redesign modul Maintenance menjadi pola master-detail.
- Menambahkan filter modal untuk Delivery Order dan Maintenance.
- Menambahkan ekspor CSV dengan angka mentah.
- Menambahkan riwayat hasil DEA.

### v1.0 - 2026-05-25

- Rilis awal sistem.
- CRUD dasar untuk modul master dan operasional.
- Implementasi awal DEA BCC input-oriented.
- Implementasi RBAC Admin dan Staff.
