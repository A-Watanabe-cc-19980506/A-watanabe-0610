<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
  /**
   * Run the database seeds.
   *
   * @return void
   */
  public function run()
  {
    $users = [
      [
        'last_name_kana' => 'カンリシャ',
        'first_name_kana' => 'タロウ',
        'last_name_kanji' => '管理者',
        'first_name_kanji' => '太郎',
        'email' => 'admin000@sample.com',
        'password' => Hash::make('admin000'),
        'role' => 1,
      ],
      [
        'last_name_kana' => 'イッパン',
        'first_name_kana' => 'ユウコ',
        'last_name_kanji' => '一般',
        'first_name_kanji' => '夕子',
        'email' => 'ippan1234@test.com',
        'password' => Hash::make('ippan1234'),
        'role' => 0,
      ]
    ];

    DB::table('users')->insert($users);


  }
}
