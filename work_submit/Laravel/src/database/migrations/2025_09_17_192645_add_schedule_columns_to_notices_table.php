<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
  {
    if (!Schema::hasTable('notices')) return;

    if (!Schema::hasColumn('notices','start_at')) {
      Schema::table('notices', function (Blueprint $table) {
        $table->date('start_at')->nullable()->after('body');
      });
    }
    if (!Schema::hasColumn('notices','end_at')) {
      Schema::table('notices', function (Blueprint $table) {
        $table->date('end_at')->nullable()->after('start_at');
      });
    }
  }

  public function down(): void
  {
    if (!Schema::hasTable('notices')) return;

    Schema::table('notices', function (Blueprint $table) {
      if (Schema::hasColumn('notices','end_at')) $table->dropColumn('end_at');
      if (Schema::hasColumn('notices','start_at')) $table->dropColumn('start_at');
    });
  }
};
