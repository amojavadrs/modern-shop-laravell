<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // ✅ قیمت snapshot در سبد خرید
        if (!Schema::hasColumn('cart_items', 'price')) {
            Schema::table('cart_items', function (Blueprint $table) {
                $table->decimal('price', 12, 0)->nullable()->after('quantity');
            });
        }

        // ✅ اطمینان از وجود variant_id و variant_name در اقلام سفارش
        if (!Schema::hasColumn('order_items', 'variant_id')) {
            Schema::table('order_items', function (Blueprint $table) {
                $table->foreignId('variant_id')->nullable()->after('product_id')
                      ->constrained('product_variants')->nullOnDelete();
            });
        }

        if (!Schema::hasColumn('order_items', 'variant_name')) {
            Schema::table('order_items', function (Blueprint $table) {
                $table->string('variant_name')->nullable()->after('product_name');
            });
        }
    }

    public function down(): void {}
};