<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id(); 
            $table->string('name', 255)->comment('商品名');
            $table->integer('price')->comment('商品価格');
            $table->string('image_path', 255)->nullable()->comment('商品画像パス');
            $table->unsignedBigInteger('category_id')->comment('カテゴリID');
            $table->timestamps(); 
            $table->softDeletes(); 

            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products');
    }
}

