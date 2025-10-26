<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;

class FavoriteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // ユーザーを取得
        $user1 = User::find(1);
        $user2 = User::find(2);
        $user3 = User::find(3);

        // ProductSeederの商品IDを取得
        $productIds1 = [1, 2, 3];
        $productIds2 = [4, 5, 6];
        $productIds3 = [7, 8, 9];

        // ユーザーが存在する場合はお気に入りに登録
        if ($user1) {
            $user1->favorites()->attach($productIds1);
        }

        if ($user2) {
            $user2->favorites()->attach($productIds2);
        }

        if ($user3) {
            $user3->favorites()->attach($productIds3);
        }
    }
}
