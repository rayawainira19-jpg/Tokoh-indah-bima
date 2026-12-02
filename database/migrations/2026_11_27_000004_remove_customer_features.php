<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Data yang hanya digunakan fitur pelanggan lama tidak lagi diperlukan.
        // Tabel relasi dihapus lebih dahulu agar penghapusan akun tidak meninggalkan data terkait.
        Schema::dropIfExists('testimonials');
        Schema::dropIfExists('customer_addresses');
        Schema::dropIfExists('phone_verifications');

        if (Schema::hasTable('users') && Schema::hasColumn('users', 'role')) {
            // Akun pelanggan lama dihapus; foreign key orders.user_id yang lama
            // menggunakan nullOnDelete sehingga transaksi POS tidak kehilangan referensi pembuatnya.
            DB::table('users')->where('role', 'customer')->delete();

            // Role lain yang tidak dikenal dinonaktifkan agar tidak bisa masuk.
            if (Schema::hasColumn('users', 'is_active')) {
                DB::table('users')->whereNotIn('role', ['owner', 'cashier'])->update(['is_active' => false]);
            }
        }

        // Pesanan online lama adalah alur pelanggan; hapus beserta item dan pembayarannya.
        // Transaksi kasir (source=pos) tetap dipertahankan.
        if (Schema::hasTable('orders') && Schema::hasColumn('orders', 'source')) {
            $onlineOrderIds = DB::table('orders')->where('source', '!=', 'pos')->pluck('id');

            if ($onlineOrderIds->isNotEmpty()) {
                if (Schema::hasTable('transactions')) {
                    $transactionIds = DB::table('transactions')->whereIn('order_id', $onlineOrderIds)->pluck('id');
                    if ($transactionIds->isNotEmpty() && Schema::hasTable('payments')) {
                        DB::table('payments')->whereIn('transaction_id', $transactionIds)->delete();
                    }
                    if ($transactionIds->isNotEmpty()) {
                        DB::table('transactions')->whereIn('id', $transactionIds)->delete();
                    }
                }

                if (Schema::hasTable('order_items')) {
                    DB::table('order_items')->whereIn('order_id', $onlineOrderIds)->delete();
                }

                DB::table('orders')->whereIn('id', $onlineOrderIds)->delete();
            }
        }

        // Hapus keterkaitan identitas pelanggan dari transaksi kasir lama.
        if (Schema::hasTable('orders')) {
            if (Schema::hasColumn('orders', 'user_id')) {
                Schema::table('orders', function (Blueprint $table) {
                    $table->dropForeign(['user_id']);
                    $table->dropColumn('user_id');
                });
            }

            $legacyOrderColumns = array_values(array_filter(
                ['customer_name', 'phone', 'address', 'delivery_fee'],
                fn (string $column) => Schema::hasColumn('orders', $column),
            ));
            if ($legacyOrderColumns !== []) {
                Schema::table('orders', fn (Blueprint $table) => $table->dropColumn($legacyOrderColumns));
            }
        }

        if (Schema::hasTable('users')) {
            $legacyUserColumns = array_values(array_filter(
                ['phone_verified_at', 'phone'],
                fn (string $column) => Schema::hasColumn('users', $column),
            ));
            if ($legacyUserColumns !== []) {
                Schema::table('users', fn (Blueprint $table) => $table->dropColumn($legacyUserColumns));
            }
        }

        // Pengaturan khusus katalog/pemesanan publik tidak digunakan di mode internal.
        if (Schema::hasTable('store_settings')) {
            DB::table('store_settings')->whereIn('key', [
                'tagline', 'description', 'advantages', 'whatsapp', 'is_open', 'maps_url',
                'delivery_fee', 'hero_image',
            ])->delete();
        }
    }

    public function down(): void
    {
        // Migration ini menghapus data identitas pelanggan secara permanen.
        // Pulihkan database dari backup untuk membatalkan perubahan ini.
    }
};
