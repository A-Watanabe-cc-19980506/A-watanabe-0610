<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NotificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('notifications')->insert([
            'title' => 'テスト',
            'text' => 'テスト',
            'start_at' => '2025/05/04',
            'end_at' => '2025/05/05',
        ]);
    }
}
