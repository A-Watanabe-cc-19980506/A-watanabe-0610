<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
  public function up(): void
  {
    Schema::table('notices', function (Blueprint $table) {
      $table->date('start_at')->nullable();
      $table->date('end_at')->nullable();
    });
    // 既存データがある場合は NULL のままでもOK。必須制約はアプリ側バリデーションで担保。
  }
  public function down(): void
  {
    Schema::table('notices', function (Blueprint $table) {
      $table->dropColumn(['start_at','end_at']);
    });
  }
};
