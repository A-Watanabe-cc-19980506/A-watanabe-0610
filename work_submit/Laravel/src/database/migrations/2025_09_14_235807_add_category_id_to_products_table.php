<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
  public function up(): void
  {
    if (!Schema::hasTable('categories') || !Schema::hasTable('products')) return;
    if (!Schema::hasColumn('products','category_id')) {
      Schema::table('products', function (Blueprint $table) {
        $table->unsignedBigInteger('category_id')->nullable()->after('id');
      });
    } else {
      try { DB::statement('ALTER TABLE `products` MODIFY `category_id` BIGINT UNSIGNED NULL'); } catch (\Throwable $e) {}
    }
    try { DB::table('products')->where('category_id', 0)->update(['category_id' => null]); } catch (\Throwable $e) {}
    try {
      DB::statement('UPDATE `products` p LEFT JOIN `categories` c ON p.`category_id` = c.`id` SET p.`category_id` = NULL WHERE p.`category_id` IS NOT NULL AND c.`id` IS NULL');
    } catch (\Throwable $e) {}
    $exists = DB::selectOne("SELECT COUNT(*) AS c FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products' AND COLUMN_NAME = 'category_id' AND REFERENCED_TABLE_NAME = 'categories'");
    if ((int)($exists->c ?? 0) === 0) {
      Schema::table('products', function (Blueprint $table) {
        $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
      });
    }
  }

  public function down(): void
  {
    if (!Schema::hasTable('products')) return;
    $fkName = DB::table('information_schema.KEY_COLUMN_USAGE')
      ->whereRaw('TABLE_SCHEMA = DATABASE()')
      ->where('TABLE_NAME','products')
      ->where('COLUMN_NAME','category_id')
      ->where('REFERENCED_TABLE_NAME','categories')
      ->value('CONSTRAINT_NAME');
    if ($fkName) {
      Schema::table('products', function (Blueprint $table) use ($fkName) {
        $table->dropForeign($fkName);
      });
    }
    if (Schema::hasColumn('products','category_id')) {
      Schema::table('products', function (Blueprint $table) {
        $table->dropColumn('category_id');
      });
    }
  }
};
