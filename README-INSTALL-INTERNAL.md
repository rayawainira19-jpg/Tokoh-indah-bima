# Pemasangan Pembaruan Internal Owner & Kasir

Paket ini merupakan **pembaruan/overlay** untuk proyek Laravel MOE, bukan instalasi Laravel lengkap. Tempelkan ke folder proyek yang berisi file `artisan`.

## 1. Cadangkan dulu

1. Salin seluruh folder proyek.
2. Backup database dari phpMyAdmin/Laragon.
3. Pastikan tidak ada transaksi yang sedang diproses.

Migration `2026_11_27_000004_remove_customer_features` akan:
- menghapus akun lama dengan role `customer`; role lain selain `owner`/`cashier` dinonaktifkan;
- menghapus tabel alamat pelanggan, ulasan, dan OTP;
- menghapus pesanan online lama beserta item dan catatan pembayarannya; transaksi kasir (POS) tetap dipertahankan;
- menghapus identitas pelanggan (relasi user, nama, telepon, alamat) dari transaksi kasir lama;
- menghapus kolom telepon/verifikasi telepon dari akun;
- menghapus pengaturan khusus katalog/pemesanan publik.

Histori transaksi kasir (POS), item, dan pembayaran kasir dipertahankan. Pesanan online lama beserta item dan pembayarannya dihapus. Akun pelanggan lama, data alamat/ulasan/OTP, serta identitas pelanggan pada transaksi POS dihapus. Migration ini tidak bisa dibatalkan dengan rollback biasa. Pulihkan dari backup jika perlu mengembalikan data lama.

## 2. Ekstrak paket

Ekstrak ZIP langsung ke folder proyek Laravel, misalnya:

```text
D:\laragon\www\frontendwarteg
```

Pilih **Replace / Timpa** jika Windows menanyakan penggantian file.

## 3. Jalankan pembersihan file lama

Buka PowerShell di folder utama proyek (folder yang berisi `artisan`), lalu jalankan:

```powershell
powershell -ExecutionPolicy Bypass -File .\remove-customer-features.ps1
```

Skrip hanya menghapus file/folder sumber fitur pelanggan, verifikasi email/telepon, Fonnte, dan Qontak dari aplikasi. Tidak menghapus `artisan`, `vendor`, `.env`, file Laravel inti, atau gambar produk.

## Konfigurasi layanan lama

Versi internal ini tidak menggunakan verifikasi email, OTP WhatsApp, Fonnte, atau Qontak. Baris `FONNTE_*`, `QONTAK_*`, dan kredensial SMTP yang hanya dibuat untuk verifikasi pelanggan boleh dihapus dari `.env`. Jangan menghapus `APP_KEY`, `APP_URL`, atau konfigurasi database/session aplikasi.

## 4. Jalankan pembaruan database

```bash
php artisan optimize:clear
php artisan migrate
```

Jangan jalankan `migrate:fresh`, karena perintah itu menghapus seluruh tabel dan data.

## 5. Buat akun Owner/Kasir

Pada instalasi awal:

```bash
php artisan db:seed
```

Akun demo:
- Owner: `owner@waroeng.test` / `password`
- Kasir: `kasir@waroeng.test` / `password`

Jika proyek sudah punya akun Owner/Kasir, migration mempertahankannya. Pastikan akun Owner aktif dan password diketahui. Akun Kasir baru dibuat dari menu **Data Kasir** oleh Owner.

Ganti password akun demo sebelum digunakan secara online.

## 6. Jalankan dan tes

```bash
php artisan optimize:clear
php artisan test
php artisan serve
```

Buka `http://127.0.0.1:8000`. Halaman awal langsung mengarah ke login. Tidak ada menu Daftar.

## 7. Penggunaan lewat HP

Aplikasi menggunakan layout responsif Bootstrap. Setelah aplikasi di-deploy ke hosting dengan domain dan HTTPS, Owner/Kasir dapat membuka alamat web melalui Chrome Android. Pemilik tidak perlu menginstal Laragon atau memasang Laravel di HP. Pastikan seluruh halaman diuji pada ukuran layar HP sebelum dipakai operasional.

## Catatan kompatibilitas

- Paket ini ditargetkan untuk struktur Laravel 11–13 yang digunakan oleh proyek asal.
- Tes otomatis harus dijalankan pada instalasi Laravel penuh karena paket ini tidak menyertakan `artisan`, `vendor`, dan file inti proyek.
- Fitur transaksi online, delivery, OTP pelanggan, pengiriman email verifikasi, Fonnte, dan Qontak tidak lagi digunakan.
