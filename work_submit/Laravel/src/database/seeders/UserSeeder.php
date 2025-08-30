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
  public function run(){
    $adminEmail = 'admin000@example.com';
    if (!User::where('email', $adminEmail)->exists()) {
    DB::table('users')->insert([
        'last_name_kana' => 'カンリシャ',
        'first_name_kana' => 'タロウ',
        'last_name' => '管理者',
        'first_name' => '太郎',
        'email' => $adminEmail,
        'password' => Hash::make('admin000'),
        'role' => User::ROLE_ADMIN,
    ]);
    }

    $userEmail = 'user000@example.com';
    if (!User::where('email', $userEmail)->exists()) {
    DB::table('users')->insert([
        'last_name_kana' => 'イッパン',
        'first_name_kana' => 'ハナコ',
        'last_name' => '一般',
        'first_name' => '花子',
        'email' => $userEmail,
        'password' => Hash::make('user000'),
        'role' => User::ROLE_USER,
    ]);
    }
  }
}
