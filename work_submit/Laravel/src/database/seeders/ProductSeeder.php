<?php

namespace Database\Seeders;
use App\Models\Product; 
// use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Product::create([
       'name' => 'あ',
        'price' => 10,
        'category_id' => 1,
        'image_path' => 'img/category/books.jpg', 
        ]);
    }

}
