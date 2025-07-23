<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class PuroductsTableSeeder extends Seeder
{
  /**
     * Run the database seeds.
     *
  * @return void
     */
    public function run(): void
    {
      DB::table('products')->insert([
        [
          'name' => 'お菓子作り',
          'price' => '1100',
          'image_path' => 'sweet/products/sample.jpg',
          'category_id' => 1,
          'created_at' => Carbon::now(),
          'updated_at' => Carbon::now(),
        ],
      ]);
    }
}

?>