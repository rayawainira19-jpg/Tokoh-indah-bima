# Catatan Revisi — INDAH BIMA

Aplikasi ini disiapkan sebagai sistem kasir internal toko INDAH BIMA dengan dua role: Pemilik dan Kasir.

## Cakupan sistem
- Kategori dan katalog produk.
- Stok produk.
- Transaksi POS tunai, promo, pembayaran, dan uang kembalian.
- Status transaksi dan struk.
- Dashboard, laporan, grafik pendapatan, grafik produk terlaris, dan ekspor CSV.
- Pengaturan identitas toko.

## Penyederhanaan dari aplikasi sebelumnya
- Alur pelanggan online dan verifikasi pelanggan tidak digunakan.
- Fitur meja makan dihapus dari alur aplikasi dan skema database melalui migration baru.
- Layanan transaksi difokuskan pada pengambilan di toko dan pengantaran.
- Tampilan menggunakan aset lokal `public/css/indahbima.css` dan `public/js/indahbima.js`.

## Catatan database
Migration baru menambahkan tabel `sessions` karena konfigurasi `.env.example` menggunakan `SESSION_DRIVER=database`. Migration berikutnya menghapus tabel `dining_tables` dan kolom `orders.dining_table_id` yang tersisa dari skema aplikasi sebelumnya.

## Catatan penerapan
Sebelum memperbarui instalasi yang sudah memiliki data, buat backup database. Jangan menimpa `.env`. Jalankan `php artisan migrate` setelah kode diperbarui.
