<?php

namespace App\Models;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory;
    use SoftDeletes;

    // 保存可能なカラム
    protected $fillable = [
        'name',
        'price',
        'image_path',
        'category_id',
        'description',
    ];

    // 自動追加される属性
    protected $appends = [
        'category',
        'taxed_price'
    ];

    /**
     * カテゴリとのリレーション
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * カテゴリ名取得
     */
    public function getCategoryAttribute()
    {
        return $this->category ? $this->category->name : null;
    }

    /**
     * 税込価格取得
     */
    public function getTaxedPriceAttribute()
    {
        return $this->price * 1.10;
    }
}
