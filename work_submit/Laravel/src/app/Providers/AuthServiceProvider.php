<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    public function boot()
    {
        $this->registerPolicies();

        // ★ 管理者権限チェックを追加 ★
        Gate::define('isAdmin', function ($user) {
            return $user->isAdmin();  // ← Userモデルのメソッドを使う
        });
    }
}

