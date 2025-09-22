<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
  {
    // 既にあれば何もしない（既存DBを壊さない）
    if (Schema::hasTable('notices')) return;

    Schema::create('notices', function (Blueprint $table) {
      $table->id();
      $table->string('title', 255);
      $table->text('body');
      $table->date('start_at');
      $table->date('end_at');
      $table->softDeletes();
      $table->timestamps();
    });
  }

  public function down(): void
  {
    Schema::dropIfExists('notices');
  }
};
