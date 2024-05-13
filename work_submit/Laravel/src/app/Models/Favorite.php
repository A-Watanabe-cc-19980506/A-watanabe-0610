<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    public function user()
    {   //usersテーブルとのリレーションを定義するuserメソッド
        return $this->belongsTo(User::class);
    }

    public function product()
    {   //reviewsテーブルとのリレーションを定義するreviewメソッド
        return $this->belongsTo(Product::class);
    }
}
