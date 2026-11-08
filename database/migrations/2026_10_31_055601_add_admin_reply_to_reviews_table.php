<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->text('admin_reply')->nullable()->after('is_approved');
            $table->timestamp('admin_reply_at')->nullable()->after('admin_reply');
            $table->foreignId('admin_reply_user_id')->nullable()->after('admin_reply_at')
                ->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropConstrainedForeignId('admin_reply_user_id');
            $table->dropColumn(['admin_reply', 'admin_reply_at']);
        });
    }
};