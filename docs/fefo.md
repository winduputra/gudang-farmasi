# Contoh Alur FEFO

FEFO berarti batch dengan tanggal kadaluarsa paling dekat dipakai lebih dulu.

Contoh stok Paracetamol:

| Batch | Expired | Stok |
| --- | --- | ---: |
| A001 | 2026-07-01 | 50 |
| A002 | 2026-12-01 | 100 |

Permintaan 70 tablet:

1. Ambil 50 dari batch A001 karena expired lebih dulu.
2. Ambil 20 dari batch A002.
3. Sisa stok: A001 = 0, A002 = 80.

Di MVP ini operator memilih batch pada form distribusi. Pilihan batch sudah diurutkan FEFO agar keputusan operasional mudah dan stok tidak minus tetap divalidasi sistem.
