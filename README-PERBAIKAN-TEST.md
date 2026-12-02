# Perbaikan test usang setelah penghapusan fitur pelanggan

Dua kegagalan pada `AccountVerificationTest` berasal dari test lama yang masih membuat akun dengan `User::CUSTOMER`. Pada sistem internal yang hanya memiliki role `OWNER` dan `CASHIER`, konstanta tersebut memang sudah tidak ada dan test verifikasi pelanggan tidak lagi relevan.

## Cara menjalankan

1. Ekstrak folder/file patch ke folder utama proyek Laravel (folder yang berisi `artisan`).
2. Buka PowerShell di folder proyek tersebut.
3. Jalankan:

```powershell
powershell -ExecutionPolicy Bypass -File .\remove-obsolete-account-verification-test.ps1
```

4. Jalankan ulang:

```bash
php artisan optimize:clear
php artisan test
```

Skrip hanya menghapus `tests/Feature/AccountVerificationTest.php`. Skrip tidak mengubah model, route, migration, database, maupun fitur Owner/Kasir.

**Jangan** menambahkan kembali konstanta `CUSTOMER` ke `User.php`, karena itu akan menghidupkan kembali konsep role pelanggan yang sudah dihapus dari sistem.
