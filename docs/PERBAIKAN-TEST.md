# Perbaikan Dua Pengujian

Pembaruan ini hanya menyelaraskan dua pengujian dengan aturan verifikasi akun yang diterapkan aplikasi.

1. `AccountVerificationTest`: setelah OTP WhatsApp valid, akun yang emailnya belum diverifikasi diarahkan ke `verification.notice`, bukan halaman utama. Tes juga memastikan `phone_verified_at` terisi dan `email_verified_at` tetap kosong.
2. `WaroengTest`: akun pelanggan kedua ditandai sudah memverifikasi email dan WhatsApp agar middleware tidak menghentikan permintaan lebih dahulu. Dengan demikian, pengujian benar-benar mencapai pemeriksaan kepemilikan pesanan dan mengharapkan HTTP 404.

Tidak ada perubahan pada logika aplikasi untuk menyamarkan kegagalan. Jalankan `php artisan test` pada proyek Laravel lengkap untuk memastikan seluruh rangkaian tes.
