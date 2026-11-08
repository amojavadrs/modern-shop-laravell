<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('orders', 'admin_viewed_at')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->timestamp('admin_viewed_at')->nullable()->after('status');
            });

            // سفارش‌های قبلی را «دیده‌شده» علامت بزن تا badge قدیمی‌ها نیاید
            DB::table('orders')->update(['admin_viewed_at' => now()]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('orders', 'admin_viewed_at')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropColumn('admin_viewed_at');
            });
        }
    }
};