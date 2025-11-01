<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

// 更新・登録可能なカラムを指定
    protected $fillable = [
        'name',
        'email',
        'message',
    ];
}