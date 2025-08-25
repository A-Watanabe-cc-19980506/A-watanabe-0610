<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNotificationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
    Schema::create('notifications', function (Blueprint $table) {
        $table->id();
        $table->string('title');      // タイトル
        $table->text('text');         // お知らせ内容
        $table->date('start_at');     // 開始日
        $table->date('end_at');       // 終了日
        $table->timestamps();         // created_at, updated_at
    });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('notifications');
    }
}
