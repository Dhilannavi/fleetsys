# Ringkasan Pengerjaan Laporan Tugas Akhir

## Output yang Dibuat

- `Laporan_TA_Mohamad_Dhil_Annafi_Final.docx`
- `RINGKASAN_PENGERJAAN_LAPORAN_TA.md`

File proposal asli tidak ditimpa. Laporan baru dibuat dari proposal lama sebagai dasar BAB I, BAB II, dan BAB III, lalu ditambahkan BAB IV, BAB V, referensi, dan lampiran pada urutan laporan akhir.

## Sumber yang Dipelajari

- Proposal lama: `C:\Users\dhila\OneDrive\Documents\UNESA 2022\Tugas Akhir\Revisi Proposal\Draft TA Mohamad Dhil Annafi Revisi Proposal.docx`
- Dokumentasi sistem: `SYSTEM_DOCUMENTATION.md`
- Route aplikasi: `routes\web.php`
- Controller DEA: `app\Http\Controllers\DeaAnalysisController.php`
- Layanan Python DEA: `stapp.py`
- Migrations, models, views Blade, dan seeder aktif pada project Laravel
- Design reference pada folder `design reference`
- Prompt pengerjaan: `prompt\promptlaporan.md`

## Penyelarasan dengan Sistem Aktual

Laporan diselaraskan dengan sistem aktual, bukan hanya dengan proposal lama. Penyesuaian utama:

- Fokus sistem adalah trucking PT. Fesa Antaran Logistik.
- Tidak menambahkan cakupan 3PL.
- DMU adalah armada/kendaraan.
- Model DEA konsisten menggunakan BCC/VRS input-oriented.
- Input DEA adalah total biaya operasional.
- Total biaya operasional = uang jalan + biaya maintenance.
- Output DEA adalah kilometer tempuh dan pendapatan armada.
- Teknologi sistem diselaraskan dengan Laravel, MySQL, Blade/Tailwind, dan Python FastAPI.
- Pengujian disusun sebagai Black-Box Testing dan validasi MaxDEA, tetapi status belum dinyatakan berhasil/valid karena bukti pengujian belum tersedia.

## BAB IV yang Ditambahkan

Struktur BAB IV mengikuti struktur yang sudah disetujui:

- 4.1 Implementasi Sistem
- 4.1.1 Implementasi Autentikasi dan Dashboard
- 4.1.2 Implementasi Modul Data Master
- 4.1.3 Implementasi Modul Operasional Armada
- 4.1.4 Implementasi Modul Ringkasan Armada
- 4.1.5 Implementasi Modul Analisis DEA
- 4.1.6 Implementasi Modul Administrasi
- 4.2 Hasil Perhitungan DEA
- 4.2.1 Data Penelitian
- 4.2.2 Agregasi Variabel Input dan Output DEA
- 4.2.3 Hasil Analisis Efisiensi Armada
- 4.2.4 Interpretasi Awal Hasil Perhitungan DEA
- 4.3 Pengujian dan Evaluasi
- 4.3.1 Pengujian Black-Box
- 4.3.2 Validasi Hasil Perhitungan DEA Menggunakan MaxDEA
- 4.3.3 Evaluasi Kesesuaian Sistem dengan Kebutuhan Pengguna
- 4.4 Pembahasan
- 4.4.1 Pembahasan Implementasi Sistem
- 4.4.2 Pembahasan Efisiensi Armada
- 4.4.3 Pembahasan Peers dan Potensi Penghematan
- 4.4.4 Keterbatasan Sistem dan Analisis

## BAB V yang Ditambahkan

BAB V dibuat dengan struktur:

- 5.1 Kesimpulan
- 5.2 Saran

Kesimpulan dibuat dalam tiga poin utama:

- Hasil perancangan dan pembangunan sistem.
- Hasil penerapan DEA BCC input-oriented.
- Status pengujian dan validasi sistem.

Saran mencakup GPS/live tracking, optimasi rute, penambahan variabel DEA, pengujian performa dan keamanan, serta pengembangan model DEA lain seperti CCR, SBM, super-efficiency, dan window DEA.

## Data DEA yang Digunakan

Data diambil dari seeder aktif yang dipanggil oleh `DatabaseSeeder`:

- Jumlah DMU/armada: 10 armada
- Jumlah delivery order: 342 data
- Jumlah maintenance: 62 data
- Periode delivery order: 1 Januari 2025 sampai 30 Juni 2025
- Periode maintenance: 2 Januari 2025 sampai 29 Juni 2025
- Total kilometer tempuh: 142.447 km
- Total uang jalan: Rp 1.484.900.000
- Total biaya maintenance: Rp 165.502.634
- Total biaya operasional: Rp 1.650.402.634
- Total pendapatan: Rp 2.249.650.000

Hasil DEA pada dokumen dihitung dari agregasi data seeder aktif menggunakan formulasi model yang sama dengan `stapp.py`, yaitu DEA BCC/VRS input-oriented. Ringkasan hasil:

- Armada efisien: 4 armada
- Armada tidak efisien: 6 armada
- Rata-rata skor efisiensi: 0,9425
- Total potensi penghematan: Rp 100.201.847

Catatan penting: hasil tersebut masih perlu divalidasi dengan MaxDEA sebelum dinyatakan sebagai hasil numerik final yang tervalidasi.

## Placeholder yang Masih Perlu Diisi

- Screenshot halaman sistem: 37 placeholder gambar, mulai dari `[Gambar 4.1 Tampilan Halaman Login]` sampai `[Gambar 4.37 Tampilan Halaman Ubah Maintenance Type]`.
- Tabel pengujian Black-Box: `[Tabel 4.5 Matriks Pengujian Black-Box]` masih berisi kolom `Hasil Aktual` dan `Status` dengan nilai placeholder karena bukti pengujian manual belum tersedia.
- Validasi MaxDEA: `[Tabel 4.6 Validasi Hasil Perhitungan DEA Menggunakan MaxDEA]` masih perlu diisi dengan output MaxDEA dan selisihnya.
- Referensi: proposal lama memiliki heading `REFERENSI`, tetapi tidak ditemukan daftar referensi yang terlihat pada ekstraksi dokumen. Bagian referensi diberi placeholder dan perlu dilengkapi/verifikasi manual.
- Daftar isi, daftar gambar, dan daftar tabel perlu di-update field di Microsoft Word setelah dokumen dibuka, karena pembuatan dokumen melalui `python-docx` tidak dapat me-refresh nomor halaman/field Word secara otomatis.

## Verifikasi

- Struktur dokumen dicek:
  - File `.docx` berhasil dibuat.
  - BAB IV ada.
  - BAB V ada.
  - Subbab 4.4.4 ada.
  - Subbab 5.2 ada.
  - Jumlah placeholder gambar: 37.
  - Placeholder tabel yang terdeteksi: `[Tabel 4.5 Matriks Pengujian Black-Box]` dan `[Tabel 4.6 Validasi Hasil Perhitungan DEA Menggunakan MaxDEA]`.
- `php artisan test`: berhasil.
  - 2 tests passed.
  - 3 assertions.
- `npm run build`:
  - Gagal saat dijalankan langsung dari PowerShell karena `npm.ps1` diblokir oleh execution policy Windows.
  - Berhasil saat dijalankan melalui `cmd /c npm run build`.
  - Vite build selesai dan menghasilkan production assets.
- Render DOCX dengan `render_docx.py`: gagal karena LibreOffice/`soffice` tidak ditemukan pada environment.
  - Error utama: `FileNotFoundError: [WinError 2] The system cannot find the file specified`.
  - Karena itu, visual QA berbasis PNG/PDF belum dapat dilakukan dari Codex.

## Catatan Akhir

Tidak ada source code aplikasi, migration, seeder, controller, route, view, database, atau file Python DEA yang diubah untuk menyusun laporan ini. File bantu builder sementara yang dipakai untuk membuat dokumen sudah dihapus kembali.
