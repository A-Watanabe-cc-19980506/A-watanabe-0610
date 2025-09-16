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

    protected $fillable = [
        'name',
        'price',
        'image_path',
        'category_id',
        'description',
    ];

    protected $appends = [
        'taxed_price'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

// 削除処理
    public function deleteProductById($id)
    {
        return $this->destroy($id);
    }

// 更新処理
public function updateproduct($request, $product)
    {
        $result = $product->fill([
            'name' => $request->name,
            'price' => $request->price
        ])->save();

        return $result;
    }

    public function getTaxedPriceAttribute()
    {
        return $this->price * 1.10;
    }

    //お気に入り登録リレーション
       public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }
}
