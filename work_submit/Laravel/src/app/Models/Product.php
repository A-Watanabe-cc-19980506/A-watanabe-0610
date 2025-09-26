<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
  use HasFactory, SoftDeletes;

  /**
   * 一括代入可能なカラム
   */
  protected $fillable = [
    'category_id',
    'name',
    'price',
    'description',
    'image_path',
  ];

  /**
   * 追加アクセサ（JSON等で自動的に出す属性）
   * ※ 'category' は衝突するため使わない
   */
  protected $appends = [
    'category_name',
    'taxed_price',
  ];

  /**
   * カテゴリとのリレーション
   */
  public function category()
  {
    return $this->belongsTo(Category::class, 'category_id');
  }

  /**
   * カテゴリ名（安全な別名）を取得するアクセサ
   * - リレーションが読み込まれていればそれを優先
   * - 未ロード時は1回だけ遅延ロード
   */
  public function getCategoryNameAttribute()
  {
    if ($this->relationLoaded('category') && $this->category) {
      return $this->category->category;
    }
    return $this->category()->value('category');
  }

  /**
   * 消費税込み価格を取得するアクセサ
   */
  public function getTaxedPriceAttribute()
  {
    return $this->price * 1.10;
  }

  public function favoredBy()
{
    return $this->belongsToMany(\App\Models\User::class, 'favorites')->withTimestamps();
}
}
