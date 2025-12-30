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
    DB::table('users')->insert([
      'last_name_kana' => 'カンリシャ',
      'first_name_kana' => 'タロウ',
      'last_name_kanji' => '管理者',
      'first_name_kanji' => '太郎',
      'email' => 'admin000@sample.com',
      'password' => Hash::make('admin000'),
      'role' => User::ROLE_ADMIN,
    ]);

    DB::table('users')->insert([
      'last_name_kana'   => 'カワシマ',
      'first_name_kana'  => 'ユウタ',
      'last_name_kanji'  => '川島',
      'first_name_kanji' => '優汰',
      'email'            => 'kawashimayuta@icloud.com',
      'password'         => Hash::make('Yutakawashima'),
      'role'             => User::ROLE_USER,
    ]);
  }
}
