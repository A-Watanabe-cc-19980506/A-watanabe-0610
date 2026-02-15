<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Favorites extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('favorites', function (Blueprint $table) {
            $table->increments('id')->notNull();
            $table->bigInteger('user_id')->constrained()->onDelete('cascade')->notNull();
            $table->bigInteger('product_id')->constrained()->onDelete('cascade')->notNull();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            //ユーザーは１品に対して1回しかいいねできない
            $table->unique(['user_id', 'product_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }

}