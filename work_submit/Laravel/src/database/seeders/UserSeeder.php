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
    User::firstOrCreate(
      ['email' => 'admin000@sample.com'],
      [
        'last_name_kana' => 'カンリシャ',
        'first_name_kana' => 'イチロウ',
        'last_name_kanji' => '管理者',
        'first_name_kanji' => '一郎',
        'email' => 'admin000@sample.com',
        'password' => Hash::make('admin000'),
        'role' => 1,
      ]
    );

    User::firstOrCreate(
      ['email' => 'user123@sample.com'],
      [
        'last_name_kana' => 'リヨウシャ',
        'first_name_kana' => 'ジロウ',
        'last_name_kanji' => '利用者',
        'first_name_kanji' => '次郎',
        'email' => 'user123@sample.com',
        'password' => Hash::make('user123'),
        'role' => 0,
      ]
    );
  }
}
