<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SeederSample extends Seeder
{
    public function run()
    {
        DB::table('samples')->insert([
            [
                'column1' => 'テスト1',
                'column2' => 100,
                'column3' => now(),
            ],
            [
                'column1' => 'テスト2',
                'column2' => 200,
                'column3' => now(),
            ],
            [
                'column1' => 'テスト3',
                'column2' => 300,
                'column3' => now(),
            ],
        ]);
    }
}
