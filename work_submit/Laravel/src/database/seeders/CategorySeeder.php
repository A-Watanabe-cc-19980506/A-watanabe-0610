<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // 何度実行しても同じ「category」なら更新、なければ作成
        DB::table('categories')->updateOrInsert(
            ['category' => 'ファッション'],
            ['category_img_path' => 'img/category/fashion.jpg']
        );

        DB::table('categories')->updateOrInsert(
            ['category' => 'ホビー'],
            ['category_img_path' => 'img/category/toys.jpg']
        );

        DB::table('categories')->updateOrInsert(
            ['category' => '書籍'],
            ['category_img_path' => 'img/category/books.jpg']
        );
    }
}
