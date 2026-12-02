# Analisis Sistem Kasir Toko INDAH BIMA

## Batas sistem

Sistem digunakan oleh dua peran internal toko **INDAH BIMA** (prabotan rumah tangga, obat & pupuk pertanian, obat-obatan, bibit pohon):

| Peran | Tanggung jawab |
|---|---|
| Pemilik | Mengelola produk, kategori, stok, promo, akun kasir, pengaturan toko, transaksi, diagram penjualan, dan laporan. |
| Kasir | Mencatat transaksi kasir (POS), menerima pembayaran tunai, melihat riwayat, dan memantau stok. |

Sistem tidak menyediakan akun pelanggan, pendaftaran pelanggan, katalog publik, keranjang online, checkout online, profil/alamat pelanggan, atau verifikasi OTP pelanggan.

## Alur transaksi kasir

```mermaid
flowchart TD
    A[Kasir login] --> B[Pilih produk dan jumlah]
    B --> C{Jenis layanan}
    C -->|Diambil di toko| D[Lanjutkan transaksi]
    C -->|Diantar kurir| D
    D --> E[Hitung total dan promo]
    E --> F[Masukkan uang diterima]
    F --> G{Uang cukup dan stok tersedia?}
    G -->|Tidak| B
    G -->|Ya| H[Simpan transaksi dan pembayaran]
    H --> I[Kurangi stok dalam transaksi database]
    I --> J[Tampilkan struk dan kembalian]
    J --> K[Pemilik/ kasir perbarui status]
```

## Diagram penjualan untuk pemilik

- **Diagram pendapatan setiap hari**: batang vertikal 7 hari terakhir di dashboard, dan batang per periode (harian/mingguan/bulanan) di halaman Laporan.
- **Diagram barang laku**: batang horizontal produk paling banyak terjual (5 teratas di dashboard, 10 teratas di Laporan), lengkap dengan jumlah unit dan pendapatan.
- Diagram digambar dengan CSS murni sehingga tetap tampil tanpa koneksi internet (tanpa pustaka chart eksternal).

## Ketentuan akses

- Guest hanya dapat membuka halaman login.
- Pemilik hanya dapat membuka halaman Pemilik dan halaman transaksi bersama.
- Kasir hanya dapat membuka transaksi baru, riwayat/stok, dashboard kasir, dan transaksi yang diizinkan.
- Pengguna dengan role selain `owner` dan `cashier` tidak dapat login.

## Data utama

- `users`: akun Pemilik/Kasir dan status aktif.
- `categories`, `products`, `product_images`: katalog produk toko.
- `promotions`: diskon saat transaksi kasir.
- `orders`, `order_items`: transaksi dan snapshot item.
- `transactions`, `payments`: pembayaran tunai dan kembalian.
- `store_settings`: nama, alamat, dan jam operasional toko.

## Tema visual

- Palet: latar kertas hijau muda (`--paper`), tinta hijau tua (`--ink`), hijau utama (`--green`), aksen kuning kuningan (`--gold`).
- Aset: `public/css/indahbima.css` dan `public/js/indahbima.js`.
- Identitas toko diambil dari `store_settings` sehingga berubah lewat menu Pengaturan tanpa menyunting kode.
