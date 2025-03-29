<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */

    public function run()
    {
        DB::table('categories')->insert([
            'category' => 'ファッション',
            'category_img_path' => 'img\category\fashion.jpg',
        ]);

        DB::table('categories')->insert([
            'category' => 'ホビー',
            'category_img_path' => 'img\category\toys.jpg',
        ]);

        DB::table('categories')->insert([
            'category' => '書籍',
            'category_img_path' => 'img\category\books.jpg',
        ]);

        DB::table('users')->insert([
            'last_name_kana' => 'カンリシャ',
            'first_name_kana' => 'タロウ',
            'last_name_kanji' => '管理者',
            'first_name_kanji' => '太郎',
            'email' => 'admin000@sample.com',
            'password' => Hash::make('admin000'),
            'role' => 1,
        ]);

        DB::table('users')->insert([
            'last_name_kana' => 'イッパン',
            'first_name_kana' => 'ハナコ',
            'last_name_kanji' => '一般',
            'first_name_kanji' => '花子',
            'email' => 'user111@sample.com',
            'password' => Hash::make('user111'),
            'role' => 0,
        ]);
    }
}
