<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
  use HasFactory, SoftDeletes;

  public const TAX_RATE = 1.10;

  /** 一括代入可能なカラム */
  protected $fillable = [
    'category_id',
    'name',
    'price',
    'description',
    'image_path',
  ];

  /** 追加アクセサ（JSON等で自動的に出す属性） */
  protected $appends = [
    'category_name',
    'taxed_price',
  ];

  /** リレーション：カテゴリ */
  public function category()
  {
    return $this->belongsTo(Category::class, 'category_id');
  }

  /** カテゴリ名（安全な別名）アクセサ */
  public function getCategoryNameAttribute()
  {
    if ($this->relationLoaded('category') && $this->category) {
      return $this->category->category;
    }
    return $this->category()->value('category');
  }

  /** 税込価格アクセサ（四捨五入して整数円） */
  public function getTaxedPriceAttribute(): int
  {
    return (int) round($this->price * self::TAX_RATE, 0);
  }

  /** リレーション：お気に入りしたユーザー */
  public function favoredBy()
  {
    return $this->belongsToMany(\App\Models\User::class, 'favorites')->withTimestamps();
  }
}
