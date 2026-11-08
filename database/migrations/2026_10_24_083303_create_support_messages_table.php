<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('support_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('sender_type'); // 'user' یا 'admin'
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
            $table->index('created_at'); // برای حذف سریع پیام‌های قدیمی
        });
    }

    public function down(): void
    {
        Schema::drop('support_messages');
    }
};