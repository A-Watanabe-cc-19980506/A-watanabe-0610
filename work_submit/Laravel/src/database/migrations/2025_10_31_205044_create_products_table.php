<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id(); // id (PK)
            $table->string('name', 255); // 商品名
            $table->integer('price'); // 商品価格
            $table->string('image_path', 255); // 商品画像パス
            $table->unsignedBigInteger('category_id'); // カテゴリID（FK）
            $table->timestamps();
            $table->softDeletes(); // deleted_at

            // 外部キー制約
            $table->foreign('category_id')
                ->references('id')
                ->on('categories')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('products');
    }
}
