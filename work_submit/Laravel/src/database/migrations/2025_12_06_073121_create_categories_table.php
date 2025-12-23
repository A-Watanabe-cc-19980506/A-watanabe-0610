<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
          
            if (!Schema::hasColumn('categories', 'category')) {
                $table->string('category', 255)->nullable(false);
            }
            if (!Schema::hasColumn('categories', 'category_img_path')) {
                $table->string('category_img_path', 255)->nullable(false);
            }
            if (!Schema::hasColumn('categories', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            if (Schema::hasColumn('categories', 'category')) {
                $table->dropColumn('category');
            }
            if (Schema::hasColumn('categories', 'category_img_path')) {
                $table->dropColumn('category_img_path');
            }
            if (Schema::hasColumn('categories', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });
    }
};