<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFavoritesTable extends Migration
{
    public function up()
    {
        Schema::create('favorites', function (Blueprint $table) {
            $table->id();

            // ユーザーID
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // 商品ID
            $table->foreignId('product_id')
                ->constrained()
                ->cascadeOnDelete();

            // 同じユーザーが同じ商品を重複登録できないようにする
            $table->unique(['user_id', 'product_id']);

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('favorites');
    }
}