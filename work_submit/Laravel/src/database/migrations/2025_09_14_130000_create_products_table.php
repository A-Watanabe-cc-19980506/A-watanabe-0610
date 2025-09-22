<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
  public function up(): void
  {
    // ▼テーブルが無い新規環境：フルスキーマで作成（FK含む）
    if (!Schema::hasTable('products')) {
      Schema::create('products', function (Blueprint $table) {
        $table->id();
        // categories が先に作られている前提（このファイルのタイムスタンプを後ろにする）
        $table->foreignId('category_id')
              ->constrained('categories')
              ->cascadeOnDelete();
        $table->string('name', 255);       // 255 で統一
        $table->unsignedInteger('price')->default(0);
        $table->text('description')->nullable();
        $table->string('image_path')->nullable();
        $table->softDeletes();
        $table->timestamps();
      });
      return;
    }

    // ▼既存テーブルがある環境（開発中の再実行など）：不足分を補う（安全ガード）
    Schema::table('products', function (Blueprint $table) {
      // カラム補填
      if (!Schema::hasColumn('products', 'category_id')) {
        $table->unsignedBigInteger('category_id')->nullable()->after('id');
      }
      if (!Schema::hasColumn('products', 'deleted_at')) {
        $table->softDeletes();
      }
    });

    // name を 255 に揃える（MySQL想定の軽微 ALTER）
    try {
      DB::statement('ALTER TABLE `products` MODIFY `name` VARCHAR(255)');
    } catch (\Throwable $e) {
      // ドライバ差異や既に 255 の場合は無視
    }

    // category_id の不正値を NULL に補正（0 や存在しない ID）
    try { DB::table('products')->where('category_id', 0)->update(['category_id' => null]); } catch (\Throwable $e) {}
    try {
      DB::statement(
        'UPDATE `products` p
           LEFT JOIN `categories` c ON p.`category_id` = c.`id`
           SET p.`category_id` = NULL
         WHERE p.`category_id` IS NOT NULL
           AND c.`id` IS NULL'
      );
    } catch (\Throwable $e) {}

    // FK 未付与なら付与
    $exists = DB::selectOne("
      SELECT COUNT(*) AS c
        FROM information_schema.KEY_COLUMN_USAGE
       WHERE TABLE_SCHEMA = DATABASE()
         AND TABLE_NAME = 'products'
         AND COLUMN_NAME = 'category_id'
         AND REFERENCED_TABLE_NAME = 'categories'
    ");
    if ((int)($exists->c ?? 0) === 0) {
      Schema::table('products', function (Blueprint $table) {
        $table->foreign('category_id')
              ->references('id')->on('categories')
              ->onDelete('cascade');
      });
    }
  }

  public function down(): void
  {
    Schema::dropIfExists('products');
  }
};
