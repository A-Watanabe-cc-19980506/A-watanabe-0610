<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\File;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // サンプル画像の元パス（リポジトリ管理）
        $sampleImages = [
            'books.jpg',
            'fashion.jpg',
            'toys.jpg',
        ];

        foreach ($sampleImages as $imageFile) {
            $sourcePath = database_path('seeders/sample_images/' . $imageFile);
            $storagePath = 'public/products/' . $imageFile;

            // Storage にコピー
            if (!Storage::exists($storagePath)) {
                Storage::putFileAs('public/products', new File($sourcePath), $imageFile);
            }
        }

        DB::table('products')->insert([
            [
                'name' => 'ファッションサンプルA',
                'price' => 10000,
                'image_path' => 'products/fashion.jpg',
                'category_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'ファッションサンプルB',
                'price' => 20000,
                'image_path' => 'products/fashion.jpg',
                'category_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'ファッションサンプルC',
                'price' => 30000,
                'image_path' => 'products/fashion.jpg',
                'category_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'ホビーサンプルA',
                'price' => 5000,
                'image_path' => 'products/toys.jpg',
                'category_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'ホビーサンプルB',
                'price' => 4000,
                'image_path' => 'products/toys.jpg',
                'category_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'ホビーサンプルC',
                'price' => 3000,
                'image_path' => 'products/toys.jpg',
                'category_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => '書籍サンプルA',
                'price' => 3000,
                'image_path' => 'products/books.jpg',
                'category_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => '書籍サンプルB',
                'price' => 2000,
                'image_path' => 'products/books.jpg',
                'category_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => '書籍サンプルC',
                'price' => 1000,
                'image_path' => 'products/books.jpg',
                'category_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => '長めの名前で文字省略確認サンプルサンプルサンプル',
                'price' => 10000,
                'image_path' => 'products/fashion.jpg',
                'category_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
