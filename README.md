# Aplikasi Web Inventaris & Asisten Prioritas Restock Dinamis — UMKM Andilyat Coin Laundry

Aplikasi web berbasis **Laravel 13 (Monolitik MVC + Tailwind CSS)** untuk mentransformasi pencatatan bahan operasional manual menjadi layanan digital dengan peringatan stok minimum serta rekomendasi restock dinamis (_Days-of-Supply_, estimasi kapasitas siklus mesin, analisis jalur _Self-Service_ vs _Drop-Off_, dan pengelompokan pesanan per pemasok).

## Anggota Kelompok

- **Fadilla Rizky Ramadani (G1A024012)** — Frontend & Integrasi
- **Faisal Ar Rahman (G1A024032)** — Backend & Data
- **Ayuni Salsyabilla Putri (G1A024096)** — QA & Pengembangan

## Desain Sistem

- [ERD](docs/erd.png)
- [Diagram Arsitektur MVC](docs/arsitektur.png)
- [Alur Pengguna (User Flow)](docs/user-flow.png)
- [Wireframe Antarmuka](docs/wireframe.png)

## Cara Instalasi Lokal

1. Clone repository:
    ```bash
    git clone <URL_REPOSITORY_GITHUB>
    cd andilyat-laundry
    ```

## Pengujian Otomatis

Jalankan seluruh skenario pengujian otomatis (PHPUnit) dengan perintah:

```bash
php artisan test
```

## Uji Pengguna & Efektivitas

Hasil pengukuran perbandingan metode manual vs aplikasi web pada 2 peserta tersedia di [Catatan Uji Pengguna](docs/hasil-uji-pengguna.md).
