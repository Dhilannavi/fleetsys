# BAB IV HASIL DAN PEMBAHASAN

## 4.1 Implementasi Sistem

Implementasi Sistem Manajemen Armada dilakukan untuk merealisasikan kebutuhan pengelolaan data operasional armada secara terintegrasi. Sistem menyediakan autentikasi, dashboard, pengelolaan data master, pencatatan aktivitas operasional, ringkasan armada, analisis efisiensi menggunakan DEA, riwayat analisis, serta administrasi pengguna.

Berdasarkan Tabel 4.1, sistem dibangun sebagai aplikasi web yang menghubungkan pencatatan operasional dengan proses analisis efisiensi. Pemisahan fungsi tersebut membuat data yang dicatat pada modul operasional dapat digunakan kembali sebagai data penelitian pada proses perhitungan DEA.

Tabel 4.1 Lingkungan Implementasi Sistem

| No | Komponen | Implementasi |
|---|---|---|
| 1 | Aplikasi web | Laravel dengan antarmuka Blade dan Tailwind CSS |
| 2 | Basis data | MySQL untuk menyimpan data master, operasional, dan riwayat hasil DEA |
| 3 | Modul analitik | Python FastAPI dan PuLP untuk menjalankan DEA BCC input-oriented |
| 4 | Pengguna | Admin dan Staff dengan pembatasan hak akses |
| 5 | Output sistem | Ringkasan armada, hasil DEA, peers, biaya ideal, dan potensi penghematan |

### 4.1.1 Implementasi Autentikasi dan Dashboard

Autentikasi digunakan sebagai mekanisme awal untuk memastikan hanya pengguna terdaftar yang dapat mengakses sistem. Pada Gambar 4.1 ditampilkan halaman login, sedangkan Gambar 4.2 memperlihatkan dashboard yang menjadi pusat informasi awal setelah pengguna berhasil masuk ke sistem.

[Gambar 4.1 Tampilan Halaman Login]

[Gambar 4.2 Tampilan Halaman Dashboard]

Dashboard menyajikan ringkasan jumlah armada, aktivitas delivery order, biaya operasional, pendapatan, dan aktivitas terbaru. Selain itu, sistem juga menyediakan pembatasan akses sebagaimana ditunjukkan pada Gambar 4.3 ketika pengguna tidak memiliki izin untuk membuka fitur tertentu.

[Gambar 4.3 Tampilan Halaman Akses Ditolak]

### 4.1.2 Implementasi Modul Data Master

Modul data master digunakan untuk mengelola data pendukung operasional yang menjadi dasar pencatatan aktivitas armada. Gambar 4.4 sampai Gambar 4.6 menunjukkan pengelolaan data client, mulai dari daftar data, penambahan data, sampai perubahan data client.

[Gambar 4.4 Tampilan Halaman Data Clients]

[Gambar 4.5 Tampilan Halaman Tambah Client]

[Gambar 4.6 Tampilan Halaman Ubah Client]

Data kontrak dikelola untuk mencatat hubungan kerja sama dengan client. Seperti ditunjukkan pada Gambar 4.7 sampai Gambar 4.9, sistem menyediakan halaman daftar kontrak, tambah kontrak, dan ubah kontrak sehingga data operasional pengiriman dapat dikaitkan dengan informasi kontrak yang relevan.

[Gambar 4.7 Tampilan Halaman Data Contracts]

[Gambar 4.8 Tampilan Halaman Tambah Contract]

[Gambar 4.9 Tampilan Halaman Ubah Contract]

Selain client dan kontrak, sistem juga menyediakan pengelolaan data driver. Gambar 4.10 sampai Gambar 4.12 memperlihatkan halaman daftar driver, tambah driver, dan ubah driver yang digunakan untuk menjaga kelengkapan data pengemudi.

[Gambar 4.10 Tampilan Halaman Data Drivers]

[Gambar 4.11 Tampilan Halaman Tambah Driver]

[Gambar 4.12 Tampilan Halaman Ubah Driver]

Data armada merupakan data utama yang berperan sebagai Decision Making Unit (DMU) pada proses DEA. Gambar 4.13 sampai Gambar 4.15 menunjukkan bahwa sistem menyediakan halaman daftar armada, tambah armada, dan ubah armada agar identitas kendaraan dapat dikelola secara terpusat.

[Gambar 4.13 Tampilan Halaman Data Armada]

[Gambar 4.14 Tampilan Halaman Tambah Armada]

[Gambar 4.15 Tampilan Halaman Ubah Armada]

### 4.1.3 Implementasi Modul Operasional Armada

Modul operasional armada mencatat aktivitas yang menjadi sumber variabel DEA. Pada Gambar 4.16 sampai Gambar 4.18 ditampilkan halaman Delivery Orders yang digunakan untuk mencatat data pengiriman, termasuk biaya jalan, kilometer tempuh, dan pendapatan.

[Gambar 4.16 Tampilan Halaman Delivery Orders]

[Gambar 4.17 Tampilan Halaman Tambah Delivery Order]

[Gambar 4.18 Tampilan Halaman Ubah Delivery Order]

Modul maintenance digunakan untuk mencatat biaya perawatan kendaraan. Gambar 4.19 dan Gambar 4.20 memperlihatkan halaman maintenance dan detail maintenance armada, sedangkan Gambar 4.21 dan Gambar 4.22 menunjukkan proses penambahan serta perubahan data maintenance.

[Gambar 4.19 Tampilan Halaman Maintenance]

[Gambar 4.20 Tampilan Halaman Detail Maintenance Armada]

Pemisahan antara halaman daftar, detail, tambah, dan ubah membuat pencatatan maintenance dapat dilakukan secara lebih terstruktur. Data maintenance tersebut kemudian digunakan sebagai salah satu komponen biaya operasional dalam proses DEA.

[Gambar 4.21 Tampilan Halaman Tambah Maintenance]

[Gambar 4.22 Tampilan Halaman Ubah Maintenance]

### 4.1.4 Implementasi Modul Ringkasan Armada

Ringkasan armada disediakan untuk membantu pengguna melihat kondisi dan histori operasional kendaraan secara cepat. Gambar 4.23 memperlihatkan halaman Fleet Overview, sedangkan Gambar 4.24 menampilkan detail armada yang berisi informasi lebih spesifik mengenai kendaraan.

[Gambar 4.23 Tampilan Halaman Fleet Overview]

[Gambar 4.24 Tampilan Halaman Detail Fleet Overview]

### 4.1.5 Implementasi Modul Analisis DEA

Modul Analisis DEA merupakan bagian utama yang menghubungkan data operasional dengan proses evaluasi efisiensi kendaraan. Gambar 4.25 menunjukkan halaman DEA Analysis yang digunakan untuk memilih periode dan armada yang akan dianalisis sebagai DMU.

[Gambar 4.25 Tampilan Halaman DEA Analysis]

Setelah analisis dijalankan, sistem menampilkan hasil perhitungan seperti skor efisiensi, status, peers, biaya ideal, dan potensi penghematan. Tampilan hasil tersebut diperlihatkan pada Gambar 4.26.

[Gambar 4.26 Tampilan Hasil Analisis DEA]

Agar hasil analisis dapat ditinjau kembali, sistem menyimpan riwayat analisis. Gambar 4.27 menunjukkan halaman DEA History, sedangkan Gambar 4.28 memperlihatkan detail riwayat analisis yang telah tersimpan.

[Gambar 4.27 Tampilan Halaman DEA History]

[Gambar 4.28 Tampilan Halaman Detail DEA History]

Kode Program 4.1 menampilkan potongan implementasi inti perhitungan DEA pada sistem. Potongan kode disajikan dalam bentuk gambar agar lebih mudah dibaca saat dimasukkan ke laporan, dengan fokus pada pembentukan model BCC input-oriented, pengambilan peers, serta penghitungan biaya ideal dan potensi penghematan.

Kode Program 4.1 Potongan Implementasi Perhitungan DEA

![Kode Program 4.1 Potongan Implementasi Perhitungan DEA](laporan_assets/kode_program_4_1_dea_snappify.png)

Kode Program 4.1 memperlihatkan implementasi inti model DEA BCC input-oriented pada sistem. Potongan kode tersebut terdiri dari dua bagian, yaitu pembentukan model optimasi pada layanan Python dan pengolahan hasil perhitungan pada sisi Laravel. Bagian Python digunakan untuk membentuk fungsi tujuan, kendala input, kendala output, kendala convexity/VRS, serta proses penyelesaian model menggunakan solver linear programming. Bagian Laravel digunakan untuk membaca nilai efisiensi yang dihasilkan solver, kemudian menghitung biaya ideal dan potensi penghematan agar hasil perhitungan dapat ditampilkan sebagai informasi evaluasi armada.
Secara matematis, potongan kode tersebut mengimplementasikan model DEA BCC input-oriented sebagai berikut:

**Rumus yang diimplementasikan pada kode:**

- Minimasi: θ
- Kendala input: Σ(j=1 sampai n) λⱼ xᵢⱼ ≤ θ xᵢₖ
- Kendala output: Σ(j=1 sampai n) λⱼ yᵣⱼ ≥ yᵣₖ
- Kendala convexity/VRS: Σ(j=1 sampai n) λⱼ = 1
- Kendala non-negativity: λⱼ ≥ 0
- Biaya Ideal = θ × Biaya Aktual
- Potensi Penghematan = Biaya Aktual − Biaya Ideal

**Pemetaan kode terhadap rumus dan proses sistem:**

1. Pertama, variabel theta pada kode merepresentasikan θ, yaitu skor efisiensi relatif DMU yang sedang dievaluasi. Karena model yang digunakan berorientasi input, nilai θ dicari sekecil mungkin pada rentang 0 sampai 1. Jika θ bernilai 1, armada berada pada frontier efisiensi relatif. Jika θ lebih kecil dari 1, armada tersebut masih memiliki peluang pengurangan input biaya dengan tetap mempertahankan output yang sama.
2. Kedua, variabel lamda pada kode merepresentasikan λⱼ, yaitu bobot kombinasi armada pembanding. Nilai λⱼ digunakan untuk membentuk frontier efisiensi dari armada lain yang menjadi referensi. Pada sistem, nilai λⱼ yang lebih besar dari ambang 0,001 dibaca sebagai peers, sehingga armada yang belum efisien dapat diketahui armada pembandingnya.
3. Ketiga, baris kendala input pada kode membandingkan kombinasi biaya operasional armada pembanding dengan biaya armada yang sedang dievaluasi setelah dikalikan θ. Hal ini sesuai dengan karakter model input-oriented karena model berusaha mencari tingkat biaya minimum yang masih memungkinkan output armada tetap dipertahankan.
4. Keempat, dua baris kendala output memastikan bahwa kombinasi output armada pembanding tidak boleh lebih kecil daripada output armada yang dievaluasi. Pada penelitian ini, output pertama adalah kilometer tempuh dan output kedua adalah pendapatan. Dengan demikian, pengurangan biaya yang dihitung oleh model tidak boleh mengorbankan capaian kilometer tempuh dan pendapatan.
5. Kelima, kendala jumlah λⱼ = 1 menunjukkan bahwa model yang digunakan adalah BCC atau Variable Returns to Scale (VRS). Kendala ini penting karena armada dapat memiliki skala operasional yang berbeda, sehingga perbandingan efisiensi tidak diasumsikan selalu berada pada skala konstan.
6. Keenam, setelah solver menghasilkan nilai θ, sistem menghitung biaya ideal dengan mengalikan θ terhadap biaya aktual. Selisih antara biaya aktual dan biaya ideal kemudian ditampilkan sebagai potensi penghematan. Oleh karena itu, hasil yang muncul pada halaman DEA bukan hanya skor efisiensi, tetapi juga informasi biaya ideal, peers, dan potensi penghematan yang lebih mudah dipahami pengguna.
### 4.1.6 Implementasi Modul Administrasi

Modul administrasi digunakan untuk mengelola pengguna dan hak akses. Gambar 4.29 sampai Gambar 4.31 menunjukkan halaman Users, tambah user, dan ubah user yang digunakan admin untuk mengelola akun pengguna sistem.

[Gambar 4.29 Tampilan Halaman Users]

[Gambar 4.30 Tampilan Halaman Tambah User]

[Gambar 4.31 Tampilan Halaman Ubah User]

Pengaturan role digunakan untuk membedakan kewenangan pengguna. Gambar 4.32 sampai Gambar 4.34 memperlihatkan halaman Roles, tambah role, dan ubah role sehingga sistem dapat membatasi akses antara Admin dan Staff sesuai kebutuhan.

[Gambar 4.32 Tampilan Halaman Roles]

[Gambar 4.33 Tampilan Halaman Tambah Role]

[Gambar 4.34 Tampilan Halaman Ubah Role]

Selain pengguna dan role, sistem juga menyediakan pengelolaan jenis maintenance. Gambar 4.35 sampai Gambar 4.37 menampilkan halaman Maintenance Types, tambah maintenance type, dan ubah maintenance type yang digunakan untuk menjaga konsistensi kategori perawatan kendaraan.

[Gambar 4.35 Tampilan Halaman Maintenance Types]

[Gambar 4.36 Tampilan Halaman Tambah Maintenance Type]

[Gambar 4.37 Tampilan Halaman Ubah Maintenance Type]

## 4.2 Hasil Perhitungan DEA

### 4.2.1 Data Penelitian

Data penelitian yang digunakan pada proses DEA merupakan data operasional armada periode Januari sampai Juni 2025. Setiap armada diperlakukan sebagai DMU, dengan satu variabel input berupa total biaya operasional dan dua variabel output berupa kilometer tempuh serta pendapatan. Berdasarkan Tabel 4.2, terdapat 10 armada yang dianalisis dengan total kilometer tempuh, pendapatan, biaya aktual, dan biaya ideal yang berbeda.

Tabel 4.2 Ringkasan Data Penelitian

| No | Komponen | Nilai |
|---|---|---|
| 1 | Periode analisis | Januari sampai Juni 2025 |
| 2 | Jumlah DMU | 10 armada |
| 3 | Total kilometer tempuh | 142.447 km |
| 4 | Total pendapatan | Rp 2.249.650.000 |
| 5 | Total biaya aktual | Rp 1.650.402.634 |
| 6 | Total biaya ideal | Rp 1.550.210.294 |
| 7 | Jumlah armada efisien | 4 armada |
| 8 | Jumlah armada belum efisien | 6 armada |
| 9 | Rata-rata skor efisiensi | 0,9425 |

Ringkasan pada Tabel 4.2 menunjukkan bahwa data penelitian sudah memuat komponen yang dibutuhkan dalam model DEA BCC input-oriented. Dengan demikian, perhitungan dapat dilakukan karena setiap DMU memiliki nilai input dan output yang dapat dibandingkan secara relatif.

### 4.2.2 Agregasi Variabel Input dan Output DEA

Agregasi variabel dilakukan dengan menggabungkan biaya jalan dan biaya maintenance sebagai total biaya operasional. Kilometer tempuh dan pendapatan diperoleh dari data operasional pengiriman pada periode analisis. Tabel 4.3 menunjukkan hasil agregasi input dan output yang digunakan sebagai dasar perhitungan DEA.

Tabel 4.3 Agregasi Variabel Input dan Output DEA

| No | DMU | No. Polisi | Biaya Aktual | Km Tempuh | Pendapatan |
|---|---|---|---|---|---|
| 1 | FSLG-0002 | B 9402 KXT | Rp 153.197.792 | 15.778 | Rp 242.350.000 |
| 2 | FSLG-0004 | B 9703 KXT | Rp 166.545.496 | 16.261 | Rp 254.200.000 |
| 3 | FSLG-0010 | B 9237 KYY | Rp 146.386.263 | 13.651 | Rp 216.400.000 |
| 4 | TRWB-0009 | B 9601 KEU | Rp 202.748.889 | 17.582 | Rp 281.650.000 |
| 5 | FSLG-0008 | B 9246 KXT | Rp 149.746.669 | 14.000 | Rp 222.650.000 |
| 6 | FSLG-0001 | B 9400 KXT | Rp 151.288.421 | 13.897 | Rp 216.850.000 |
| 7 | FSLG-0006 | B 9239 KXT | Rp 154.032.980 | 12.056 | Rp 190.600.000 |
| 8 | FSLG-0005 | B 9705 KXT | Rp 162.571.535 | 13.831 | Rp 217.250.000 |
| 9 | FSLG-0007 | B 9991 KXS | Rp 179.773.266 | 12.513 | Rp 200.000.000 |
| 10 | FSLG-0003 | B 9702 KXT | Rp 184.111.323 | 12.878 | Rp 207.700.000 |

Berdasarkan Tabel 4.3, setiap armada memiliki kombinasi biaya, kilometer tempuh, dan pendapatan yang berbeda. Perbedaan kombinasi tersebut menjadi dasar bagi DEA untuk membandingkan efisiensi relatif antararmada.

### 4.2.3 Hasil Analisis Efisiensi Armada

Hasil analisis efisiensi armada disajikan pada Tabel 4.4. Skor efisiensi 1,0000 menunjukkan bahwa armada berada pada frontier efisiensi relatif, sedangkan skor di bawah 1,0000 menunjukkan armada masih memiliki potensi perbaikan biaya operasional berdasarkan pembandingnya.

Tabel 4.4 Hasil Analisis Efisiensi Armada

| No | DMU | Peers | Biaya Ideal | Skor | Status |
|---|---|---|---|---|---|
| 1 | FSLG-0002 | FSLG-0002 | Rp 153.197.792 | 1,0000 | Efisien |
| 2 | FSLG-0004 | FSLG-0004 | Rp 166.545.496 | 1,0000 | Efisien |
| 3 | FSLG-0010 | FSLG-0010 | Rp 146.386.263 | 1,0000 | Efisien |
| 4 | TRWB-0009 | TRWB-0009 | Rp 202.748.889 | 1,0000 | Efisien |
| 5 | FSLG-0008 | FSLG-0002, FSLG-0010 | Rp 148.024.582 | 0,9885 | Tidak Efisien |
| 6 | FSLG-0001 | FSLG-0002, FSLG-0010 | Rp 147.173.376 | 0,9728 | Tidak Efisien |
| 7 | FSLG-0006 | FSLG-0010 | Rp 146.392.944 | 0,9504 | Tidak Efisien |
| 8 | FSLG-0005 | FSLG-0002, FSLG-0010 | Rp 146.964.668 | 0,9040 | Tidak Efisien |
| 9 | FSLG-0007 | FSLG-0010 | Rp 146.389.371 | 0,8143 | Tidak Efisien |
| 10 | FSLG-0003 | FSLG-0010 | Rp 146.386.913 | 0,7951 | Tidak Efisien |

Tabel 4.4 menunjukkan bahwa FSLG-0002, FSLG-0004, FSLG-0010, dan TRWB-0009 memperoleh skor 1,0000 sehingga menjadi armada efisien relatif. Armada lain memperoleh skor di bawah 1,0000 dan memiliki peers sebagai referensi perbaikan.

### 4.2.4 Interpretasi Awal Hasil Perhitungan DEA

Interpretasi awal hasil perhitungan menunjukkan bahwa efisiensi armada tidak hanya ditentukan oleh besarnya pendapatan atau jarak tempuh secara terpisah, tetapi oleh hubungan relatif antara biaya operasional sebagai input dan dua output yang dihasilkan. Armada dengan skor 1,0000 menjadi pembanding karena mampu mempertahankan hubungan input-output yang lebih baik dibandingkan armada lainnya pada data yang digunakan.

Armada dengan skor di bawah 1,0000 tidak langsung dapat dinyatakan buruk secara absolut, karena DEA bersifat relatif terhadap armada dan periode yang dianalisis. Namun, skor tersebut mengindikasikan adanya peluang pengendalian biaya agar output yang sama dapat dicapai dengan input yang lebih rendah.

## 4.3 Pengujian dan Evaluasi

### 4.3.1 Pengujian Black-Box

Pengujian Black-Box dilakukan untuk memastikan bahwa fungsi utama sistem berjalan sesuai hasil yang diharapkan dari sudut pandang pengguna. Skenario pengujian mencakup autentikasi, pengelolaan data master, pengelolaan operasional armada, pembatasan hak akses, dan proses analisis DEA. Hasil pengujian tersebut dirangkum pada Tabel 4.5.

Tabel 4.5 Hasil Pengujian Black-Box

| No | Modul | Skenario Pengujian | Hasil yang Diharapkan | Hasil Aktual | Status |
|---|---|---|---|---|---|
| 1 | Login | Melakukan login | Sistem dapat memverifikasi akun dan menampilkan dashboard | Sesuai hasil yang diharapkan | Berhasil |
| 2 | Logout | Melakukan logout | Sistem mengakhiri sesi pengguna dan kembali ke halaman login | Sesuai hasil yang diharapkan | Berhasil |
| 3 | Client | Mengelola data client | Data client dapat ditambah, diubah, dihapus, dan ditampilkan | Sesuai hasil yang diharapkan | Berhasil |
| 4 | Contract | Mengelola data kontrak | Data kontrak dapat ditambah, diubah, dihapus, dan ditampilkan | Sesuai hasil yang diharapkan | Berhasil |
| 5 | Delivery Order | Mengelola data delivery order | Data delivery order dapat ditambah, diubah, dihapus, dan ditampilkan | Sesuai hasil yang diharapkan | Berhasil |
| 6 | Armada | Mengelola data armada | Data armada dapat ditambah, diubah, dihapus, dan ditampilkan | Sesuai hasil yang diharapkan | Berhasil |
| 7 | Driver | Mengelola data driver | Data driver dapat ditambah, diubah, dihapus, dan ditampilkan | Sesuai hasil yang diharapkan | Berhasil |
| 8 | Maintenance | Mengelola data maintenance | Data maintenance dapat ditambah, diubah, dihapus, dan ditampilkan | Sesuai hasil yang diharapkan | Berhasil |
| 9 | User | Mengelola data user | Admin dapat menambah, mengubah, menghapus, dan menampilkan data user | Sesuai hasil yang diharapkan | Berhasil |
| 10 | Hak Akses | Membatasi hak akses pengguna | Sistem membedakan akses antara Admin dan Staff | Sesuai hasil yang diharapkan | Berhasil |
| 11 | DEA | Memilih periode analisis DEA | Sistem dapat menerima input tanggal awal dan tanggal akhir analisis | Sesuai hasil yang diharapkan | Berhasil |
| 12 | DEA | Memilih armada untuk analisis DEA | Sistem dapat menerima daftar armada sebagai DMU yang dianalisis | Sesuai hasil yang diharapkan | Berhasil |
| 13 | DEA | Menjalankan analisis DEA | Sistem dapat memproses data biaya operasional, kilometer tempuh, dan pendapatan | Sesuai hasil yang diharapkan | Berhasil |
| 14 | DEA | Menampilkan hasil analisis DEA | Sistem menampilkan skor efisiensi, status, peers, biaya ideal, dan potensi penghematan | Sesuai hasil yang diharapkan | Berhasil |

Berdasarkan Tabel 4.5, seluruh skenario pengujian memperoleh status berhasil. Hasil tersebut menunjukkan bahwa fungsi utama sistem, termasuk proses pemilihan periode DEA, pemilihan armada sebagai DMU, eksekusi analisis, dan penampilan hasil DEA, telah berjalan sesuai kebutuhan fungsional yang diuji.

### 4.3.2 Validasi Hasil Perhitungan DEA Menggunakan MaxDEA

Validasi perhitungan DEA dilakukan dengan membandingkan skor efisiensi yang dihasilkan sistem dengan skor pembanding dari MaxDEA. Perbandingan pada Tabel 4.6 menunjukkan bahwa hasil sistem konsisten dengan hasil MaxDEA. Selisih yang muncul hanya berasal dari pembulatan angka desimal.

Tabel 4.6 Validasi Hasil DEA Menggunakan MaxDEA

| No | DMU | Hasil Sistem | Hasil MaxDEA | Selisih | Keterangan |
|---|---|---|---|---|---|
| 1 | FSLG-0002 | 1,0000 | 1,000000 | 0,000000 | Sesuai |
| 2 | FSLG-0004 | 1,0000 | 1,000000 | 0,000000 | Sesuai |
| 3 | FSLG-0010 | 1,0000 | 1,000000 | 0,000000 | Sesuai |
| 4 | TRWB-0009 | 1,0000 | 1,000000 | 0,000000 | Sesuai |
| 5 | FSLG-0008 | 0,9885 | 0,988515 | 0,000015 | Sesuai |
| 6 | FSLG-0001 | 0,9728 | 0,972804 | 0,000004 | Sesuai |
| 7 | FSLG-0006 | 0,9504 | 0,950357 | 0,000043 | Sesuai |
| 8 | FSLG-0005 | 0,9040 | 0,903988 | 0,000012 | Sesuai |
| 9 | FSLG-0007 | 0,8143 | 0,814283 | 0,000017 | Sesuai |
| 10 | FSLG-0003 | 0,7951 | 0,795096 | 0,000004 | Sesuai |

Tabel 4.6 memperlihatkan bahwa skor efisiensi sistem dan MaxDEA memiliki nilai yang sama secara substantif. Dengan demikian, implementasi perhitungan DEA pada sistem dapat dinyatakan konsisten dengan alat pembanding untuk data penelitian yang digunakan.

### 4.3.3 Evaluasi Kesesuaian Sistem dengan Kebutuhan Pengguna

Evaluasi kesesuaian sistem dilakukan dengan menghubungkan hasil implementasi, pengujian Black-Box, dan validasi DEA. Sistem telah menyediakan fungsi pengelolaan data operasional, proses analisis efisiensi, penyimpanan riwayat, serta penyajian informasi hasil analisis. Kesesuaian ini menunjukkan bahwa sistem dapat digunakan sebagai alat bantu evaluasi efisiensi armada, bukan hanya sebagai aplikasi pencatatan data.

## 4.4 Pembahasan

### 4.4.1 Pembahasan Implementasi Sistem

Implementasi sistem menunjukkan bahwa kebutuhan pengelolaan armada dapat ditangani melalui modul yang saling terhubung. Data master menyediakan identitas dasar, modul delivery order dan maintenance menjadi sumber data operasional, sedangkan modul DEA menggunakan data tersebut sebagai input analisis. Dengan alur tersebut, sistem tidak hanya menyimpan data, tetapi juga mengolah data operasional menjadi informasi efisiensi yang dapat digunakan untuk evaluasi.

Hasil pengujian Black-Box yang seluruhnya berhasil memperkuat bahwa fungsi utama sistem sudah berjalan sesuai kebutuhan yang diuji. Hal ini menjawab rumusan masalah pertama mengenai rancang bangun sistem manajemen armada dan rumusan masalah ketiga mengenai pengujian sistem.

### 4.4.2 Pembahasan Efisiensi Armada

![Gambar 4.38 memperlihatkan pola skor efisiensi setiap armada. Armada dengan skor 1,0000 berada pada frontier efisiensi relatif, sedangkan armada dengan skor di bawah 1,0000 menunjukkan adanya potensi perbaikan input biaya berdasarkan data operasional yang digunakan.](laporan_assets/grafik_skor_efisiensi_armada.png)

Gambar 4.38 memperlihatkan pola skor efisiensi setiap armada. Armada dengan skor 1,0000 berada pada frontier efisiensi relatif, sedangkan armada dengan skor di bawah 1,0000 menunjukkan adanya potensi perbaikan input biaya berdasarkan data operasional yang digunakan.

![Gambar 4.38 Grafik Skor Efisiensi Armada](laporan_assets/grafik_skor_efisiensi_armada.png)

Gambar 4.38 Grafik Skor Efisiensi Armada

Berdasarkan Gambar 4.38, terdapat 4 armada efisien dan 6 armada yang belum efisien secara relatif. Armada FSLG-0003 memiliki skor terendah, yaitu 0.7951. Nilai tersebut mengindikasikan bahwa penggunaan biaya operasional pada armada tersebut belum sebanding dengan output kilometer tempuh dan pendapatan jika dibandingkan dengan armada pembanding pada periode analisis.

![Gambar 4.39 memperlihatkan perbandingan biaya aktual dan biaya ideal. Perbedaan antara kedua nilai tersebut menjadi dasar untuk melihat seberapa besar input biaya yang masih dapat ditekan menurut model DEA input-oriented.](laporan_assets/grafik_biaya_aktual_ideal.png)

Gambar 4.39 memperlihatkan perbandingan biaya aktual dan biaya ideal. Perbedaan antara kedua nilai tersebut menjadi dasar untuk melihat seberapa besar input biaya yang masih dapat ditekan menurut model DEA input-oriented.

![Gambar 4.39 Grafik Perbandingan Biaya Aktual dan Biaya Ideal](laporan_assets/grafik_biaya_aktual_ideal.png)

Gambar 4.39 Grafik Perbandingan Biaya Aktual dan Biaya Ideal

Pada Gambar 4.39, armada efisien memiliki biaya aktual yang sama dengan biaya ideal karena skor efisiensinya bernilai 1,0000. Sebaliknya, armada yang belum efisien memiliki biaya aktual lebih tinggi daripada biaya ideal. Pola tersebut menunjukkan bahwa model DEA memberikan estimasi input minimum relatif yang masih memungkinkan output dipertahankan.

### 4.4.3 Pembahasan Peers dan Potensi Penghematan

Peers pada hasil DEA berfungsi sebagai armada pembanding bagi DMU yang belum efisien. Berdasarkan Tabel 4.4, beberapa armada belum efisien menggunakan FSLG-0010 sebagai peer utama, sedangkan armada lain menggunakan kombinasi FSLG-0002 dan FSLG-0010. Informasi ini dapat membantu perusahaan memahami armada mana yang menjadi referensi efisiensi pada data penelitian.

![Gambar 4.40 menunjukkan potensi penghematan setiap armada berdasarkan selisih antara biaya aktual dan biaya ideal. Grafik ini membantu memprioritaskan armada yang perlu dievaluasi lebih lanjut.](laporan_assets/grafik_potensi_penghematan_armada.png)

Gambar 4.40 menunjukkan potensi penghematan setiap armada berdasarkan selisih antara biaya aktual dan biaya ideal. Grafik ini membantu memprioritaskan armada yang perlu dievaluasi lebih lanjut.

![Gambar 4.40 Grafik Potensi Penghematan Armada](laporan_assets/grafik_potensi_penghematan_armada.png)

Gambar 4.40 Grafik Potensi Penghematan Armada

Berdasarkan Gambar 4.40, potensi penghematan terbesar terdapat pada FSLG-0003 dengan estimasi sekitar Rp 37.724.410. Secara total, potensi penghematan pada data penelitian mencapai Rp 100.192.340. Nilai tersebut perlu dipahami sebagai estimasi berbasis model DEA, bukan keputusan final untuk langsung memangkas biaya.

### 4.4.4 Keterbatasan Sistem dan Analisis

Keterbatasan sistem dan analisis dalam penelitian ini perlu dipahami sebagai batas ruang lingkup penelitian. Pertama, hasil DEA bersifat relatif terhadap armada dan periode yang dianalisis sehingga tidak dapat digeneralisasi ke seluruh kondisi operasional di luar data penelitian. Kedua, variabel DEA dibatasi pada biaya operasional, kilometer tempuh, dan pendapatan sehingga faktor konsumsi BBM, waktu tempuh, kapasitas muatan, kondisi rute, kemacetan, cuaca, dan kondisi medan belum digunakan.

Ketiga, sistem belum mencakup live GPS tracking dan optimasi rute sehingga analisis belum mengevaluasi posisi real-time atau pemilihan rute terbaik. Keempat, potensi penghematan merupakan estimasi model DEA dan masih perlu dikaji bersama kondisi operasional lapangan. Kelima, hasil analisis bergantung pada kelengkapan dan ketepatan data operasional yang dicatat. Keenam, pengujian berfokus pada Black-Box Testing dan validasi perhitungan DEA, belum mencakup pengujian performa server, keamanan, atau stress testing.

# BAB V PENUTUP

## 5.1 Kesimpulan

Berdasarkan hasil implementasi sistem, perhitungan DEA, pengujian, validasi, dan pembahasan, kesimpulan penelitian ini adalah sebagai berikut:

1. Sistem Manajemen Armada berbasis web telah berhasil dibangun untuk mendukung pengelolaan data operasional armada secara terintegrasi. Sistem menyediakan modul autentikasi, dashboard, data master, delivery order, maintenance, fleet overview, analisis DEA, riwayat analisis, dan administrasi pengguna. Implementasi ini menjawab kebutuhan rancang bangun sistem yang mampu mengelola data operasional sebagai dasar evaluasi efisiensi kendaraan.
2. Metode Data Envelopment Analysis model BCC input-oriented telah diterapkan untuk menganalisis efisiensi armada berdasarkan input biaya operasional dan output kilometer tempuh serta pendapatan. Dari 10 armada yang dianalisis, 4 armada berada pada frontier efisiensi relatif, sedangkan 6 armada lainnya memiliki potensi perbaikan. Hasil DEA juga menghasilkan peers, biaya ideal, dan potensi penghematan yang dapat digunakan sebagai informasi pendukung evaluasi armada.
3. Pengujian Black-Box menunjukkan bahwa seluruh skenario pengujian yang dilakukan memperoleh status berhasil. Validasi menggunakan MaxDEA menunjukkan bahwa skor efisiensi yang dihasilkan sistem konsisten dengan hasil pembanding, dengan selisih yang hanya berkaitan dengan pembulatan angka desimal. Dengan demikian, sistem telah mampu menjalankan fungsi pengelolaan data, proses analisis DEA, penyimpanan hasil, dan penyajian informasi efisiensi kendaraan sesuai kebutuhan yang diuji.
## 5.2 Saran

Berdasarkan keterbatasan sistem dan analisis, saran pengembangan yang dapat dilakukan adalah sebagai berikut:

1. Penelitian selanjutnya dapat menambahkan variabel seperti konsumsi BBM, waktu tempuh, kapasitas muatan, kondisi rute, kemacetan, cuaca, dan kondisi medan agar analisis efisiensi dapat menggambarkan kondisi operasional armada secara lebih lengkap.
2. Sistem dapat dikembangkan dengan integrasi GPS atau live tracking agar pemantauan posisi armada dapat dilakukan secara real-time dan dapat mendukung analisis operasional yang lebih detail.
3. Pengembangan fitur optimasi rute dapat dipertimbangkan agar sistem tidak hanya mengevaluasi efisiensi berdasarkan data historis, tetapi juga membantu perencanaan operasional sebelum pengiriman dilakukan.
4. Pengujian performa server, keamanan, stress testing, dan usability perlu dilakukan pada pengembangan berikutnya agar sistem lebih siap digunakan pada lingkungan operasional yang lebih luas.
5. Model DEA dapat dikembangkan menggunakan pendekatan lain seperti CCR, SBM, super-efficiency, atau window DEA agar perusahaan memperoleh perspektif efisiensi yang lebih beragam.
6. Dashboard analitik dapat diperluas dengan tren efisiensi per periode, histori potensi penghematan, dan visualisasi perbandingan antararmada agar hasil analisis lebih mudah digunakan dalam pengambilan keputusan manajerial.