<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail; /*使ってない*/ 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    public const ROLE_USER  = 0; // 一般ユーザー
    public const ROLE_ADMIN = 1; // 管理者

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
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
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * ユーザーのお気に入り商品リレーション
     */
    public function favorites()
    {
        // favoritesテーブルとProductモデルを紐付け
        return $this->belongsToMany(Product::class, 'favorites');
    }
    /**
     * ユーザーがお気に入りにした商品
     */
    public function favoriteProducts()
    {
        return $this->belongsToMany(Product::class, 'favorites');
    }

}