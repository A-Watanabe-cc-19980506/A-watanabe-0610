<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id(); // id INT PRIMARY KEY
            $table->string('category', 255); // カテゴリ名
            $table->string('category_img_path', 255); // 画像パス
            $table->timestamps();
            $table->softDeletes(); // deleted_at
        });
    }
    public function down()
    {
        Schema::dropIfExists('categories');
    }
}
