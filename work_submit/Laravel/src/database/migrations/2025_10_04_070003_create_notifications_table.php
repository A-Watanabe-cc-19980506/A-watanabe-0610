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
          $table->bigIncrements('id')->notNullable();        
          $table->string('title', 255)->notNullable();      
          $table->string('text', 255)->notNullable();       
          $table->date('start_at')->notNullable();
          $table->date('end_at')->notNullable();        
          $table->timestamps();                             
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
        Schema::dropIfExists('notifications');
    }
}