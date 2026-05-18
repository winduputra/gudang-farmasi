# Flow Proses

## Barang Masuk

1. Petugas login ke `/admin`.
2. Buka Penerimaan Obat.
3. Isi tanggal masuk, supplier/sumber, dan daftar barang.
4. Tiap barang wajib punya item, satuan, harga, jumlah, batch number, tanggal kadaluarsa, kategori.
5. Sistem mencari batch dengan kombinasi item + batch number + expired date.
6. Jika batch ada, stok batch bertambah.
7. Jika batch belum ada, sistem membuat batch baru lalu menambah stok.
8. Riwayat tersimpan di `goods_receipts` dan `goods_receipt_items`.

## Barang Keluar

1. Petugas buka Distribusi Obat.
2. Isi tanggal distribusi, jenis instansi, nama instansi, keterangan.
3. Pilih batch stok yang tersedia. Daftar batch diurutkan FEFO.
4. Isi jumlah keluar per batch.
5. Sistem mengunci batch dalam transaksi database.
6. Jika stok kurang, transaksi ditolak dan stok tidak berubah.
7. Jika stok cukup, stok batch berkurang dan detail keluar tersimpan.
8. Petugas cetak SBBK dari tabel Distribusi Obat.

## Cetak Dokumen

- SBBK: `/documents/sbbk/{distribution}`
- Laporan barang masuk: `/reports/goods-receipts/pdf`
- Laporan barang keluar: `/reports/distributions/pdf`
- Laporan stok: `/reports/stock/pdf`
