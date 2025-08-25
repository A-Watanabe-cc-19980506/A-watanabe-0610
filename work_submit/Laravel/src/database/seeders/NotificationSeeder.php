<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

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
                'title'     => 'システムメンテナンスのお知らせ',
                'text'      => '9月1日 0:00〜6:00までメンテナンスを行います。',
                'start_at'  => Carbon::now(),
                'end_at'    => Carbon::now()->addDays(7),
                'created_at'=> Carbon::now(),
                'updated_at'=> Carbon::now(),
            ],
            [
                'title'     => '新機能追加のお知らせ',
                'text'      => '商品検索機能を追加しました！ぜひご利用ください。',
                'start_at'  => Carbon::now(),
                'end_at'    => Carbon::now()->addDays(30),
                'created_at'=> Carbon::now(),
                'updated_at'=> Carbon::now(),
            ],
        ]);
    }   
    }

