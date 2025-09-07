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
    // 管理者ユーザーを作成
    DB::table('users')->insert([
      'last_name_kana' => 'カンリシャ',
      'first_name_kana' => 'タロウ',
      'last_name_kanji' => '管理者',
      'first_name_kanji' => '太郎',
      'email' => 'admin000@sample.com',
      'password' => Hash::make('admin000'),
      'role' => 1,
      'created_at' => now(),
      'updated_at' => now(),
    ]);

    // 一般ユーザーを作成（テスト用）
    DB::table('users')->insert([
      'last_name_kana' => 'イッパン',
      'first_name_kana' => 'ジロウ',
      'last_name_kanji' => '一般',
      'first_name_kanji' => '次郎',
      'email' => 'user@sample.com',
      'password' => Hash::make('password'),
      'role' => 0,
      'created_at' => now(),
      'updated_at' => now(),
    ]);
  }
}
