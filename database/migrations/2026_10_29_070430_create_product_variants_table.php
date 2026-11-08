<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('name'); // مثلاً: "قرمز - سایز L"
            $table->json('attributes'); // { "color": "قرمز", "size": "L" }
            $table->decimal('price', 12, 0)->nullable(); // قیمت اختصاصی (اختیاری)
            $table->integer('stock')->default(0);
            $table->string('sku')->nullable(); // کد یکتا
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index(['product_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_variants');
    }
};