<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFavoritesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('favorites', function (Blueprint $table) {
            $table->id(); // id カラム（自動インクリメントの主キー）

            // user_id カラム（bigint unsigned 型で外部キー制約）
            $table->bigInteger('user_id')->unsigned();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            // product_id カラム（bigint unsigned 型で外部キー制約）
            $table->bigInteger('product_id')->unsigned();
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');

            $table->timestamps(); // created_at, updated_at タイムスタンプ
        });
    }

    public function down()
    {
        Schema::dropIfExists('favorites'); // favorites テーブルを削除
    }
}
