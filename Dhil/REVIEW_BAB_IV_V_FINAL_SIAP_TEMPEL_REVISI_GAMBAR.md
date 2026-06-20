# Review BAB IV dan BAB V Final

## 1. Ringkasan Review

Review dilakukan terhadap BAB IV dan BAB V dengan membaca proposal, BAB IV/V versi sebelumnya, source code sistem, folder `forlaporan`, data DEA, data MaxDEA, hasil pengujian Black-Box, dan PDF referensi grafik. Output dibuat hanya berisi BAB IV dan BAB V sesuai prompt.

File yang digunakan:

- `forlaporan/Draft TA Mohamad Dhil Annafi Revisi Proposal.docx`
- `forlaporan/BAB_IV_DAN_BAB_V_Laporan_TA_Mohamad_Dhil_Annafi.docx`
- `forlaporan/dea_results (5).csv`
- `forlaporan/Result_Envelopment.csv`
- `forlaporan/testing form.pdf`
- `forlaporan/134927-ID-penerapan-data-envelopment-analysis-dala.pdf`
- `stapp.py`
- `app/Http/Controllers/DeaAnalysisController.php`

## 2. Kesesuaian dengan Rumusan Masalah

| No | Rumusan Masalah | Bagian yang Menjawab | Status | Catatan |
|---|---|---|---|---|
| 1 | Rancang bangun sistem manajemen armada berbasis web. | 4.1, 4.4.1, 5.1 poin 1 | Sesuai | Implementasi modul sistem dijelaskan sebagai hasil. |
| 2 | Penerapan DEA BCC input-oriented untuk evaluasi efisiensi kendaraan. | 4.1.5, 4.2, 4.4.2, 4.4.3, 5.1 poin 2 | Sesuai | Data input-output, skor efisiensi, peers, biaya ideal, dan potensi penghematan digunakan. |
| 3 | Pengujian sistem dan validasi perhitungan DEA. | 4.3, 5.1 poin 3 | Sesuai | Black-Box memakai hasil pengujian aktual; validasi memakai MaxDEA. |

## 3. Kesesuaian dengan Tujuan Penelitian

| No | Tujuan Penelitian | Bagian yang Mendukung | Status | Catatan |
|---|---|---|---|---|
| 1 | Membangun sistem pengelolaan armada. | 4.1 dan 5.1 | Sesuai | Modul sistem lengkap dari autentikasi sampai administrasi. |
| 2 | Menerapkan DEA BCC input-oriented. | 4.1.5, 4.2, 4.4.2, 4.4.3 | Sesuai | Kode dan hasil DEA diselaraskan dengan rumus BAB II/III. |
| 3 | Menguji sistem dan validasi DEA. | 4.3 dan 5.1 | Sesuai | Seluruh skenario Black-Box berhasil; skor sistem sesuai MaxDEA. |

## 4. Audit BAB IV

| Subbab | Masalah yang Ditemukan | Perbaikan yang Dilakukan | Status |
|---|---|---|---|
| 4.1 | Gambar perlu tetap lengkap tetapi tidak boleh bertumpuk. | 37 gambar lama dipertahankan dan diberi narasi per kelompok maksimal 3 gambar. | Selesai |
| 4.1.5 | Kode DEA perlu sesuai sistem aktual dan rumus. | Ditambahkan Gambar 4.29 dari `stapp.py` dan perhitungan biaya ideal/potensi penghematan dari controller. | Selesai |
| 4.2 | Harus berisi hasil, bukan teori. | Diisi data penelitian, agregasi, hasil efisiensi, dan interpretasi awal. | Selesai |
| 4.3 | Perlu memakai hasil pengujian aktual. | Tabel Black-Box memakai 14 skenario berhasil; validasi memakai MaxDEA. | Selesai |
| 4.4 | Pembahasan harus analitis dan memakai chart. | Ditambahkan 3 chart dari data DEA dan analisis pola skor, biaya, peers, dan penghematan. | Selesai |
| 4.4.4 | Keterbatasan perlu akademik. | Ditulis sebagai batas ruang lingkup analisis dan sistem. | Selesai |

## 5. Audit BAB V

| Subbab | Masalah yang Ditemukan | Perbaikan yang Dilakukan | Status |
|---|---|---|---|
| 5.1 | Kesimpulan harus menjawab rumusan masalah dan tujuan. | Disusun menjadi 3 poin: sistem, DEA, pengujian/validasi. | Selesai |
| 5.2 | Saran harus berasal dari keterbatasan. | Saran diarahkan pada variabel tambahan, GPS, optimasi rute, pengujian lanjutan, dan model DEA lain. | Selesai |

## 6. Audit Gambar dan Tabel

| No | Gambar/Tabel | Sudah Disebut dalam Narasi | Perbaikan | Status |
|---|---|---|---|---|
| 1 | Gambar 4.1 sampai Gambar 4.28 dan Gambar 4.30 sampai Gambar 4.38 | Ya | Seluruh placeholder gambar versi lama dipertahankan dan dikelompokkan dengan narasi. | Selesai |
| 2 | Gambar 4.39 sampai Gambar 4.41 | Ya | Chart dibuat dari data DEA dan dimasukkan ke 4.4. | Selesai |
| 3 | Tabel 4.1 sampai Tabel 4.6 | Ya | Semua tabel diberi narasi pengantar dan penjelasan. | Selesai |

## 7. Audit Istilah Teknis

| No | Istilah Bermasalah | Lokasi | Perbaikan |
|---|---|---|---|
| 1 | Istilah data internal yang tidak akademik | BAB IV/V | Menggunakan istilah data penelitian, data operasional, atau data yang digunakan pada periode analisis. |
| 2 | Penyebutan file pengujian mentah | Narasi laporan | Tidak disebut dalam laporan utama; ditulis sebagai hasil pengujian Black-Box. |
| 3 | Penyebutan file CSV mentah | Narasi laporan | Tidak disebut dalam laporan utama; data digunakan sebagai dasar tabel dan chart. |

## 8. Chart yang Dibuat

| No | Nama Chart | Sumber Data | Lokasi di BAB IV | Fungsi Analisis |
|---|---|---|---|---|
| 1 | Grafik Skor Efisiensi Armada | `forlaporan/dea_results (5).csv` | 4.4.2 / Gambar 4.38 | Menunjukkan frontier efisiensi dan armada yang belum efisien. |
| 2 | Grafik Perbandingan Biaya Aktual dan Biaya Ideal | `forlaporan/dea_results (5).csv` | 4.4.2 / Gambar 4.39 | Menjelaskan jarak biaya aktual dan biaya ideal. |
| 3 | Grafik Potensi Penghematan Armada | `forlaporan/dea_results (5).csv` | 4.4.3 / Gambar 4.40 | Menunjukkan prioritas armada untuk evaluasi biaya. |

## 9. Data yang Belum Tersedia

| No | Bagian | Data yang Dibutuhkan | Placeholder/Catatan |
|---|---|---|---|
| 1 | Gambar 4.1 sampai Gambar 4.28 dan Gambar 4.30 sampai Gambar 4.38 | Screenshot final halaman sistem | Masih berupa placeholder agar bisa diganti dengan screenshot asli saat dirapikan ke laporan lengkap. |
| 2 | Pengujian nonfungsional | Data performa, keamanan, stress test, usability | Belum tersedia dan dijadikan saran pengembangan. |
| 3 | Variabel DEA tambahan | BBM, waktu tempuh, kapasitas muatan, rute, cuaca, kondisi medan | Belum tersedia dan dijadikan keterbatasan/saran. |

## 10. Verifikasi

| Pemeriksaan | Status | Catatan |
|---|---|---|
| File DOCX BAB IV/V | Dibuat | `BAB_IV_DAN_BAB_V_FINAL_PROPER_REVISI_ANNOTASI.docx` |
| File Markdown BAB IV/V | Dibuat | `BAB_IV_DAN_BAB_V_FINAL_PROPER_REVISI_ANNOTASI.md` |
| File review | Dibuat | `REVIEW_BAB_IV_V_FINAL_REVISI_ANNOTASI.md` |
| Hanya BAB IV dan BAB V | Lolos audit | Heading dokumen hanya memuat BAB IV dan BAB V. Penyebutan BAB II/BAB III hanya muncul sebagai rujukan rumus DEA pada penjelasan kode. |
| Jumlah gambar lama | Dipertahankan | 37 placeholder gambar sistem dari versi sebelumnya. |
| Chart | Dibuat | 3 chart dari data DEA. |
| Kode DEA | Dimasukkan | Gambar 4.29 sesuai implementasi perhitungan DEA. |
| Revisi Gambar 4.29 | Lolos audit | Inline code lama diganti gambar kode; penjelasan diperluas secara naratif tanpa menuliskan ulang blok rumus. |
| Istilah sumber data internal | Lolos audit | Tidak ditemukan pada isi BAB IV dan BAB V final. |
| Frasa rujukan ambigu | Lolos audit | {"gambar berikut": 0, "tabel berikut": 0, "gambar di bawah": 0, "tabel di bawah": 0} |
| Maksimal gambar berurutan | Lolos audit | Maksimal 3 gambar berurutan sebelum narasi penjelasan berikutnya. |
| `php artisan test` | Berhasil | 2 tests, 3 assertions passed. |
| `npm run build` | Berhasil | Vite build berhasil, 55 modules transformed. |
| Render DOCX ke PNG | Belum berhasil | `render_docx.py` gagal karena `soffice`/LibreOffice tidak ditemukan (`FileNotFoundError: [WinError 2]`). Audit struktural DOCX dan inspeksi chart tetap dilakukan. |

## 11. Rekomendasi Final

BAB IV dan BAB V final sudah lebih proper untuk dimasukkan ke laporan lengkap. Bagian yang masih perlu input manual adalah penggantian placeholder Gambar 4.1 sampai Gambar 4.28 dan Gambar 4.30 sampai Gambar 4.38 dengan screenshot final sistem. Tidak ada gambar dari versi sebelumnya yang dihapus; seluruh 37 placeholder sistem dipertahankan, gambar kode dimasukkan sebagai Gambar 4.29, dan 3 chart pembahasan berada pada Gambar 4.39 sampai Gambar 4.41.

## 12. Revisi Berdasarkan Anotasi

| No | Anotasi | Tindak Lanjut | Status |
|---|---|---|---|
| 1 | Penjelasan setelah Gambar 4.29 kurang detail. | Penjelasan diperluas dengan uraian implementasi fungsi theta, lambda, kendala input, kendala output, VRS, peers, biaya ideal, dan potensi penghematan tanpa menuliskan ulang blok rumus. | Selesai |
| 2 | Gambar 4.29 diminta menjadi gambar seperti Snappify. | Inline code di DOCX diganti dengan gambar `laporan_assets/gambar_4_29_code_implementasi_dea.png`; Markdown juga diarahkan ke gambar yang sama. | Selesai |

## 13. Revisi Siap Tempel

| No | Masukan | Tindak Lanjut | Status |
|---|---|---|---|
| 1 | Blok rumus setelah Gambar 4.29 tidak perlu ditulis ulang. | Blok rumus dihapus dan diganti dengan penjelasan implementasi yang menjelaskan alur data, pembentukan DMU, fungsi theta, fungsi lamda, kendala input-output, VRS, peers, biaya ideal, dan potensi penghematan secara naratif. | Selesai |
| 2 | Format harus siap tempel. | Dibuat versi `BAB_IV_DAN_BAB_V_FINAL_PROPER_SIAP_TEMPEL_REVISI_GAMBAR.docx` dan `.md` dengan struktur BAB IV/V tetap utuh. | Selesai |

## 14. Revisi Penomoran Gambar Kode

Revisi anotasi terbaru sudah diterapkan pada dokumen siap tempel.

| Poin Revisi | Status |
|---|---|
| Potongan implementasi DEA diubah dari penomoran kode program menjadi gambar | Selesai |
| Caption diganti menjadi `Gambar 4.29 Code Implementasi DEA` | Selesai |
| Gambar kode dibuat ulang dengan tampilan lebih berwarna dan bergaya Snappify | Selesai |
| Penomoran gambar setelahnya digeser agar tidak bentrok | Selesai |

Dengan perubahan ini, struktur gambar pada BAB IV menjadi berurutan sampai `Gambar 4.41`. Screenshot sistem tetap dipertahankan sebagai placeholder siap tempel, sedangkan grafik pembahasan efisiensi armada berada pada `Gambar 4.39` sampai `Gambar 4.41`.
