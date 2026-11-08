<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            // حذف ستون قدیمی
            $table->dropColumn('max_discount');
            // افزودن ستون جدید با ظرفیت بسیار بالاتر
            $table->unsignedBigInteger('max_discount')->nullable()->after('min_order_amount');
        });
    }

    public function down(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            $table->dropColumn('max_discount');
            $table->unsignedInteger('max_discount')->nullable()->after('min_order_amount');
        });
    }
};