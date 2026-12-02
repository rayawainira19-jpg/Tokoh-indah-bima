<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('orders') && Schema::hasColumn('orders', 'dining_table_id')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropForeign(['dining_table_id']);
                $table->dropColumn('dining_table_id');
            });
        }

        Schema::dropIfExists('dining_tables');
    }

    public function down(): void
    {
        Schema::create('dining_tables', function (Blueprint $table) {
            $table->id();
            $table->string('number', 10)->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        if (Schema::hasTable('orders') && ! Schema::hasColumn('orders', 'dining_table_id')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->foreignId('dining_table_id')->nullable()->constrained()->nullOnDelete();
            });
        }
    }
};
