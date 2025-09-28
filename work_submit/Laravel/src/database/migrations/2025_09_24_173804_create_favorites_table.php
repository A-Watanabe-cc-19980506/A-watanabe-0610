<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('favorites', function (Blueprint $table) {
            $table->id();

            // users.id は int unsigned なので unsignedInteger を使用
            $table->unsignedInteger('user_id');
            $table->foreign('user_id', 'favorites_user_id_fk')
                  ->references('id')->on('users')
                  ->cascadeOnDelete();

            // products.id は bigint unsigned（id()/bigIncrements）なので foreignId でOK
            $table->foreignId('product_id')
                  ->constrained('products')
                  ->cascadeOnDelete();

            $table->timestamps();

            // 二重登録防止
            $table->unique(['user_id','product_id'], 'favorites_user_product_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('favorites');
    }
};
