<?php

namespace Database\Seeders;

use Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\CategoryModel;
use Faker\Provider\DateTime;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('categories')->insert([
            'category'  => 'ファッション',
            'category_img_path'  => 'Laravel\src\storage\app\public\category\fashion.jpg',
        ]);
        DB::table('categories')->insert([
            'category'  => 'ホビー',
            'category_img_path'  => 'Laravel\src\storage\app\public\category\toys.jpg',
        ]);
        DB::table('categories')->insert([
            'category'  => '書籍',
            'category_img_path'  => 'Laravel\src\storage\app\public\category\books.jpg',
        ]);
    }
}
