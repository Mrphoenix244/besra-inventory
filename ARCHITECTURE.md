# Arsitektur Besra Inventory

## Lapisan aplikasi

1. **Presentation** — `app/Http`, `routes`, dan `resources/views`. Lapisan ini menangani HTTP, autentikasi, validasi bentuk masukan, dan tampilan.
2. **Business/Application** — `app/Application` dan `app/Domain`. Lapisan ini memiliki aturan stok, DTO, use case, kontrak repository, dan batas transaksi.
3. **Persistence** — `app/Infrastructure` dan `app/Models`. Lapisan ini menerapkan kontrak menggunakan Eloquent dan transaksi Laravel.
4. **Database** — `database/migrations`. Lapisan ini menjaga kunci unik, foreign key, index, dan struktur penyimpanan.

Aliran perubahan stok:

`Controller → InventoryService → InventoryRepository + UnitOfWork → Eloquent/MySQL`

Aturan penting berada pada `InventoryService`:

- kuantitas transaksi harus positif;
- barang tidak boleh berulang dalam satu transaksi;
- barang keluar tidak boleh melebihi saldo;
- dokumen, detail, stok, dan pergerakan disimpan secara atomik;
- stock opname menghasilkan penyesuaian yang dapat ditelusuri.

## Pengecualian jalur baca

Dashboard dan laporan menggunakan `InventoryQueryRepository` sebagai jalur baca terpisah. Repository mengembalikan array proyeksi atau `PageResult`, bukan model Eloquent. Jalur ini sengaja tidak melewati service yang hanya akan meneruskan data karena tidak mengandung perubahan atau aturan bisnis.

## Dependensi terlarang

- Blade dan controller tidak boleh menjalankan SQL atau mengubah stok.
- `InventoryService` tidak boleh mengimpor Eloquent, Facade, Request, atau Response.
- Repository tidak boleh menentukan kebijakan kecukupan stok.
- Model Eloquent tidak boleh dikirim langsung sebagai kontrak antarlapisan.
