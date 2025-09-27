<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * 認可ルールを定義する。
     *
     * @return void
     */
    public function boot(): void
    {
        //

        // 管理ユーザー
        Gate::define('admin', function (User $user) {
            return ($user->role == User::ROLE_ADMIN);
        });

        // 一般ユーザー
        Gate::define('general', function (User $user) {
            return ($user->role == User::ROLE_USER);
        });
    }
}
