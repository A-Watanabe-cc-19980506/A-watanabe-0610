<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * 一括代入を許可するカラム
     */
    protected $fillable = [
        'last_name_kana',
        'first_name_kana',
        'last_name_kanji',
        'first_name_kanji',
        'email',
        'password',
        'role',
    ];

    /**
     * JSONなどで非表示にするカラム
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * キャスト設定
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}
