# Panduan Pengembangan INDAH BIMA

- Aplikasi menggunakan Laravel 13 dan PHP 8.3+.
- Baca `README.md`, `composer.json`, `.env.example`, routes, migrations, models, controllers, dan tests sebelum mengubah proyek.
- Pertahankan dua role aplikasi: `owner` dan `cashier`.
- Aset UI utama berada di `public/css/indahbima.css` dan `public/js/indahbima.js`.
- Jangan menambahkan kembali fitur pelanggan online atau meja makan tanpa persetujuan pemilik proyek.
- Jangan membaca, menyalin, atau memasukkan `.env` ke dalam arsip hasil kerja.
- Setelah perubahan, jalankan pemeriksaan sintaks, `php artisan route:list`, migration/test jika lingkungan mendukung, dan jelaskan pemeriksaan yang belum dapat dijalankan.
