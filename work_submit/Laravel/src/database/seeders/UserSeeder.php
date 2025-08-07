<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
  /**
   * Run the database seeds.
   *
   * @return void
   */
  public function run()
  {
    User::create([
      'last_name_kana' => 'カンリシャ',
      'first_name_kana' => 'タロウ',
      'last_name_kanji' => '管理者',
      'first_name_kanji' => '太郎',
      'email' => 'admin000@sample.com',
      'password' => Hash::make('admin000'),
      'role' => User::ROLE_ADMIN,
      'name' => '管理者太郎',
    ]);

    // 一般ユーザー
    User::create([
      'last_name_kana' => 'イッパン',
      'first_name_kana' => 'ジロウ',
      'last_name_kanji' => '一般',
      'first_name_kanji' => '次郎',
      'email' => 'user001@sample.com',
      'password' => Hash::make('user001'),
      'role' => User::ROLE_GENERAL,
      'name' => '一般次郎',
  ]);
  }
}