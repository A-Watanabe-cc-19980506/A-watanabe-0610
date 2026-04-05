<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNewsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('news', function (Blueprint $table) {

            $table->id();

            // タイトル
            $table->string('title', 255);

            // 本文
            $table->string('body', 255);

            // 掲載開始日
            $table->date('start_date');

            // 掲載終了日
            $table->date('end_date');

            // 作成日時 / 更新日時
            $table->timestamps();

            // 論理削除
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('news');
    }
}
