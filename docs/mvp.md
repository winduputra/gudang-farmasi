# Gudang Farmasi MVP

## Konsep Aplikasi

Gudang Farmasi MVP adalah aplikasi operasional dasar untuk mencatat obat masuk, obat keluar, stok realtime per batch, tanggal kadaluarsa, dan dokumen SBBK. Sistem memakai Laravel 13, Filament Admin 5, MySQL, dan DomPDF.

## Sidebar

- Master Data: Master Obat
- Transaksi: Penerimaan Obat, Distribusi Obat
- Stok: Stok per Batch
- Laporan: Cetak Laporan
- Sistem: User

## Role

- admin_gudang: kelola master, user, transaksi, stok, laporan.
- operator: akses panel untuk input dan lihat data operasional, tanpa menu user.

## Package

- filament/filament: admin panel CRUD.
- barryvdh/laravel-dompdf: cetak SBBK dan laporan PDF.
- Laravel auth bawaan: login user.

## Struktur Folder

- app/Models: model domain gudang.
- app/Services: logika mutasi stok transactional.
- app/Filament/Resources: CRUD admin.
- app/Filament/Pages: halaman laporan.
- app/Http/Controllers/DocumentController.php: endpoint PDF.
- resources/views/pdf: template PDF.
- docs: desain MVP dan roadmap.

## Scope Tidak Dibuat

Barcode scanner, multi gudang, mobile app, approval berlapis, integrasi BPJS, notifikasi WhatsApp, forecasting, dan e-catalog.

## Roadmap MVP

1. Setup auth + role sederhana.
2. Master obat.
3. Penerimaan obat, tambah stok batch.
4. Distribusi obat, kurangi stok batch, validasi stok tidak minus.
5. Manajemen stok per batch dan expired date.
6. Cetak SBBK dan laporan PDF.
7. Uji transaksi masuk-keluar dan migrasi DB.

## Tahap 2 Setelah MVP

- Filter laporan per periode dan kategori.
- Dashboard ringkas stok kritis dan kadaluarsa.
- Nomor dokumen berformat resmi per tahun.
- Audit log perubahan transaksi.
- Export Excel.
- Koreksi stok dengan alasan dan jejak audit.
- Hak akses lebih granular.
