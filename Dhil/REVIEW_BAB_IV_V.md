# Review BAB IV dan BAB V

## 1. Kesesuaian Rumusan Masalah

| No | Rumusan Masalah | Bagian yang Menjawab | Status | Catatan Perbaikan |
|---|---|---|---|---|
| 1 | Merancang dan membangun sistem manajemen armada berbasis web yang mampu mengelola data operasional armada secara terintegrasi. | 4.1, 4.4.1, 5.1 poin 1 | Sesuai | Narasi 4.1 dan 4.4.1 diperkuat agar tidak hanya menjelaskan tampilan, tetapi juga menjelaskan integrasi data operasional. |
| 2 | Menerapkan DEA BCC input-oriented untuk mengevaluasi efisiensi kendaraan berdasarkan biaya operasional, kilometer tempuh, dan pendapatan. | 4.2, 4.4.2, 4.4.3, 5.1 poin 2 | Sesuai | Narasi 4.2 diperbaiki agar lebih berfokus pada hasil perhitungan dan interpretasi akademik. |
| 3 | Menunjukkan hasil pengujian sistem dan validasi DEA sesuai kebutuhan pengguna. | 4.3, 4.4.4, 5.1 poin 3 | Perlu dilengkapi data | Kesimpulan tidak lagi menyatakan pengujian berhasil/valid karena bukti Black-Box Testing aktual dan hasil MaxDEA belum tersedia. |

## 2. Kesesuaian Tujuan Penelitian

| No | Tujuan Penelitian | Bagian yang Mendukung | Status | Catatan Perbaikan |
|---|---|---|---|---|
| 1 | Merancang dan membangun sistem manajemen armada berbasis web terintegrasi. | 4.1 dan 5.1 poin 1 | Sesuai | Modul sistem dijelaskan sebagai bukti pemenuhan kebutuhan pengelolaan data operasional. |
| 2 | Menerapkan DEA BCC input-oriented untuk evaluasi efisiensi kendaraan. | 4.2, 4.4.2, 4.4.3, dan 5.1 poin 2 | Sesuai | DEA dijelaskan dari sisi input, output, DMU, skor efisiensi, peers, biaya ideal, dan potensi penghematan. |
| 3 | Melakukan pengujian sistem dan validasi DEA. | 4.3 dan 5.1 poin 3 | Perlu data tambahan | Format pengujian dan validasi disediakan, tetapi hasil aktual belum tersedia. |

## 3. Kesesuaian BAB III dengan BAB IV

| No | Metodologi/Rancangan BAB III | Bukti pada BAB IV | Status | Catatan |
|---|---|---|---|---|
| 1 | Waterfall: requirement, design, implementation, verification, maintenance. | 4.1 dan 4.3 | Sesuai | BAB IV menunjukkan hasil implementasi dan rancangan pengujian. |
| 2 | Kebutuhan fungsional login, data master, delivery order, maintenance, DEA, riwayat. | 4.1.1 sampai 4.1.6 | Sesuai | Setiap modul dijelaskan sebagai hasil implementasi. |
| 3 | DMU berupa armada trucking. | 4.2.1 dan 4.2.3 | Sesuai | Data penelitian menyebut 10 armada sebagai DMU. |
| 4 | Input DEA berupa biaya operasional; output berupa kilometer tempuh dan pendapatan. | 4.2.2 | Sesuai | Agregasi input dan output dijelaskan secara akademik. |
| 5 | Pengujian Black-Box dan validasi MaxDEA. | 4.3.1 dan 4.3.2 | Perlu data aktual | Tabel pengujian dan validasi disediakan sebagai placeholder. |

## 4. Audit Gambar dan Tabel

| No | Gambar/Tabel | Sudah Disebut dalam Narasi | Letak Narasi | Status | Perbaikan |
|---|---|---|---|---|---|
| 1 | Gambar 4.1 sampai Gambar 4.3 | Ya | 4.1.1 | Selesai | Narasi autentikasi dan dashboard menyebut setiap gambar. |
| 2 | Gambar 4.4 sampai Gambar 4.15 | Ya | 4.1.2 | Selesai | Narasi Data Master menyebut Clients, Contracts, Drivers, dan Armada beserta nomor gambar. |
| 3 | Gambar 4.16 sampai Gambar 4.22 | Ya | 4.1.3 | Selesai | Narasi operasional menyebut Delivery Orders dan Maintenance beserta nomor gambar. |
| 4 | Gambar 4.23 sampai Gambar 4.24 | Ya | 4.1.4 | Selesai | Narasi Fleet Overview menyebut halaman ringkasan dan detail. |
| 5 | Gambar 4.25 sampai Gambar 4.28 | Ya | 4.1.5 | Selesai | Narasi DEA Analysis dan DEA History menyebut seluruh gambar. |
| 6 | Gambar 4.29 sampai Gambar 4.37 | Ya | 4.1.6 | Selesai | Narasi administrasi menyebut Users, Roles, dan Maintenance Types. |
| 7 | Tabel 4.1 | Ya | 4.1 | Selesai | Tabel disebut sebelum ditampilkan. |
| 8 | Tabel 4.2 | Ya | 4.2.1 | Selesai | Tabel disebut sebagai ringkasan data penelitian. |
| 9 | Tabel 4.3 | Ya | 4.2.2 | Selesai | Tabel disebut sebagai agregasi input dan output. |
| 10 | Tabel 4.4 | Ya | 4.2.3 dan 4.4.2 | Selesai | Tabel disebut dalam hasil dan pembahasan efisiensi. |
| 11 | Tabel 4.5 | Ya | 4.3.1 | Placeholder | Hasil aktual pengujian masih perlu diisi. |
| 12 | Tabel 4.6 | Ya | 4.3.2 | Placeholder | Hasil MaxDEA masih perlu diisi. |

## 5. Audit Istilah Teknis yang Tidak Perlu

| No | Istilah/Kalimat Bermasalah | Lokasi | Perbaikan yang Dilakukan |
|---|---|---|---|
| 1 | Penyebutan data dari seeder/data seeder. | 4.2 awal, 4.2.3, ringkasan hasil sebelumnya | Diubah menjadi data penelitian, data operasional armada, atau data yang tersedia pada sistem. |
| 2 | Penyebutan source code dan file teknis pada narasi laporan. | BAB IV awal sebelumnya | Diubah menjadi uraian berbasis sistem dan kebutuhan penelitian. |
| 3 | Penyebutan aspek teknis pengembangan yang terlalu programmer-oriented. | 4.1 dan 4.2 sebelumnya | Disederhanakan menjadi penjelasan implementasi sistem dari sudut pandang akademik dan pengguna. |

## 6. Daftar Perbaikan Narasi

| No | Subbab | Masalah | Perbaikan |
|---|---|---|---|
| 1 | 4.1 | Terlalu berfokus pada daftar fitur. | Ditambahkan narasi hubungan implementasi dengan rumusan masalah pertama dan kebutuhan pengguna. |
| 2 | 4.1.2 | Terlalu detail per halaman CRUD. | Dirapikan agar modul Data Master dibaca sebagai satu kesatuan data pendukung operasional. |
| 3 | 4.1.3 | Perlu penekanan hubungan data operasional dengan DEA. | Ditambahkan narasi bahwa Delivery Orders dan Maintenance menjadi sumber input/output DEA. |
| 4 | 4.2 | Masih menyebut sumber data secara teknis. | Diubah menjadi data penelitian/data operasional armada. |
| 5 | 4.3 | Berpotensi overclaim pengujian. | Status pengujian dibuat tetap placeholder dan dijelaskan belum ada bukti aktual. |
| 6 | 4.4 | Sebagian masih mengulang hasil. | Diperkuat menjadi pembahasan akademik yang mengaitkan hasil dengan rumusan masalah. |
| 7 | 5.1 | Kesimpulan perlu langsung menjawab rumusan masalah. | Kesimpulan disusun menjadi tiga poin yang masing-masing menjawab rumusan masalah. |
| 8 | 5.2 | Saran perlu selaras dengan keterbatasan. | Saran diarahkan ke GPS, optimasi rute, variabel tambahan, pengujian, dan model DEA lanjutan. |

## 7. Catatan Data yang Perlu Dilengkapi

| No | Bagian | Data yang Belum Tersedia | Placeholder yang Digunakan |
|---|---|---|---|
| 1 | 4.1 | Screenshot halaman sistem | `[Gambar 4.x ...]` |
| 2 | 4.3.1 | Hasil aktual Black-Box Testing | `[Perlu diuji]` dan `Belum diverifikasi` |
| 3 | 4.3.2 | Hasil validasi MaxDEA dan selisih | `[Perlu diisi]` dan `Belum divalidasi dengan MaxDEA` |

## Kesimpulan Review

BAB IV dan BAB V sudah direvisi agar lebih akademik, lebih selaras dengan BAB I dan BAB III, serta tidak menyebut istilah teknis internal yang tidak diperlukan dalam laporan final. Bagian yang masih harus dilengkapi adalah screenshot, hasil pengujian Black-Box aktual, dan hasil validasi MaxDEA.

## Verifikasi Teknis

| No | Pemeriksaan | Status | Catatan |
|---|---|---|---|
| 1 | Struktur BAB IV dan BAB V | Lulus | Struktur BAB IV tetap sesuai struktur yang disetujui dan BAB V berisi 5.1 Kesimpulan serta 5.2 Saran. |
| 2 | Audit istilah teknis internal | Lulus | Tidak ditemukan istilah `seeder`, `seed`, `dummy`, `factory`, `migration`, `controller`, `route`, `function`, atau `script` pada dokumen hasil review. |
| 3 | Audit narasi gambar | Lulus | Seluruh 37 placeholder gambar pada BAB IV sudah disebut dalam narasi dengan format `Gambar 4.x`. |
| 4 | Audit narasi tabel | Lulus | Seluruh tabel 4.1 sampai 4.6 sudah disebut dalam narasi dengan format `Tabel 4.x`. |
| 5 | `php artisan test` | Lulus | 2 tests passed, 3 assertions. |
| 6 | `cmd /c npm run build` | Lulus | Vite build berhasil. |
| 7 | Render DOCX dengan `render_docx.py` | Terblokir | Gagal karena LibreOffice/`soffice` tidak tersedia pada environment. |
