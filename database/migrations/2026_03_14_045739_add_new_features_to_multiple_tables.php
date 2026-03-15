<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Soft Deletes untuk Keamanan Operasional & Logika Laporan
        Schema::table('products', function (Blueprint $table) {
            $table->string('rack_location')->nullable()->after('stock')->comment('Posisi Rak Penyimpanan (e.g., A1, B2)');
            $table->string('branch_id')->nullable()->after('id')->comment('Gudang/Cabang');
            $table->softDeletes();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('tax_amount', 10, 2)->default(0)->after('total');
            $table->decimal('platform_fee', 10, 2)->default(0)->after('tax_amount')->comment('Potongan MDR QRIS / GoFood');
            $table->softDeletes();
        });

        Schema::table('customers', function (Blueprint $table) {
            $table->integer('mari_points')->default(0)->after('phone')->comment('Gamification Customer Points');
            $table->softDeletes();
        });

        Schema::table('promos', function (Blueprint $table) {
            $table->time('start_time')->nullable()->after('end_date')->comment('Unuk Flash Sale Scheduler');
            $table->time('end_time')->nullable()->after('start_time');
            $table->integer('max_usage')->nullable()->after('usage_limit')->comment('Voucher limit global');
        });
        
        Schema::table('goods_receipts', function (Blueprint $table) {
            $table->boolean('has_damaged_items')->default(false)->after('status')->comment('Barang rusak karantina');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['rack_location', 'branch_id']);
            $table->dropSoftDeletes();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['tax_amount', 'platform_fee']);
            $table->dropSoftDeletes();
        });

        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn('mari_points');
            $table->dropSoftDeletes();
        });

        Schema::table('promos', function (Blueprint $table) {
            $table->dropColumn(['start_time', 'end_time', 'max_usage']);
        });

        Schema::table('goods_receipts', function (Blueprint $table) {
            $table->dropColumn('has_damaged_items');
        });
    }
};
