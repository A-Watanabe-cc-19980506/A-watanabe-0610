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
    $email = 'admin000@sample.com';
    if (!User::where('email', $email)->exists()) {
    DB::table('users')->insert([
      'last_name_kana' => 'カンリシャ',
      'first_name_kana' => 'タロウ',
      'last_name' => '管理者',
      'first_name' => '太郎',
      'email' => 'admin000@sample.com',
      'password' => Hash::make('admin000'),
      'role' => User::ROLE_ADMIN,
    ]);
  }
}
}
