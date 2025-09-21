<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
  {
    if (!Schema::hasTable('products')) return;

    if (!Schema::hasColumn('products','category_id')) {
      Schema::table('products', function (Blueprint $table) {
        $table->unsignedBigInteger('category_id')->after('id');
      });
      // 外部キーは別呼び出しで（存在チェックしつつ）
      if (!Schema::hasColumn('categories','id')) return;
      Schema::table('products', function (Blueprint $table) {
        $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
      });
    }
  }

  public function down(): void
  {
    if (!Schema::hasTable('products')) return;

    Schema::table('products', function (Blueprint $table) {
      if (Schema::hasColumn('products','category_id')) {
        try { $table->dropForeign(['category_id']); } catch (\Throwable $e) {}
        $table->dropColumn('category_id');
      }
    });
  }
};
