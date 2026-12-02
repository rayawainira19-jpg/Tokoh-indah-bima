<?php

use Illuminate\Database\Migrations\Migration;

// Kompatibilitas nama migration lama. Verifikasi email/telepon tidak lagi dipakai
// karena hanya Owner dan Kasir yang dapat memiliki akun aplikasi.
return new class extends Migration
{
    public function up(): void
    {
        // Tidak ada perubahan skema.
    }

    public function down(): void
    {
        // Tidak ada perubahan skema.
    }
};
