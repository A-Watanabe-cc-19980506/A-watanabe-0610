<?php

namespace App\Models;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory;

    public const FASHION = 1;
    public const HOBBY = 2;
    public const BOOK = 3;

    public const CATEGORY_NAMES = [
        self::FASHION => 'ファッション',
        self::HOBBY => 'ホビー',
        self::BOOK => '書籍',
    ];

    protected $fillable = [
        'category',
        'category_img_path',
    ];


    public function products(){
        return $this->hasMany('App\Models\Product');
    }
}
