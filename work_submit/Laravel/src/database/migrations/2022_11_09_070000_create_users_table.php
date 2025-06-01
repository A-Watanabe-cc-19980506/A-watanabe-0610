<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->increments('id')->length(10);
            $table->string('last_name_kana')->length(255);
            $table->string('first_name_kana')->length(255);
            $table->string('last_name_kanji')->length(255);
            $table->string('first_name_kanji')->length(255);
            $table->string('email')->unique()->length(255);
            $table->string('password')->length(255);
            $table->integer('role')->length(10);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}
