# Instrumen Black-Box Testing

Gunakan akun dan data uji tersendiri. Isi kolom hasil aktual dan bukti setelah aplikasi dijalankan.

| ID | Skenario | Hasil yang diharapkan | Hasil aktual | Status/Bukti |
|---|---|---|---|---|
| BB-01 | Login akun aktif | Dashboard sesuai peran tampil |  |  |
| BB-02 | Login dengan sandi salah | Akses ditolak |  |  |
| BB-03 | Login akun nonaktif | Akses ditolak |  |  |
| BB-04 | Logout | Sesi berakhir |  |  |
| BB-05 | Admin menambah pengguna | Pengguna tersimpan |  |  |
| BB-06 | Email pengguna duplikat | Validasi menolak |  |  |
| BB-07 | Pimpinan membuka URL transaksi baru | HTTP 403 |  |  |
| BB-08 | Tambah kategori valid | Kategori tersimpan |  |  |
| BB-09 | Tambah satuan valid | Satuan tersimpan |  |  |
| BB-10 | Tambah barang dengan kode unik | Barang tersimpan |  |  |
| BB-11 | Tambah kode barang duplikat | Validasi menolak |  |  |
| BB-12 | Stok minimum negatif | Validasi menolak |  |  |
| BB-13 | Tambah pemasok valid | Pemasok tersimpan |  |  |
| BB-14 | Barang masuk kuantitas 10 | Stok bertambah 10 dan riwayat tercatat |  |  |
| BB-15 | Barang masuk kuantitas nol | Validasi menolak |  |  |
| BB-16 | Barang masuk tanpa detail | Validasi menolak |  |  |
| BB-17 | Barang keluar 4 dari stok 10 | Saldo menjadi 6 |  |  |
| BB-18 | Barang keluar 7 dari stok 6 | Ditolak dan saldo tetap 6 |  |  |
| BB-19 | Barang keluar kuantitas nol | Validasi menolak |  |  |
| BB-20 | Salah satu detail tidak valid | Seluruh transaksi dibatalkan |  |  |
| BB-21 | Riwayat barang masuk | Referensi dan saldo tampil |  |  |
| BB-22 | Riwayat barang keluar | Referensi dan saldo tampil |  |  |
| BB-23 | Saldo mencapai minimum | Indikator stok minimum tampil |  |  |
| BB-24 | Opname tanpa selisih | Selisih 0, saldo tetap |  |  |
| BB-25 | Opname selisih positif | Penyesuaian masuk tercatat |  |  |
| BB-26 | Opname selisih negatif | Penyesuaian keluar tercatat |  |  |
| BB-27 | Filter laporan masuk | Hanya periode terpilih tampil |  |  |
| BB-28 | Filter laporan keluar | Hanya periode terpilih tampil |  |  |
| BB-29 | Cetak laporan | Tampilan cetak sesuai filter |  |  |
| BB-30 | Pencarian dan paginasi | Data relevan dan halaman benar |  |  |
