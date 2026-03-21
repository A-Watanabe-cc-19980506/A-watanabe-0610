<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {

            $table->id();

            // 商品名
            $table->string('name');

            // 価格
            $table->integer('price');

            // 画像パス
            $table->string('image_path');

            // カテゴリID
            $table->foreignId('category_id');

            // 説明
            $table->text('description')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('products');
    }
}
