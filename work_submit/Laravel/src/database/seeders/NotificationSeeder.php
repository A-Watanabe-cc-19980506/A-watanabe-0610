<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class NotificationsTableSeeder extends Seeder
{
  /**
     * Run the database seeds.
     *
  * @return void
     */
    public function run(): void
    {
      DB::table('notifications')->insert([
        [
          'title' => 'こんにちは',
          'text' => '挨拶をしましょう。',
          'start_at' => Carbon::now(),
          'end_at' => Carbon::now()->addDays(7),
          'created_at' => Carbon::now(),
          'updated_at' => Carbon::now(),
        ],
      ]);
    }
}

?>