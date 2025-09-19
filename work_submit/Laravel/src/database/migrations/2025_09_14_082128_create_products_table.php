<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('products')) {
            Schema::create('products', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('category_id'); // 外部キー
                $table->string('name', 255);              // 修正: 100 → 255
                $table->unsignedInteger('price')->default(0);
                $table->text('description')->nullable();
                $table->string('image_path')->nullable();
                $table->timestamps();
                $table->softDeletes();                   // 論理削除
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
