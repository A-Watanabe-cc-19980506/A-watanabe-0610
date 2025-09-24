<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
  {
    Schema::create('products', function (Blueprint $table) {
      $table->id();
      // categories が先に作成される前提（このファイルのタイムスタンプを後ろに）
      $table->foreignId('category_id')
            ->constrained('categories')
            ->cascadeOnDelete();
      $table->string('name', 255);
      $table->unsignedInteger('price')->default(0);
      $table->text('description')->nullable();
      $table->string('image_path')->nullable();
      $table->softDeletes();
      $table->timestamps();
    });
  }

  public function down(): void
  {
    Schema::dropIfExists('products');
  }
};
