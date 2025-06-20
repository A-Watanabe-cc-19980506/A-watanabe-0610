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
        'first_name_kana' => 'タロウ',
        'last_name_kanji' => '管理者',
        'first_name_kanji' => '太郎',
        'password' => Hash::make('admin000'),
        'role' => 1,
        'created_at' => now(),
        'updated_at' => now(),
      ]
    );

    User::firstOrCreate(
      ['email' => 'user000@sample.com'],
      [
        'last_name_kana' => 'テスト',
        'first_name_kana' => 'タロウ',
        'last_name_kanji' => 'てすと',
        'first_name_kanji' => '太郎',
        'password' => Hash::make('user000'),
        'role' => 0,
        'created_at'      => now(),
        'updated_at'      => now(),
      ]
    );
  }
}
