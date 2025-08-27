<?php

namespace Database\Seeders;

use App\Models\Notifications;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // UserSeeder を呼び出して実行
        $this->call(UserSeeder::class);

        // CategorySeederを呼び出して実行
        $this->call(CategorySeeder::class);

        // NotificationsSeederを呼び出して実行
        $this->call(NotificationSeeder::class);
    }
}
