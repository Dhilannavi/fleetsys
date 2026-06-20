# Rencana Implementasi Revisi Dashboard, DEA History, dan Fleet Overview

Dokumen ini dibuat sebagai rencana implementasi rinci berdasarkan inspeksi proyek Laravel Fleet Management System yang ada. Sesuai instruksi `PROMPT.md`, dokumen ini hanya berisi rencana. Tidak ada perubahan pada logic aplikasi, route, controller, model, Blade, migrasi, seeder, CSS, JavaScript, atau Python pada tahap ini.

## 1. Ringkasan Tujuan Revisi

Tujuan revisi adalah memperjelas struktur navigasi dan memperkaya informasi operasional tanpa mengubah inti perhitungan DEA yang sudah berjalan.

- Memisahkan DEA dari Dashboard agar Dashboard menjadi halaman ringkasan operasional utama, sedangkan DEA menjadi menu khusus untuk analisis efisiensi.
- Membuat Main Dashboard yang lebih berguna untuk melihat ringkasan armada, delivery order, biaya operasional, pendapatan, dan Margin Operasional.
- Menambahkan DEA History untuk melihat sesi analisis DEA yang sudah pernah disimpan di `dea_analyses` dan `dea_results`.
- Menambahkan DEA History Detail untuk melihat hasil tersimpan dari satu sesi DEA tanpa menjalankan ulang solver.
- Menambahkan Fleet Overview untuk memantau performa tiap armada berdasarkan Delivery Orders dan Maintenance.
- Menambahkan Fleet Performance Detail untuk melihat performa satu armada, riwayat delivery order, dan riwayat maintenance.
- Mengikuti arah UI/UX dari folder `design reference` sebagai acuan visual.
- Menjaga logic DEA BCC Input-Oriented tetap stabil, kecuali ditemukan bug nyata saat implementasi lanjutan.
- Menggunakan istilah `Operational Margin` atau `Margin Operasional`, bukan `net profit`, `laba bersih`, atau `accounting profit`.

## 2. Analisis Sistem Saat Ini

### 2.1 Stack dan Versi

| Area | Temuan | Catatan Implementasi |
|---|---|---|
| Framework | `composer.json` memakai `laravel/framework: ^12.0` | Dokumentasi `SYSTEM_DOCUMENTATION.md` menyebut Laravel 11. Plan implementasi harus memakai kondisi aktual dari `composer.json`, yaitu Laravel 12. |
| PHP | `composer.json` mensyaratkan `php: ^8.2` | Sesuai dokumentasi. |
| Database | `.env` memakai `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=fleet_management` | Gunakan MySQL sebagai asumsi implementasi. |
| Dokumentasi database | `SYSTEM_DOCUMENTATION.md` di awal menyebut MySQL, tetapi bagian prasyarat sempat menyebut PostgreSQL | Catat sebagai inkonsistensi dokumentasi. Implementasi tetap mengacu pada `.env` dan `config/database.php`: MySQL. |
| Frontend aplikasi utama | Blade, Tailwind via CDN, Vanilla JavaScript, SweetAlert2 | Jangan memindahkan stack React dari design reference ke aplikasi utama kecuali ada keputusan terpisah. |
| DEA solver | `stapp.py` dengan FastAPI, PuLP, Pandas | Controller saat ini hardcode POST ke `http://127.0.0.1:8001/calculate`; plan lanjutan boleh menyarankan pakai `DEA_SERVICE_URL`, tetapi bukan prioritas revisi UI. |

### 2.2 Struktur Folder Utama

| Folder/File | Fungsi Saat Ini |
|---|---|
| `app/Http/Controllers` | Controller CRUD dan DEA. Belum ada `DashboardController` atau `FleetOverviewController`. |
| `app/Models` | Model Eloquent untuk Armada, DeliveryOrder, Maintenance, DeaAnalysis, DeaResult, AppUser, Role, dan master data lain. |
| `resources/views/layouts/app.blade.php` | Layout utama, sidebar, header, alert, dan script konfirmasi delete. |
| `resources/views/dea/index.blade.php` | Halaman DEA Analysis saat ini, termasuk form filter, hasil, dan export CSV client-side. |
| `resources/views/delivery_orders` | CRUD Delivery Orders, termasuk filter dan export CSV. |
| `resources/views/maintenances` | Maintenance memakai pola master-detail. |
| `routes/web.php` | Semua route web aplikasi. Root `/` saat ini redirect ke `dea.index`. |
| `database/migrations` | Skema tabel operasional, master data, user, DEA analysis, dan DEA results. |
| `design reference` | Folder referensi UI/UX dari React/Figma AI. Folder `design_reference` tidak ditemukan. |
| `SYSTEM_DOCUMENTATION.md` | Dokumentasi sistem. Ada beberapa inkonsistensi yang harus diperbarui setelah implementasi. |
| `stapp.py` | Service DEA Python/FastAPI. |

### 2.3 Struktur Route Saat Ini

| Method | URL | Name | Controller/Handler | Middleware | Catatan |
|---|---|---|---|---|---|
| GET | `/` | - | Closure redirect ke `dea.index` | - | Perlu diubah pada implementasi nanti agar masuk ke Dashboard. |
| GET | `/login` | `login` | `AuthController@showLogin` | - | Halaman login. |
| POST | `/login` | `login.post` | `AuthController@login` | - | Proses login. |
| POST | `/logout` | `logout` | `AuthController@logout` | - | Logout. |
| GET | `/dea` | `dea.index` | `DeaAnalysisController@index` | `auth`, `role:admin,staff` | Saat ini berfungsi sebagai DEA Dashboard/Analysis. |
| POST | `/dea/calculate` | `dea.calculate` | `DeaAnalysisController@calculate` | `auth`, `role:admin,staff` | Menjalankan solver DEA dan menyimpan hasil. |
| resource | `/clients` | `clients.*` | `ClientController` | `auth`, `role:admin,staff` | CRUD. |
| resource | `/contracts` | `contracts.*` | `ContractController` | `auth`, `role:admin,staff` | CRUD. |
| resource | `/drivers` | `drivers.*` | `DriverController` | `auth`, `role:admin,staff` | CRUD. |
| resource | `/armadas` | `armadas.*` | `ArmadaController` | `auth`, `role:admin,staff` | CRUD. |
| resource | `/delivery_orders` | `delivery_orders.*` | `DeliveryOrderController` | `auth`, `role:admin,staff` | CRUD plus filter index. |
| GET | `/maintenances/armada/{armada_id}` | `maintenances.armada` | `MaintenanceController@showArmada` | `auth`, `role:admin,staff` | Detail maintenance per armada. |
| resource | `/maintenances` | `maintenances.*` | `MaintenanceController` | `auth`, `role:admin,staff` | Master-detail maintenance. |
| resource | `/maintenance_types` | `maintenance_types.*` | `MaintenanceTypeController` | `auth`, `role:admin` | Admin only. |
| resource | `/roles` | `roles.*` | `RoleController` | `auth`, `role:admin` | Admin only. |
| resource | `/app_users` | `app_users.*` | `AppUserController` | `auth`, `role:admin` | Admin only. |

### 2.4 Controller Terkait

| Controller | Status Saat Ini | Peran Saat Ini | Kebutuhan Revisi |
|---|---|---|---|
| `DeaAnalysisController` | Ada | Menampilkan DEA form, agregasi data, call Python FastAPI, simpan `dea_analyses` dan `dea_results`, tampilkan hasil | Tambah method history, show history detail, export history, optional delete. Bisa tetap dalam controller ini. |
| `DeliveryOrderController` | Ada | CRUD, eager load relasi, filter status/armada/driver/client/tanggal/rute, export CSV di Blade | Dipakai sebagai sumber data Dashboard dan Fleet Overview. |
| `MaintenanceController` | Ada | Master-detail maintenance, filter tanggal dan tipe maintenance | Dipakai sebagai sumber biaya maintenance Dashboard dan Fleet Overview. |
| `ArmadaController` | Ada | CRUD armada | Dipakai untuk count status armada dan daftar performa armada. |
| `DashboardController` | Belum ada | - | Disarankan dibuat baru agar Dashboard tidak bercampur dengan DEA. |
| `FleetOverviewController` | Belum ada | - | Disarankan dibuat baru agar agregasi armada terisolasi. |

### 2.5 Model dan Relasi Saat Ini

| Model | Relasi Ada | Relasi yang Perlu Direncanakan |
|---|---|---|
| `Armada` | `maintenances()` hasMany Maintenance | Tambah `deliveryOrders()` hasMany DeliveryOrder. |
| `DeliveryOrder` | `client()`, `contract()`, `driver()`, `armada()` belongsTo | Sudah cukup untuk Fleet Detail. |
| `Maintenance` | `armada()`, `maintenanceType()` belongsTo | Sudah cukup. |
| `MaintenanceType` | Tidak ada relasi | Opsional `maintenances()` hasMany. |
| `DeaAnalysis` | `results()` hasMany DeaResult | Tambah `user()` belongsTo AppUser dengan foreign key `user_id` jika ingin tampilkan Created By. |
| `DeaResult` | `analysis()`, `armada()` belongsTo | Sudah cukup. |
| `AppUser` | `role()` belongsTo Role | Bisa dipakai untuk Created By DEA History. |
| `Role` | `users()` hasMany AppUser | Sudah cukup. |
| `Client` | `contracts()` hasMany Contract | Opsional `deliveryOrders()` hasMany. |
| `Contract` | `client()` belongsTo Client | Sudah cukup. |
| `Driver` | Tidak ada relasi | Opsional `deliveryOrders()` hasMany. |

Catatan penting: banyak model memakai `protected $guarded = []`, sehingga implementasi validasi di controller harus tetap ketat.

### 2.6 Struktur Blade Saat Ini

| Area | File | Catatan |
|---|---|---|
| Layout utama | `resources/views/layouts/app.blade.php` | Sidebar saat ini: `DEA Dashboard`, Operational, Transactions, Settings. Belum sesuai struktur sidebar baru. |
| DEA | `resources/views/dea/index.blade.php` | Halaman ini sudah cukup kaya: filter sidebar, multi-select chip, results table, summary cards, export CSV. |
| Delivery Orders | `resources/views/delivery_orders/index.blade.php` | Ada filter modal, sort, export CSV, delete hanya admin di view. |
| Maintenance | `resources/views/maintenances/index.blade.php`, `show.blade.php` | Master-detail, export CSV di detail, filter modal. |
| Master data | `clients`, `contracts`, `drivers`, `armadas` | CRUD sederhana. |
| Admin | `app_users`, `roles`, `maintenance_types` | Admin only dari route dan sidebar. |

### 2.7 Flow DEA Saat Ini

1. User membuka `GET /dea`.
2. `DeaAnalysisController@index` mengambil semua armada dan mengirim ke `dea.index`.
3. User memilih minimal 2 armada dan periode `Y-m`.
4. `POST /dea/calculate` memvalidasi input.
5. Controller mengubah periode bulan menjadi batas awal dan akhir bulan.
6. Per armada, controller mengambil:
   - `DeliveryOrder` pada `delivery_date` dalam periode.
   - `Maintenance` pada `maintenance_date` dalam periode.
7. Controller menghitung:
   - `input_total_cost = sum(uang_jalan) + sum(biaya_maintenance)`.
   - `output1_distance = sum(jarak)`.
   - `output2_income = sum(income)`.
8. Nilai nol diganti menjadi `1` sebagai guard agar solver tidak error.
9. Payload dikirim ke FastAPI `/calculate`.
10. Hasil solver diperkaya dengan `biaya_ideal` dan `potensi_penghematan`.
11. Header disimpan di `dea_analyses`.
12. Detail per armada disimpan di `dea_results`.
13. Hasil ditampilkan kembali di `dea.index`.

### 2.8 Export CSV Saat Ini

| Halaman | Cara Export | Catatan |
|---|---|---|
| DEA results | JavaScript `exportTableToCSV('dea-results-table', 'dea_results.csv')` | Menghapus format Rp/km untuk angka mentah, menjaga desimal skor. |
| Delivery Orders | JavaScript client-side pada view index | Mengikuti pola tabel HTML. |
| Maintenance detail | JavaScript client-side pada view detail | File dinamai berdasarkan fleet number. |

Untuk DEA History dan Fleet Overview, gunakan pola export yang konsisten. Jika datanya hasil pagination/filter server-side, pertimbangkan route export server-side agar hasil lengkap, bukan hanya baris yang sedang terlihat.

### 2.9 RBAC Saat Ini

- Middleware `RoleMiddleware` memeriksa `Auth::user()->role->role_name` dan membandingkan dengan parameter role.
- Route admin dan staff memakai `role:admin,staff`.
- Route khusus admin memakai `role:admin`.
- Sidebar menyembunyikan menu admin jika role bukan admin.
- Beberapa tombol delete di view sudah dikondisikan admin-only, tetapi route resource untuk beberapa modul dalam group admin/staff tetap menyediakan destroy. Implementasi revisi sebaiknya tidak memperlebar akses delete dan perlu audit lanjutan jika ingin benar-benar admin-only pada controller/route.

## 3. Analisis Design Reference

### 3.1 Folder yang Ditemukan

Folder `design_reference` tidak ditemukan. Folder yang tersedia adalah `design reference`. Untuk implementasi ke depan, direkomendasikan memakai nama folder tanpa spasi, yaitu `design_reference`, jika referensi perlu disimpan ulang atau dipakai dalam path build.

| Subfolder | Isi Utama | Layar yang Diwakili |
|---|---|---|
| `design reference/Dashboard` | React app, `Layout.tsx`, `Dashboard.tsx`, pages lain, UI components, styles, images | Dashboard utama dan juga salinan beberapa halaman lain. |
| `design reference/DEA history` | React app, `DEAHistory.tsx`, `DEAHistoryDetail.tsx`, Layout, components | DEA History index dan detail. |
| `design reference/Fleet Overview` | React app, `FleetOverview.tsx`, Layout, components | Fleet Overview index. |
| `design reference/Fleet Overview Details` | React app, `FleetPerformanceDetail.tsx`, Layout, components | Fleet Performance Detail. |

### 3.2 Pola Layout Utama

- Sidebar putih, lebar sekitar `w-60`, border kanan abu-abu, navigasi bertingkat/collapsible.
- Header atas putih dengan tombol collapse sidebar, ikon notifikasi, profil user.
- Konten utama memakai background abu muda (`gray-50`) dan padding `p-6`.
- Kartu data memakai background putih, border tipis abu muda, shadow lembut, radius sekitar `rounded-xl`.
- Tabel berada dalam container putih, header tabel abu muda, baris hover `gray-50`.

### 3.3 Sidebar dan Navigasi

Referensi desain memuat struktur:

- Dashboard
- DEA
  - DEA Analysis
  - DEA History
- Master Data
  - Clients
  - Contracts
  - Drivers
  - Armada
- Operasional
  - Delivery Orders
  - Maintenance
- Fleet Overview
- Admin
  - Users
  - Roles
  - Maintenance Types

Struktur ini sesuai dengan kebutuhan `PROMPT.md`, tetapi path React berbeda dari route Laravel saat ini. Implementasi Laravel harus mempertahankan route existing bila memungkinkan dan menambah route baru.

### 3.4 Gaya Card Dashboard

- KPI card ringkas dengan icon kecil di kanan.
- Warna icon background berbeda per metrik:
  - Biru untuk armada/pendapatan.
  - Hijau untuk aktif/sukses/margin positif.
  - Amber untuk maintenance/warning.
  - Merah untuk expense/negative.
  - Indigo/purple sebagai aksen sekunder.
- Value besar, label kecil, subtext opsional.

### 3.5 Gaya Tabel

- Header uppercase/kecil, warna `text-gray-500`.
- Padding cell `px-4 py-3`.
- Border antar baris sangat ringan.
- Action button kecil berbentuk pill/rounded medium dengan icon.
- Table wrapper `overflow-x-auto` untuk responsif.

### 3.6 Gaya Filter Form

- Filter horizontal dalam card putih.
- Search input dengan icon kaca pembesar.
- Date range start/end.
- Select status/type.
- Tombol primary biru.
- Untuk layar sempit, filter harus wrap.

### 3.7 Gaya Button

- Primary: biru solid, teks putih.
- Secondary: putih dengan border abu.
- Action contextual:
  - Export CSV: putih border atau hijau lembut.
  - View: biru lembut.
  - Delete: merah lembut dan admin-only.

### 3.8 Badge dan Status

| Status | Warna |
|---|---|
| Active/Aktif | Hijau |
| Maintenance | Amber |
| Inactive/Tidak aktif | Gray/slate |
| Efficient/Efisien | Hijau |
| Inefficient/Tidak Efisien | Merah |
| Completed/Selesai | Hijau |
| In Transit/Dalam Perjalanan | Biru |
| Pending | Amber |
| Margin positif | Hijau |
| Margin kecil/perlu perhatian | Amber |
| Margin negatif | Merah |

### 3.9 Palet Warna

- Base: putih, gray-50, gray-100, gray-200, gray-500, gray-700, gray-900.
- Primary: blue-600.
- Success: green/emerald.
- Warning: amber.
- Error: red.
- Accent: indigo, purple, sky secukupnya.

### 3.10 Tipografi

- Kesan modern, bersih, enterprise dashboard.
- Font utama pada aplikasi existing adalah Inter via Google Fonts.
- Gunakan skala heading konservatif:
  - Page title `text-2xl` atau mengikuti `@section('header_title')`.
  - Card value `text-xl` sampai `text-2xl`.
  - Table text `text-sm`.

### 3.11 Chart dan Visualisasi

Referensi React memakai Recharts untuk:

- Revenue vs Expense by month.
- Armada Status pie/donut.
- Expense Composition pie/donut.
- Distance trend bar chart.

Pada Laravel Blade saat ini belum ada chart library lokal. Rekomendasi implementasi:

- Tahap pertama: tampilkan chart placeholder atau implementasi sederhana dengan CSS/HTML jika ingin tanpa dependensi.
- Tahap opsional: gunakan Chart.js via npm atau CDN, dengan data JSON dari controller.
- Jangan menjadikan chart sebagai blocker fitur inti.

### 3.12 Empty State dan Loading State

- DEA Analysis saat ini sudah punya empty state yang baik.
- Referensi detail fleet menampilkan empty state untuk tabel delivery/maintenance kosong.
- Implementasi harus menampilkan pesan kosong, bukan tabel rusak atau angka error.
- Loading state hanya diperlukan jika ada AJAX. Jika semua server-rendered, cukup tombol submit normal dan feedback validasi.

### 3.13 Bagian yang Bisa Diimplementasikan Langsung

- Struktur sidebar.
- KPI cards.
- Summary cards.
- Highlight cards.
- Filter bar.
- Table style.
- Badge style.
- Empty state.
- Tabs pada Fleet Performance Detail memakai Vanilla JS sederhana.

### 3.14 Bagian yang Perlu Penyesuaian

- Komponen React, Lucide React, dan Recharts tidak dipindahkan mentah ke Blade.
- Path React seperti `/master/clients` harus disesuaikan ke route Laravel existing seperti `clients.index`.
- Dummy data pada referensi harus diganti agregasi database.
- Istilah `Expense`, `Op. Margin`, dan `Revenue` harus dijelaskan sebagai data operasional, bukan full accounting.
- Delete DEA History hanya admin dan hanya jika route delete dibuat.

## 4. Pemetaan Design Reference ke Implementasi

| Elemen Design Reference | Target Laravel Blade | Catatan Implementasi | Data Source | Prioritas |
|---|---|---|---|---|
| Sidebar layout | `resources/views/layouts/app.blade.php` | Reorganisasi menu sesuai struktur wajib, pertahankan Auth dan role check. | Auth user, Role | Tinggi |
| Dashboard KPI cards | `resources/views/dashboard.blade.php` | Buat grid KPI 2/4/7 kolom responsif. | `armadas`, `delivery_orders`, `maintenances` | Tinggi |
| Dashboard shortcut cards | `resources/views/dashboard.blade.php` | Link ke create DO, create Maintenance, DEA Analysis, Fleet Overview. | Route Laravel | Tinggi |
| Recent activity tables | `resources/views/dashboard.blade.php` | Recent Delivery Orders dan Recent Maintenance. | DO, Maintenance + relasi | Sedang |
| Revenue vs Expense chart | `resources/views/dashboard.blade.php` | Placeholder dahulu atau Chart.js opsional. | Agregasi bulanan DO dan Maintenance | Sedang |
| Armada Status chart | `resources/views/dashboard.blade.php` | Placeholder/donut sederhana. | Count status armada | Sedang |
| DEA Analysis page | `resources/views/dea/index.blade.php` atau `resources/views/dea/analysis.blade.php` | Reuse halaman saat ini, ubah label dari DEA Dashboard menjadi DEA Analysis. | Armada, solver response | Tinggi |
| DEA History page | `resources/views/dea/history.blade.php` | Tabel sesi tersimpan, filter, pagination, action. | `dea_analyses`, `dea_results`, AppUser | Tinggi |
| DEA History Detail | `resources/views/dea/history-detail.blade.php` | Read-only stored results. Tidak call solver. | `dea_results`, `armadas`, `dea_analyses` | Tinggi |
| Fleet Overview page | `resources/views/fleet_overview/index.blade.php` | Summary cards, highlight cards, filter, performance table. | Armada + aggregate DO/Maintenance | Tinggi |
| Fleet Performance Detail | `resources/views/fleet_overview/show.blade.php` | Header armada, filters, KPI, charts/placeholder, tabs. | One Armada, DO, Maintenance | Tinggi |
| Cards | Inline Blade partial optional | Pakai utility Tailwind konsisten; partial hanya jika duplikasi besar. | Semua view | Sedang |
| Tables | Semua view baru | Header gray, hover row, `overflow-x-auto`. | Semua | Tinggi |
| Filters | Dashboard/Fleet/DEA History | GET form dengan query string, nilai lama tetap terisi. | Request query | Tinggi |
| Badges | Semua view baru | Gunakan warna sesuai status dan margin. | Status/margin/efficiency | Tinggi |
| Buttons | Semua view baru | Primary biru, secondary border, danger merah. | Route/action | Tinggi |
| Charts/placeholders | Dashboard/Fleet Detail | Buat non-blocking. Jika Chart.js ditambah, plan dependency. | Agregasi bulanan | Rendah-Sedang |
| Empty states | Semua table baru | Tampilkan pesan dan icon sederhana saat data kosong. | Count collection | Tinggi |
| Responsive behavior | Layout dan view baru | Grid wrap, tabel scroll horizontal, filter wrap. | CSS/Tailwind | Tinggi |

## 5. Struktur Sidebar dan Navigasi

### 5.1 Target Sidebar Final

Sidebar akhir harus persis secara struktur:

- Dashboard
- DEA
  - DEA Analysis
  - DEA History
- Master Data
  - Clients
  - Contracts
  - Drivers
  - Armada
- Operasional
  - Delivery Orders
  - Maintenance
- Fleet Overview
- Admin
  - Users
  - Roles
  - Maintenance Types

### 5.2 File yang Direncanakan Diubah Saat Implementasi

- `resources/views/layouts/app.blade.php`

### 5.3 Aturan Implementasi

- Dashboard menjadi landing page utama.
- Root `/` redirect ke `dashboard.index` atau `/dashboard`.
- DEA menjadi section/group, bukan nama Dashboard.
- `DEA Analysis` mengarah ke halaman yang saat ini adalah `dea.index` atau route baru `dea.analysis`.
- `DEA History` mengarah ke route baru.
- Master Data dan Operasional dipisah jelas.
- Fleet Overview menjadi menu utama standalone, bukan anak Operasional.
- Admin menu tetap hanya tampil untuk role admin.
- Active state harus memakai `request()->routeIs(...)`:
  - Dashboard: `dashboard.*`
  - DEA group: `dea.*`
  - Master Data child: masing-masing route resource.
  - Operasional child: `delivery_orders.*`, `maintenances.*`
  - Fleet Overview: `fleet-overview.*`
  - Admin: `app_users.*`, `roles.*`, `maintenance_types.*`
- Jika route name lama `dea.index` dipertahankan, pastikan active state DEA Analysis tetap akurat.
- Gunakan icon SVG existing atau icon inline sejenis. Jangan wajib menambah library icon.

## 6. Main Dashboard Redesign Plan

### 6.1 Tujuan Halaman

Dashboard harus menjadi ringkasan operasional, bukan halaman hasil DEA. Halaman ini harus membantu Admin/Staff melihat kondisi bulan berjalan dan mengambil aksi cepat.

### 6.2 Konten Dashboard

- Page title: `Dashboard`.
- Welcome section dengan nama user dari `Auth::user()->full_name`.
- Indikator periode bulan berjalan, misalnya `Juni 2026`.
- KPI cards:
  - Total Armada.
  - Active Armada.
  - Maintenance Armada.
  - Delivery Orders This Month.
  - Total Revenue This Month.
  - Total Uang Jalan This Month.
  - Total Maintenance Cost This Month.
  - Total Operational Expense This Month.
  - Operational Margin This Month.
- Shortcut buttons:
  - Add Delivery Order.
  - Add Maintenance.
  - Run DEA Analysis.
  - View Fleet Overview.
- Recent Delivery Orders.
- Recent Maintenance Records.
- Chart atau placeholder:
  - Revenue vs Expense by month.
  - Armada Status distribution.

### 6.3 Controller

Disarankan membuat `DashboardController` baru.

| Method | Tanggung Jawab |
|---|---|
| `index(Request $request)` | Hitung KPI bulan berjalan atau periode request, ambil recent DO/Maintenance, return `dashboard.blade.php`. |

### 6.4 Query Data

- `totalArmada = Armada::count()`.
- `activeArmada = Armada::where('status_armada', 'aktif')->count()`.
- `maintenanceArmada = Armada::where('status_armada', 'maintenance')->count()`.
- `deliveryOrdersThisMonth = DeliveryOrder::whereBetween('delivery_date', [$startMonth, $endMonth])->count()`.
- `totalRevenue = DeliveryOrder::whereBetween(...)->sum('income')`.
- `totalUangJalan = DeliveryOrder::whereBetween(...)->sum('uang_jalan')`.
- `totalMaintenanceCost = Maintenance::whereBetween('maintenance_date', [$startMonth, $endMonth])->sum('biaya_maintenance')`.
- `totalOperationalExpense = totalUangJalan + totalMaintenanceCost`.
- `operationalMargin = totalRevenue - totalOperationalExpense`.

### 6.5 Handling Data Kosong

- Semua sum memakai default `0`.
- Jika tidak ada DO/Maintenance, kartu tetap muncul dengan `Rp 0`.
- Jika margin negatif, tampilkan warna merah.
- Recent table kosong harus menampilkan empty state.

### 6.6 Format

- Rupiah: `Rp {{ number_format($value, 0, ',', '.') }}`.
- Distance jika ada: `{{ number_format($value, 1, ',', '.') }} km`.
- Jangan memakai singkatan `M` pada data utama jika target laporan akademik butuh presisi. Singkatan boleh dipakai di chart/compact cards jika dijelaskan.

### 6.7 UI

- Gunakan pola card putih dari design reference.
- Shortcut card boleh memakai icon kecil dan warna kontekstual.
- Recent table memakai table compact dengan badge status.
- Chart placeholder harus tampak seperti card chart, bukan area kosong.

## 7. DEA Section Plan

DEA harus menjadi section mandiri yang terdiri dari DEA Analysis dan DEA History.

### 7.1 DEA Analysis

DEA Analysis adalah halaman untuk menjalankan analisis baru.

#### 7.1.1 Hal yang Dipertahankan

- User memilih start date dan end date.
- User memilih armada/DMU atau Select All.
- Minimal 2 armada.
- Logic agregasi saat ini:
  - Operational Cost = Total Uang Jalan + Total Maintenance Cost.
  - Output 1 = Total Distance.
  - Output 2 = Total Revenue.
- Call FastAPI Python solver jika service sudah menjadi cara existing.
- Simpan header di `dea_analyses`.
- Simpan detail di `dea_results`.
- Tampilkan hasil:
  - Fleet Number.
  - Plate Number.
  - Operational Cost.
  - Revenue.
  - Distance.
  - Efficiency Score.
  - Status.
  - Peers.
  - Ideal Cost.
  - Potential Savings.

#### 7.1.2 Penyesuaian

- Ubah label menu dari `DEA Dashboard` menjadi `DEA Analysis`.
- Bisa tetap memakai `resources/views/dea/index.blade.php`, atau rename ke `analysis.blade.php` pada implementasi nanti jika route juga dirapikan.
- Jika rename, pastikan tidak memutus `dea.index` kecuali route lama dialias.
- Perjelas di UI bahwa halaman ini menghitung analisis baru.

#### 7.1.3 Catatan Logic

- Jangan ubah solver DEA.
- Jangan ubah formula operational cost.
- Guard nilai nol yang ada saat ini harus diaudit, tetapi jangan diubah kecuali ada bug nyata karena bisa memengaruhi interpretasi DEA.

### 7.2 DEA History

DEA History adalah halaman untuk melihat sesi analisis DEA yang sudah tersimpan. Halaman ini tidak boleh menjalankan ulang solver secara otomatis.

#### 7.2.1 Kolom Tabel

- Analysis Date.
- Period.
- Total DMU.
- Average Efficiency.
- Efficient Armada count.
- Inefficient Armada count.
- Created By.
- Actions:
  - View Detail.
  - Export CSV.
  - Delete hanya Admin jika fitur delete diaktifkan.

#### 7.2.2 Filter

- Search by period atau analysis date.
- Filter date range berdasarkan `created_at`.
- Optional filter by created by.

#### 7.2.3 Backend

Lebih praktis menambahkan method di `DeaAnalysisController`:

| Method | Fungsi |
|---|---|
| `history(Request $request)` | Query `dea_analyses`, eager load `results` dan user, hitung ringkasan, return history view. |
| `show(DeaAnalysis $analysis)` atau `historyShow(...)` | Tampilkan detail satu analysis. |
| `export(DeaAnalysis $analysis)` | Export hasil satu analysis ke CSV. |
| `destroy(DeaAnalysis $analysis)` | Optional admin-only delete. |

#### 7.2.4 Query dan Relasi

- `DeaAnalysis::with(['results.armada', 'user'])`.
- Jika relasi `user()` belum ada, rencanakan tambah di model:
  - `return $this->belongsTo(AppUser::class, 'user_id');`
- Average efficiency:
  - `avg(results.efisiensi)`.
- Efficient count:
  - count `efisiensi >= 1` atau status yang setara.
- Inefficient count:
  - count `efisiensi < 1`.
- Total DMU:
  - gunakan `count_dmus`, atau fallback `results_count`.

### 7.3 DEA History Detail

DEA History Detail adalah read-only view untuk satu sesi DEA tersimpan.

#### 7.3.1 Informasi Header

- Analysis Date.
- Period.
- Total DMU.
- Created By.
- Average Efficiency.
- Efficient Armada count.
- Inefficient Armada count.
- Total Potential Savings.

#### 7.3.2 Tabel Detail

- Fleet Number.
- Plate Number.
- Operational Cost.
- Revenue.
- Distance.
- Efficiency Score.
- Status.
- Peers.
- Ideal Cost.
- Potential Savings.

#### 7.3.3 Aturan Penting

- Data berasal dari `dea_results`.
- Jangan memanggil Python/FastAPI.
- Jangan recalculate.
- Export CSV boleh memakai route server-side agar data lengkap.
- Jika armada sudah dihapus soft-delete/permanen, tetap tampilkan fallback `Armada #id` atau `-`.

## 8. Fleet Overview Feature Plan

Fleet Overview bukan DEA. Halaman ini menampilkan performa operasional per armada berdasarkan Delivery Orders dan Maintenance.

### 8.1 Fleet Overview Index

#### 8.1.1 Konten Halaman

- Page title: `Fleet Overview`.
- Deskripsi: `Monitor revenue, expenses, distance, and operational margin for each fleet.`
- Search by fleet number atau plate number.
- Filter date range.
- Filter armada status.
- Summary cards:
  - Total Revenue.
  - Total Expense.
  - Total Operational Margin.
  - Total Distance.
  - Total Delivery Orders.
  - Total Maintenance Cost.
- Highlight cards:
  - Top Revenue Fleet.
  - Highest Expense Fleet.
  - Best Operational Margin Fleet.
- Fleet performance table:
  - Fleet Number.
  - Plate Number.
  - Armada Status.
  - Total Revenue.
  - Total Uang Jalan.
  - Total Maintenance Cost.
  - Total Expense.
  - Operational Margin.
  - Total Distance.
  - Total Delivery Orders.
  - Action: View Detail.

#### 8.1.2 Rumus

- `Total Expense = Total Uang Jalan + Total Maintenance Cost`.
- `Operational Margin = Total Revenue - Total Expense`.

#### 8.1.3 Query Rule Anti Duplikasi

Jangan direct join `delivery_orders` dan `maintenances` sekaligus karena akan menggandakan baris jika satu armada punya banyak DO dan banyak maintenance.

Strategi aman:

1. Query aggregate DO grouped by `armada_id`:
   - sum `income`.
   - sum `uang_jalan`.
   - sum `jarak`.
   - count DO.
2. Query aggregate Maintenance grouped by `armada_id`:
   - sum `biaya_maintenance`.
   - count maintenance.
3. Ambil daftar armada.
4. Merge hasil aggregate berdasarkan `armada_id`.
5. Gunakan `0` jika aggregate tidak ada.

### 8.2 Fleet Performance Detail

#### 8.2.1 Header

- Fleet Number.
- Plate Number.
- Vehicle Type.
- Vehicle Brand.
- Armada Status badge.

#### 8.2.2 Filter

- Start Date.
- End Date.
- Client.
- Delivery Order Status.
- Maintenance Type.

#### 8.2.3 KPI Cards

- Total Revenue.
- Total Expense.
- Total Uang Jalan.
- Total Maintenance Cost.
- Operational Margin.
- Total Distance.
- Total Delivery Orders.
- Total Maintenance Records.

#### 8.2.4 Charts atau Placeholder

- Revenue vs Expense by month.
- Expense composition: Uang Jalan vs Maintenance.
- Distance trend by month.

Tahap pertama boleh placeholder yang menampilkan ringkasan angka jika belum menambah chart library.

#### 8.2.5 Tabs

- Summary.
- Delivery Order History.
- Maintenance History.

#### 8.2.6 Delivery Order History Table

- Date.
- Client.
- Loading Area.
- Destination.
- Distance.
- Uang Jalan.
- Income.
- Status.

#### 8.2.7 Maintenance History Table

- Date.
- Maintenance Type.
- Odometer.
- Maintenance Cost.
- Description.

#### 8.2.8 Backend

Buat `FleetOverviewController`:

| Method | Fungsi |
|---|---|
| `index(Request $request)` | Menampilkan aggregate performa semua armada. |
| `show(Request $request, Armada $armada)` | Menampilkan detail performa satu armada. |
| `export(Request $request)` | Optional export overview. |
| `exportShow(Request $request, Armada $armada)` | Optional export detail. |

#### 8.2.9 Edge Cases

- Armada tanpa DO tetap tampil dengan revenue, uang jalan, jarak, DO count = 0.
- Armada tanpa maintenance tetap tampil dengan maintenance cost = 0.
- Armada tidak aktif tetap bisa tampil jika filter status mengizinkan.
- SoftDeletes: model belum memakai trait `SoftDeletes` meski migrasi punya `deleted_at`; implementasi lanjutan perlu audit apakah ingin menambahkan trait atau tidak. Jangan ubah dalam plan ini.

## 9. UI/UX Implementation Plan

### 9.1 File Blade yang Direncanakan

| File | Status | Fungsi |
|---|---|---|
| `resources/views/dashboard.blade.php` | Baru | Main Dashboard. |
| `resources/views/layouts/app.blade.php` | Ubah nanti | Sidebar dan active state. |
| `resources/views/dea/index.blade.php` | Ubah ringan nanti | Jadikan DEA Analysis, tetap reuse logic. |
| `resources/views/dea/history.blade.php` | Baru | DEA History list. |
| `resources/views/dea/history-detail.blade.php` | Baru | DEA stored result detail. |
| `resources/views/fleet_overview/index.blade.php` | Baru | Fleet Overview index. |
| `resources/views/fleet_overview/show.blade.php` | Baru | Fleet Performance Detail. |

### 9.2 Layout Struktur

- Pertahankan `layouts.app`.
- Gunakan `@section('header_title')` dan `@section('header_subtitle')`.
- Konten page memakai `space-y-5` atau `space-y-6`.
- Card memakai `bg-white rounded-xl border border-gray-100 shadow-sm`.
- Table wrapper memakai `bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden`.

### 9.3 Reusable UI

Karena proyek belum punya Blade components, tahap pertama bisa inline utility class. Jika duplikasi membesar, rencanakan Blade components:

- `components/kpi-card.blade.php`.
- `components/status-badge.blade.php`.
- `components/table-empty.blade.php`.

Namun jangan menambah abstraksi sebelum jelas dibutuhkan.

### 9.4 Filter Form

- Gunakan GET form agar URL bisa dibagikan.
- Semua input mempertahankan nilai request.
- Tombol `Filter` primary biru.
- Tombol `Reset` secondary border abu.
- Filter wrap di mobile.

### 9.5 Badge Rules

| Kondisi | Style |
|---|---|
| Aktif, efficient, positive margin, success | `bg-green-100 text-green-700` |
| Maintenance, warning, caution | `bg-amber-100 text-amber-700` |
| Inefficient, negative margin, high expense, error | `bg-red-100 text-red-700` |
| Tidak aktif, neutral, empty | `bg-gray-100 text-gray-600` |
| In transit/progress | `bg-blue-100 text-blue-700` |

### 9.6 Formatting

- Currency: Rupiah dengan `number_format`.
- Distance: KM dengan 1 atau 2 desimal sesuai data.
- Efficiency score: konsisten 4 desimal di tabel DEA, atau persentase di summary.
- Period:
  - DEA `start_date` dan `end_date` saat ini string `Y-m`.
  - Tampilkan sebagai `Jan 2026 - Mar 2026` atau format Indonesia jika helper tersedia.

### 9.7 Responsive Behavior

- KPI grid:
  - mobile `grid-cols-1` atau `grid-cols-2`.
  - tablet `md:grid-cols-3/4`.
  - desktop `xl:grid-cols-6/8`.
- Tabel selalu `overflow-x-auto`.
- Filter bar `flex flex-wrap`.
- Sidebar existing fixed width boleh dipertahankan. Collapse sidebar dari React reference opsional, bukan wajib.

## 10. Data Consistency and Validation Plan

Aturan konsistensi wajib:

- Operational Cost untuk DEA = Total Uang Jalan + Total Maintenance Cost.
- Fleet Overview memakai Operational Margin, bukan net profit.
- Dashboard memakai summary operasional, bukan akuntansi penuh.
- DEA History menampilkan hasil tersimpan, bukan hasil recalculate.
- Date range pada DO memakai `delivery_date`.
- Date range pada Maintenance memakai `maintenance_date`.
- Dashboard dan Fleet Overview tidak mengubah logic DEA.
- Empty data tampil sebagai nol.
- Negative margin diberi indikator merah.
- Armada tanpa maintenance tetap tampil dengan maintenance cost = 0.
- Armada tanpa delivery order tetap tampil dengan revenue, distance, DO count = 0.
- Export CSV harus jelas apakah angka raw atau formatted. Rekomendasi angka raw.

Validasi request:

- Dashboard period optional harus valid date/month.
- Fleet Overview `date_from <= date_to` jika keduanya ada.
- Fleet Detail `client_id` harus exist di `clients`.
- Fleet Detail `maintenance_type_id` harus exist di `maintenance_types`.
- DEA History date filter harus valid date.

## 11. Authorization/RBAC Plan

| Fitur | Admin | Staff | Catatan |
|---|---|---|---|
| Dashboard | Bisa view | Bisa view | Middleware `auth`, `role:admin,staff`. |
| DEA Analysis | Bisa view/run | Bisa view/run | Pertahankan akses existing. |
| DEA History | Bisa view | Bisa view | Tidak recalculate. |
| DEA History Detail | Bisa view/export | Bisa view/export | Export boleh untuk keduanya jika data bukan rahasia admin-only. |
| DEA History Delete | Bisa jika dibuat | Tidak | Route harus di group admin atau cek role. |
| Fleet Overview | Bisa view | Bisa view | Middleware `auth`, `role:admin,staff`. |
| Fleet Detail | Bisa view | Bisa view | Middleware `auth`, `role:admin,staff`. |
| Users | Bisa | Tidak | Tetap admin-only. |
| Roles | Bisa | Tidak | Tetap admin-only. |
| Maintenance Types | Bisa | Tidak | Tetap admin-only. |

Sidebar harus menyembunyikan Admin group untuk Staff. Middleware tetap menjadi proteksi utama, bukan hanya UI.

## 12. Route Plan

| Method | URL | Route Name | Controller Method | Middleware | Purpose |
|---|---|---|---|---|---|
| GET | `/` | - | redirect to `dashboard.index` | - | Landing root ke dashboard. |
| GET | `/dashboard` | `dashboard.index` | `DashboardController@index` | `auth`, `role:admin,staff` | Main Dashboard. |
| GET | `/dea/analysis` | `dea.index` atau `dea.analysis` | `DeaAnalysisController@index` | `auth`, `role:admin,staff` | Form run DEA Analysis. |
| POST | `/dea/analysis` atau `/dea/calculate` | `dea.calculate` | `DeaAnalysisController@calculate` | `auth`, `role:admin,staff` | Jalankan analisis DEA baru. |
| GET | `/dea/history` | `dea.history` | `DeaAnalysisController@history` | `auth`, `role:admin,staff` | List sesi DEA tersimpan. |
| GET | `/dea/history/{analysis}` | `dea.history.show` | `DeaAnalysisController@historyShow` | `auth`, `role:admin,staff` | Detail hasil DEA tersimpan. |
| GET | `/dea/history/{analysis}/export` | `dea.history.export` | `DeaAnalysisController@historyExport` | `auth`, `role:admin,staff` | Export CSV hasil tersimpan. |
| DELETE | `/dea/history/{analysis}` | `dea.history.destroy` | `DeaAnalysisController@historyDestroy` | `auth`, `role:admin` | Optional delete sesi DEA. |
| GET | `/fleet-overview` | `fleet-overview.index` | `FleetOverviewController@index` | `auth`, `role:admin,staff` | Overview performa semua armada. |
| GET | `/fleet-overview/{armada}` | `fleet-overview.show` | `FleetOverviewController@show` | `auth`, `role:admin,staff` | Detail performa satu armada. |
| GET | `/fleet-overview/export` | `fleet-overview.export` | `FleetOverviewController@export` | `auth`, `role:admin,staff` | Optional export overview. |
| GET | `/fleet-overview/{armada}/export` | `fleet-overview.show.export` | `FleetOverviewController@showExport` | `auth`, `role:admin,staff` | Optional export detail. |

Catatan route:

- Jika ingin meminimalkan breaking change, pertahankan `/dea` dan `dea.index` sebagai alias/redirect ke `/dea/analysis`.
- Pastikan route `/fleet-overview/export` didefinisikan sebelum `/fleet-overview/{armada}` jika memakai URL tersebut agar `export` tidak dianggap parameter armada.

## 13. Controller Plan

### 13.1 `DashboardController` Baru

| Method | Responsibility | Data Queried | View |
|---|---|---|---|
| `index(Request $request)` | Menampilkan ringkasan operasional | Armada count/status, DO bulan ini, Maintenance bulan ini, recent DO, recent Maintenance, monthly aggregates | `dashboard` |

Validasi:

- Optional `month` atau `period` jika ditambahkan.
- Default ke bulan berjalan.

### 13.2 `DeaAnalysisController` Existing

| Method | Status | Responsibility |
|---|---|---|
| `index()` | Existing | DEA Analysis form. |
| `calculate(Request $request)` | Existing | Run DEA, call solver, simpan hasil. |
| `history(Request $request)` | Baru | List DEA analysis sessions. |
| `historyShow(DeaAnalysis $analysis)` | Baru | Show stored results. |
| `historyExport(DeaAnalysis $analysis)` | Baru | CSV stored results. |
| `historyDestroy(DeaAnalysis $analysis)` | Optional baru | Delete session admin-only. |

### 13.3 `FleetOverviewController` Baru

| Method | Responsibility | Data Queried | View |
|---|---|---|---|
| `index(Request $request)` | Aggregate performa armada | Armada, grouped DO, grouped Maintenance | `fleet_overview.index` |
| `show(Request $request, Armada $armada)` | Detail performa satu armada | One Armada, filtered DO, filtered Maintenance, clients, maintenance types | `fleet_overview.show` |
| `export(Request $request)` | Optional CSV overview | Same as index query | CSV response |
| `showExport(Request $request, Armada $armada)` | Optional CSV detail | Same as show query | CSV response |

## 14. Model and Relationship Plan

Tambahkan relasi hanya saat implementasi, bukan sekarang.

| Model | Relationship Plan |
|---|---|
| `Armada` | `deliveryOrders()` hasMany DeliveryOrder, `maintenances()` sudah ada. |
| `DeliveryOrder` | `armada()`, `client()`, `contract()`, `driver()` sudah ada. |
| `Maintenance` | `armada()`, `maintenanceType()` sudah ada. |
| `MaintenanceType` | Tambah `maintenances()` jika dibutuhkan. |
| `DeaAnalysis` | `results()` sudah ada, tambah `user()` belongsTo AppUser dengan `user_id`. |
| `DeaResult` | `analysis()` dan `armada()` sudah ada. |
| `AppUser` | `role()` sudah ada, optional `deaAnalyses()` hasMany. |
| `Role` | `users()` sudah ada. |
| `Client` | `contracts()` sudah ada, optional `deliveryOrders()` hasMany. |
| `Driver` | Optional `deliveryOrders()` hasMany. |

Catatan:

- Migrations memakai soft delete pada beberapa tabel, tetapi model belum memakai trait `SoftDeletes`. Jika implementasi membutuhkan exclude deleted konsisten, audit dan plan terpisah diperlukan.
- Jangan mengubah primary key karena semua tabel memakai `id`.

## 15. Query and Aggregation Plan

### 15.1 Dashboard

Input periode:

- Default: awal dan akhir bulan berjalan.
- Optional: `month=YYYY-MM`.

Query:

- Count total armada.
- Count active armada.
- Count maintenance armada.
- Count DO current month.
- Sum `delivery_orders.income`.
- Sum `delivery_orders.uang_jalan`.
- Sum `maintenances.biaya_maintenance`.
- Calculate:
  - `total_operational_expense = total_uang_jalan + total_maintenance_cost`.
  - `operational_margin = total_revenue - total_operational_expense`.
- Recent DO:
  - `DeliveryOrder::with(['client', 'armada'])->orderByDesc('delivery_date')->limit(5)->get()`.
- Recent Maintenance:
  - `Maintenance::with(['armada', 'maintenanceType'])->orderByDesc('maintenance_date')->limit(5)->get()`.

### 15.2 Fleet Overview

Input filter:

- `search`.
- `date_from`.
- `date_to`.
- `status_armada`.

DO aggregate:

- Filter `delivery_date` sesuai date range.
- Group by `armada_id`.
- Select:
  - `SUM(income) as total_revenue`.
  - `SUM(uang_jalan) as total_uang_jalan`.
  - `SUM(jarak) as total_distance`.
  - `COUNT(*) as total_delivery_orders`.

Maintenance aggregate:

- Filter `maintenance_date` sesuai date range.
- Group by `armada_id`.
- Select:
  - `SUM(biaya_maintenance) as total_maintenance_cost`.
  - `COUNT(*) as total_maintenance_records`.

Merge:

- Ambil armada sesuai search/status.
- Untuk tiap armada:
  - Ambil DO aggregate by id atau default zero.
  - Ambil maintenance aggregate by id atau default zero.
  - `total_expense = total_uang_jalan + total_maintenance_cost`.
  - `operational_margin = total_revenue - total_expense`.

Highlight:

- Top Revenue Fleet: max `total_revenue`.
- Highest Expense Fleet: max `total_expense`.
- Best Operational Margin Fleet: max `operational_margin`.

### 15.3 Fleet Detail

Input filter:

- `date_from`, `date_to`.
- `client_id` untuk DO.
- `do_status` untuk DO.
- `maintenance_type_id` untuk Maintenance.

Query DO:

- `where('armada_id', $armada->id)`.
- Apply date range on `delivery_date`.
- Apply `client_id`.
- Apply `status`.
- Eager load `client`.
- Paginate atau get sesuai volume data.

Query Maintenance:

- `where('armada_id', $armada->id)`.
- Apply date range on `maintenance_date`.
- Apply `maintenance_type_id`.
- Eager load `maintenanceType`.
- Paginate atau get sesuai volume data.

Aggregate:

- Dari query clone atau aggregate terpisah agar pagination tidak mengubah total.
- Hitung revenue, uang jalan, distance, DO count, maintenance cost, maintenance count.

### 15.4 DEA History

Query:

- `DeaAnalysis::with(['results.armada', 'user'])->withCount('results')`.
- Filter search:
  - `start_date like`.
  - `end_date like`.
  - `created_at like` jika perlu.
- Filter date range:
  - `created_at >= date_from`.
  - `created_at <= date_to`.
- Summary per row:
  - Average efficiency dari `results`.
  - Efficient count dari `efisiensi >= 1`.
  - Inefficient count dari `efisiensi < 1`.
  - Sum potential savings dari `potensi_penghematan`.

## 16. Migration and Database Change Plan

### 16.1 Preferred Approach

Tidak perlu membuat tabel baru untuk revisi ini.

Tabel existing sudah cukup:

- `dea_analyses` dan `dea_results` untuk DEA History.
- `delivery_orders`, `maintenances`, dan `armadas` untuk Fleet Overview.
- `app_users` dan `roles` untuk Created By dan RBAC.
- `clients`, `drivers`, `contracts`, `maintenance_types` untuk filter dan relasi.

### 16.2 Potensi Kebutuhan Migrasi

Migrasi hanya perlu dipertimbangkan jika saat implementasi ditemukan kebutuhan yang tidak bisa diturunkan dari data existing.

| Potensi Field | Tabel | Alasan | Rekomendasi |
|---|---|---|---|
| Foreign key `dea_analyses.user_id` ke `app_users.id` | `dea_analyses` | Saat ini `user_id` unsignedBigInteger nullable tanpa constraint | Tidak wajib untuk fitur. Bisa pakai relasi manual. Constraint boleh jadi improvement terpisah. |
| Snapshot fleet/plate pada `dea_results` | `dea_results` | Jika armada dihapus/diubah, history lama berubah tampilan | Tidak wajib sekarang. Gunakan relasi existing. Jika akurasi historis wajib, rencanakan migrasi terpisah. |
| Index date/armada | `delivery_orders`, `maintenances` | Performance data besar | Opsional jika data besar. Bukan kebutuhan awal. |

### 16.3 Keputusan

- Jangan buat migrasi dalam tahap implementasi pertama kecuali field benar-benar hilang.
- Gunakan existing table dan field.

## 17. Export CSV Plan

### 17.1 Pola Existing

- Existing export cenderung client-side dari tabel HTML.
- Angka currency/distance dibersihkan menjadi raw numeric.
- CSV memakai BOM UTF-8 agar aman dibuka di Excel.

### 17.2 Rekomendasi Export Baru

| Export | Pendekatan | Catatan |
|---|---|---|
| DEA History Detail | Server-side CSV lebih baik | Data lengkap satu analysis, tidak tergantung pagination. |
| Fleet Overview | Optional server-side | Harus menghormati filter search/status/date. |
| Fleet Detail | Optional server-side | Bisa export dua section: DO history dan Maintenance history, atau satu file dengan section terpisah. |

### 17.3 Aturan CSV

- Gunakan angka raw tanpa `Rp`, titik ribuan, atau `km`.
- Header kolom jelas.
- Sertakan period/filter di nama file jika memungkinkan.
- Hindari mencampur istilah net profit.
- Jika export client-side dipakai, pastikan hanya untuk tabel yang tidak dipaginasi server-side.

## 18. Testing Plan

| No | Feature | Scenario | Input | Expected Result | Role | Status |
|---:|---|---|---|---|---|---|
| 1 | Sidebar | Sidebar menampilkan struktur menu benar untuk Admin | Login Admin | Dashboard, DEA, Master Data, Operasional, Fleet Overview, Admin terlihat | Admin | Planned |
| 2 | Sidebar | Sidebar menampilkan struktur menu benar untuk Staff | Login Staff | Admin group tidak terlihat | Staff | Planned |
| 3 | RBAC | Staff tidak bisa akses Admin URL langsung | `/app_users` | 403 atau akses ditolak | Staff | Planned |
| 4 | Dashboard | Dashboard loads successfully | GET `/dashboard` | Halaman tampil tanpa error | Admin/Staff | Planned |
| 5 | Dashboard KPI | KPI menghitung data bulan berjalan | Data DO dan Maintenance bulan ini | Revenue, Uang Jalan, Maintenance Cost, Expense, Margin benar | Admin/Staff | Planned |
| 6 | Dashboard empty | Dashboard handle empty data | Database tanpa DO/Maintenance | Semua nilai 0, tidak error | Admin/Staff | Planned |
| 7 | Dashboard shortcut | Shortcut navigasi benar | Klik Add DO/Add Maintenance/Run DEA/Fleet Overview | Pindah ke halaman sesuai route | Admin/Staff | Planned |
| 8 | DEA Analysis | DEA tetap berjalan setelah sidebar dipisah | Pilih 2 armada dan periode valid | Hasil DEA tampil | Admin/Staff | Planned |
| 9 | DEA Analysis | Hasil tersimpan ke history | Run DEA valid | Row baru di `dea_analyses` dan `dea_results` | Admin/Staff | Planned |
| 10 | DEA History | History menampilkan sesi tersimpan | GET `/dea/history` | Tabel sesi tampil | Admin/Staff | Planned |
| 11 | DEA History | Filter history bekerja | Search/date range | Tabel sesuai filter | Admin/Staff | Planned |
| 12 | DEA Detail | Detail menampilkan stored results | Buka satu analysis | Tabel hasil sama dengan `dea_results` | Admin/Staff | Planned |
| 13 | DEA Detail | Detail tidak recalculate | Service Python dimatikan, buka detail | Detail tetap tampil | Admin/Staff | Planned |
| 14 | Fleet Overview | Aggregate performa benar | GET `/fleet-overview` | Revenue/expense/margin per armada benar | Admin/Staff | Planned |
| 15 | Fleet Overview | Date filter bekerja | `date_from`, `date_to` | Aggregate hanya periode tersebut | Admin/Staff | Planned |
| 16 | Fleet Overview | Status filter bekerja | `status_armada=aktif` | Hanya armada aktif tampil | Admin/Staff | Planned |
| 17 | Fleet Overview | Search bekerja | fleet number/plate | Row sesuai search | Admin/Staff | Planned |
| 18 | Fleet Detail | Detail armada tampil | GET `/fleet-overview/{armada}` | Header dan KPI armada tampil | Admin/Staff | Planned |
| 19 | Fleet Detail | Client filter bekerja | `client_id` | DO history dan aggregate DO sesuai client | Admin/Staff | Planned |
| 20 | Fleet Detail | DO status filter bekerja | `do_status` | DO history sesuai status | Admin/Staff | Planned |
| 21 | Fleet Detail | Maintenance type filter bekerja | `maintenance_type_id` | Maintenance history sesuai tipe | Admin/Staff | Planned |
| 22 | Calculation | Operational Margin benar | Revenue 10, expense 7 | Margin 3, warna positif | Admin/Staff | Planned |
| 23 | Empty aggregate | Armada tanpa maintenance | Armada punya DO tanpa maintenance | Maintenance cost 0, expense tetap benar | Admin/Staff | Planned |
| 24 | Empty aggregate | Armada tanpa delivery order | Armada tanpa DO | Revenue, distance, DO count 0 | Admin/Staff | Planned |
| 25 | Export CSV | Export bekerja jika dibuat | Klik export | File CSV angka raw sesuai filter | Admin/Staff | Planned |

## 19. Implementation Order

1. Inspect project structure.
2. Confirm routes, controllers, models, and views.
3. Inspect design reference.
4. Document design reference mapping.
5. Confirm database fields and relationships.
6. Plan sidebar restructure.
7. Plan Dashboard backend and UI.
8. Plan DEA History backend and UI.
9. Plan Fleet Overview backend and UI.
10. Plan Blade view structure.
11. Plan reusable UI components if duplication grows.
12. Plan routes and controllers.
13. Plan testing.
14. Plan documentation updates.
15. Define completion criteria.

Rekomendasi urutan implementasi teknis setelah plan ini:

1. Buat branch kerja.
2. Tambah `DashboardController`, route `/dashboard`, dan `dashboard.blade.php`.
3. Update root redirect dari `/` ke dashboard.
4. Update sidebar di `layouts/app.blade.php`.
5. Rapikan label DEA Analysis tanpa mengubah solver.
6. Tambah relasi `DeaAnalysis::user()`.
7. Tambah route dan method DEA History.
8. Buat view DEA History dan Detail.
9. Tambah `FleetOverviewController`.
10. Buat route dan view Fleet Overview index.
11. Buat Fleet Detail.
12. Tambah export CSV bila diperlukan.
13. Jalankan test manual black-box.
14. Update dokumentasi.

## 20. Risks and Mitigation

| Risiko | Dampak | Mitigasi |
|---|---|---|
| Aggregate salah karena join DO dan Maintenance langsung | Revenue/expense/margin berlipat ganda | Gunakan aggregate subquery terpisah lalu merge by `armada_id`. |
| Date filter tidak konsisten | Dashboard/Fleet/DEA menampilkan angka beda | Standarkan DO memakai `delivery_date`, Maintenance memakai `maintenance_date`. |
| Field DEA berbeda dari dokumentasi | History gagal tampil | Gunakan field aktual migration: `input_total_cost`, `output1_distance`, `output2_income`, `efisiensi`, `biaya_ideal`, `potensi_penghematan`. |
| Model belum memakai `SoftDeletes` meski migration punya `deleted_at` | Data terhapus mungkin tetap/berbeda perilakunya dari ekspektasi | Audit terpisah sebelum mengubah trait. Jangan ubah diam-diam dalam fitur ini. |
| Sidebar active state rusak | User bingung posisi menu | Pakai `request()->routeIs()` yang mencakup semua route group baru. |
| Design reference mencakup fitur unsupported | Scope melebar | Tandai fitur di luar scope, hanya ambil pola visual. |
| React/Recharts tidak cocok dengan Blade | Waktu implementasi membengkak | Gunakan HTML/Tailwind/Vanilla JS dulu; chart library opsional. |
| RBAC Staff/Admin bocor | Staff melihat/akses admin action | Pertahankan middleware, hide sidebar, cek role untuk delete. |
| MySQL vs PostgreSQL inkonsisten dokumentasi | Setup salah | Gunakan `.env` aktual: MySQL. Update dokumentasi setelah implementasi. |
| Terminologi net profit muncul | Interpretasi finansial salah | Gunakan `Operational Margin` atau `Margin Operasional` di semua UI/dokumen. |
| Data besar membuat tabel berat | Halaman lambat | Gunakan pagination untuk history dan detail tables. |
| Python service mati | DEA Analysis gagal | History detail tetap tidak tergantung service. Tampilkan error ramah pada Analysis. |

## 21. Catatan Penyesuaian UI/UX

- Design reference dibuat dengan React, Lucide React, shadcn-style components, dan Recharts. Aplikasi aktual memakai Laravel Blade, Tailwind CDN, dan Vanilla JS. Implementasi harus mengambil bahasa visualnya, bukan menyalin framework-nya.
- Sidebar reference sudah cocok secara struktur, tetapi route harus disesuaikan ke route Laravel.
- Reference memakai dummy data. Implementasi wajib memakai data real dari database.
- Chart di reference tidak wajib persis pada tahap awal. Chart placeholder yang rapi dapat digunakan dulu.
- Jika chart library ditambahkan, Chart.js lebih sederhana untuk Blade dibanding memindahkan Recharts.
- Jangan menambahkan live map, GPS tracking, route optimization, fuel automation, payroll, invoice, tax, full accounting, atau integrasi eksternal.
- Jika reference atau teks dummy menyiratkan profit, ubah menjadi `Operational Margin` atau `Margin Operasional`.
- Fleet Overview harus menjelaskan bahwa expense adalah `Uang Jalan + Maintenance Cost`, bukan semua biaya perusahaan.
- Admin menu pada reference harus tetap disembunyikan untuk Staff mengikuti sistem existing.
- Empty state harus terlihat profesional dan tidak menyalahkan user.

## 22. Dokumentasi yang Perlu Diperbarui

Setelah implementasi selesai, update dokumentasi berikut:

- `SYSTEM_DOCUMENTATION.md`
  - Update versi Laravel dari 11 menjadi 12 jika mengikuti `composer.json`.
  - Hilangkan/benarkan bagian PostgreSQL; konsistenkan ke MySQL.
  - Tambah modul Dashboard.
  - Tambah modul DEA History.
  - Tambah modul Fleet Overview dan Fleet Performance Detail.
  - Update struktur sidebar.
  - Tambah rumus Operational Margin.
  - Jelaskan bahwa DEA History tidak recalculate.
  - Tambah route baru.
  - Tambah export CSV baru jika diimplementasikan.
  - Tambah testing table hasil aktual.
- README jika ingin mengganti dari README Laravel default menjadi README proyek.
- Screenshot dokumentasi jika dibutuhkan untuk laporan tugas akhir.
- Catatan setup jika chart library baru ditambahkan.

## 23. Definition of Done

Revisi dianggap selesai jika:

- Sidebar structure updated according to required navigation.
- Dashboard displays operational summary and shortcuts.
- DEA Analysis remains functional.
- DEA History displays stored analysis sessions.
- DEA History Detail displays stored DEA results.
- Fleet Overview displays aggregate performance per armada.
- Fleet Performance Detail displays detailed DO and Maintenance history.
- Filters work correctly.
- Operational Margin calculation is consistent.
- RBAC is preserved.
- UI follows `design reference`.
- Empty data states are handled.
- Black-Box test scenarios are prepared.
- No unrelated features are added.
- No implementation is done during this planning task.

Catatan akhir untuk tahap planning ini: file ini adalah satu-satunya artifact yang dibuat untuk menjalankan `PROMPT.md`. Semua perubahan aplikasi harus dilakukan pada tahap implementasi berikutnya.
