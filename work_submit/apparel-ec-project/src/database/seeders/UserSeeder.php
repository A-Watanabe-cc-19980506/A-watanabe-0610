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
        DB::table('users')->insert([
            [
                'name' => '管理者 太郎',
                'email' => 'admin000@sample.com',
                'password_hash' => Hash::make('admin000'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => '一般 太郎',
                'email' => 'user001@sample.com',
                'password_hash' => Hash::make('user001'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}