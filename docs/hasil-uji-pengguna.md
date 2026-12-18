# Catatan Uji Pengguna & Pengukuran Efektivitas

**Tanggal Uji:** 18 Desember 2026  
**Jumlah Peserta:** 2 orang (Peserta Simulasi di luar anggota kelompok)  
**Lingkungan Uji:** Deployment lokal (`http://127.0.0.1:8000`) menggunakan dataset sintetis/anonim.

## Profil Peserta (Anonim)

1. **Peserta 1 (P1 — Inisial M):** Peserta simulasi (menguji peran Penjaga dan Pemilik).
2. **Peserta 2 (P2 — Inisial I):** Peserta simulasi (menguji peran Penjaga dan Pemilik).

## Hasil Pengukuran Sebelum (Manual) vs Sesudah (Aplikasi Web)

_Catatan format stopwatch HP: `MM:SS:cc` (menit : detik : seperseratus detik), dikonversi ke detik untuk perhitungan rata-rata._

| Peserta | Tugas                     | Manual: Berhasil (Y/T) | Manual: Waktu (`MM:SS:cc` / detik) | Manual: Kesalahan | Aplikasi: Berhasil (Y/T) | Aplikasi: Waktu (`MM:SS:cc` / detik) | Aplikasi: Kesalahan |
| :-----: | :------------------------ | :--------------------: | :--------------------------------: | :---------------: | :----------------------: | :----------------------------------: | :-----------------: |
|   P1    | T1 (Catat Keluar-Masuk)   |           Y            |      `03:27:58` (207,58 dtk)       |         0         |            Y             |        `01:14:25` (74,25 dtk)        |          0          |
|   P1    | T2 (Deteksi Bahan Kritis) |           T            |      `06:07:14` (367,14 dtk)       |         2         |            Y             |        `00:50:97` (50,97 dtk)        |          0          |
|   P1    | T3 (Susun Daftar Belanja) |           T            |      `03:58:54` (238,54 dtk)       |         1         |            Y             |        `00:28:17` (28,17 dtk)        |          0          |
|   P2    | T1 (Catat Keluar-Masuk)   |           Y            |      `04:01:12` (241,12 dtk)       |         0         |            Y             |        `01:23:22` (83,22 dtk)        |          1          |
|   P2    | T2 (Deteksi Bahan Kritis) |           T            |      `07:22:98` (442,98 dtk)       |         2         |            Y             |        `00:54:81` (54,81 dtk)        |          0          |
|   P2    | T3 (Susun Daftar Belanja) |           T            |      `02:13:14` (133,14 dtk)       |         2         |            Y             |        `00:46:45` (46,45 dtk)        |          0          |

![Bukti Lembar Catat Stopwatch Uji Pengguna](bukti-lembar-uji-pengguna.jpg)

## Ringkasan Perbandingan Efektivitas

| Indikator Pengukuran                 |    Metode Manual (Buku)     |   Aplikasi Web (Laravel)   |       Perubahan / Peningkatan       |
| :----------------------------------- | :-------------------------: | :------------------------: | :---------------------------------: |
| Total waktu P1 (T1 + T2 + T3)        |   813,26 dtk (13m 33,26d)   |   153,39 dtk (2m 33,39d)   | Lebih cepat **81,1%** (-659,87 dtk) |
| Total waktu P2 (T1 + T2 + T3)        |   817,24 dtk (13m 37,24d)   |   184,48 dtk (3m 04,48d)   | Lebih cepat **77,4%** (-632,76 dtk) |
| Rata-rata waktu T1 (Keluar-Masuk)    |         224,35 dtk          |         78,73 dtk          |        Lebih cepat **64,9%**        |
| Rata-rata waktu T2 (Deteksi Kritis)  |         405,06 dtk          |         52,89 dtk          |        Lebih cepat **86,9%**        |
| Rata-rata waktu T3 (Daftar Belanja)  |         185,84 dtk          |         37,31 dtk          |        Lebih cepat **79,9%**        |
| **Rata-rata waktu total (T1+T2+T3)** | **815,25 dtk (13m 35,25d)** | **168,94 dtk (2m 48,94d)** | **Lebih cepat 79,3% (-646,32 dtk)** |
| **Tingkat keberhasilan tugas**       | **33,3% (2 dari 6 tugas)**  | **100% (6 dari 6 tugas)**  |        **+66,7 poin persen**        |
| **Total kesalahan**                  |       **7 kesalahan**       |      **1 kesalahan**       |           **Turun 85,7%**           |

_Definisi kesalahan: pada metode manual, kesalahan mencakup salah hitung dan salah pengelompokan/status; pada aplikasi web, kesalahan mencakup salah input, salah navigasi menu, atau salah interpretasi layar._

## Analisis Singkat Temuan

- Pada metode manual, kedua peserta berhasil menyelesaikan **T1** (penjumlahan/pengurangan stok sederhana), tetapi seluruh percobaan **T2 dan T3 gagal** karena beban rekap log 14 hari, pembagian _Days-of-Supply_, pengecekan syarat _lead time_, dan pengelompokan pemasok rawan salah hitung.
- Pada aplikasi web, seluruh 6 tugas berhasil diselesaikan (**100%**) dengan peningkatan kecepatan terbesar pada **T2 (86,9% lebih cepat)** dan **T3 (79,9% lebih cepat)** berkat perhitungan otomatis pada fitur **Asisten Prioritas Restock Dinamis**.

## Umpan Balik & Temuan Nyata Peserta

- **Temuan 1 (P1):** _"Untuk bagian sidebar kiri, hapus tulisan Khusus Pemilik."_ — Label teks kategori `KHUSUS PEMILIK` pada sidebar dinilai kurang perlu dan membuat navigasi pemilik terlihat terlalu kaku (terlebih menu tersebut memang sudah otomatis disembunyikan dari akun Penjaga).
- **Temuan 2 (P2):** _"Pada bagian tabel kalau bisa kasih sedikit pembeda agar lebih jelas."_ — Baris-baris tabel saat ini berlatar putih seragam dengan garis pemisah tipis sehingga agak sulit memindai baris yang panjang secara horizontal.
- **Rencana Revisi (Hari 13):**
    1. Menghapus label teks `Khusus Pemilik` di `resources/views/layouts/app.blade.php` dan menggantinya dengan garis pemisah visual tipis yang rapi (otorisasi `isOwner()` dan middleware `role:owner` tetap dipertahankan).
    2. Menambahkan pembeda visual antarbaris (_zebra striping_), kontras header tabel yang lebih jelas, dan garis pemisah kolom/baris yang lebih tegas pada seluruh tabel utama aplikasi (Dashboard, Master Kategori, Master Pemasok, Master Bahan, Riwayat Transaksi, dan Asisten Restock).

## Keterbatasan Pengujian

1. Menggunakan dataset sintetis/anonim, bukan catatan transaksi riil harian usaha.
2. Skala uji terbatas pada 2 peserta dalam kondisi simulasi terarah (bukan saat jam sibuk antrean pelanggan sungguhan).
3. Deployment bersifat lokal di satu perangkat dan belum mencakup integrasi kasir koin (POS) maupun sensor mesin.

## Log Revisi Berbukti (Tindak Lanjut Umpan Balik)

| No  | Sumber Temuan        | Perbaikan yang Dilakukan                                                                                                                                              | File yang Diubah                        | Verifikasi                                                                                                                         |
| :-: | :------------------- | :-------------------------------------------------------------------------------------------------------------------------------------------------------------------- | :-------------------------------------- | :--------------------------------------------------------------------------------------------------------------------------------- |
|  1  | P1 (Sidebar kiri)    | Menghapus teks label `Khusus Pemilik` pada sidebar navigasi dan menggantinya dengan garis pemisah tipis tanpa mengubah otorisasi `isOwner()` / `role:owner`.          | `resources/views/layouts/app.blade.php` | Tampilan sidebar lebih bersih; akun Penjaga tetap ditolak `403` pada rute Pemilik (`php artisan test` PASS).                       |
|  2  | P2 (Kejelasan tabel) | Menambahkan pembeda visual terpusat pada seluruh tabel: header lebih kontras, warna baris selang-seling (_zebra striping_), pemisah kolom tipis, dan sorotan _hover_. | `resources/css/app.css`                 | Seluruh tabel di Dashboard, Master Data, Transaksi, dan Asisten Restock lebih mudah dipindai; 11/11 pengujian otomatis tetap PASS. |

![Bukti Tampilan Sesudah Revisi](bukti-sesudah-revisi.png)
