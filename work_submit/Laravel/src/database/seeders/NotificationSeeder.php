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
            [
                'title' => 'お知らせA',
                'text' => 'お知らせAの内容です。',
                'start_at' => '2025-10-01',
                'end_at' => '2025-10-10',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'お知らせB長めタイトルタイトルタイトルタイトルタイトルタイトルタイトル',
                'text' => 'お知らせBの内容です。',
                'start_at' => '2025-10-05',
                'end_at' => '2025-10-15',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'お知らせC',
                'text' => 'お知らせCの内容。',
                'start_at' => '2025-10-12',
                'end_at' => '2025-10-20',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
