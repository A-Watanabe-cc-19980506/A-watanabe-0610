<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // 管理者
        DB::table('users')->updateOrInsert(
            ['email' => 'admin000@sample.com'],
            [
                'last_name_kana'   => 'カンリシャ',
                'first_name_kana'  => 'タロウ',
                'last_name_kanji'  => '管理者',
                'first_name_kanji' => '太郎',
                'password'         => Hash::make('admin000'),
                'role'             => 1,
                'updated_at'       => $now,
                'created_at'       => $now,
            ]
        );

        // 一般ユーザー（テスト用）
        DB::table('users')->updateOrInsert(
            ['email' => 'user@sample.com'],
            [
                'last_name_kana'   => 'イッパン',
                'first_name_kana'  => 'ジロウ',
                'last_name_kanji'  => '一般',
                'first_name_kanji' => '次郎',
                'password'         => Hash::make('password'),
                'role'             => 0,
                'updated_at'       => $now,
                'created_at'       => $now,
            ]
        );
    }
}