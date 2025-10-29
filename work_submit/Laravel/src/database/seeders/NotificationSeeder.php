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
                'title' => 'お知らせA 表示期間内',
                'text' => '表示期間内です。',
                'start_at' => '2025-10-01',
                'end_at' => '2025-10-31',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'お知らせB 表示期間内 長めタイトルタイトルタイトルタイトルタイトルタイトルタイトル',
                'text' => '表示期間内です。表示期間内です。表示期間内です。表示期間内です。表示期間内です。表示期間内です。表示期間内です。',
                'start_at' => '2025-10-05',
                'end_at' => '2025-10-31',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => '改行を含むお知らせ内容',
                'text' => "以下の日程でシステムメンテナンスを実施します。\nご不便をおかけしますが、ご協力をお願いいたします。\n\n【日時】\n2025年10月29日 02:00〜04:00",
                'start_at' => '2025-10-05',
                'end_at' => '2025-10-31',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => '過去日のお知らせ',
                'text' => '過去日のお知らせです。',
                'start_at' => '2025-10-12',
                'end_at' => '2025-10-20',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => '未来日のお知らせ',
                'text' => '未来日のお知らせです。',
                'start_at' => '2025-11-1',
                'end_at' => '2025-12-31',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
