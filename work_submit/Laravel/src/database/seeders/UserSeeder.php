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
    // 管理者
    DB::table('users')->updateOrInsert(
      ['email' => 'admin000@sample.com'],
      [
        'last_name_kana' => 'カンリシャ',
        'first_name_kana' => 'タロウ',
        'last_name_kanji' => '管理者',
        'first_name_kanji' => '太郎',
        'password' => Hash::make('admin000'),
        'role' => 1,
      ]
    );

    // 一般ユーザー
    DB::table('users')->updateOrInsert(
      ['email' => 'user000@sample.com'],
      [
        'last_name_kana' => 'イッパン',
        'first_name_kana' => 'ハナコ',
        'last_name_kanji' => '一般',
        'first_name_kanji' => '花子',
        'password' => Hash::make('user000'),
        'role' => 0,
      ]
    );
  }
}
