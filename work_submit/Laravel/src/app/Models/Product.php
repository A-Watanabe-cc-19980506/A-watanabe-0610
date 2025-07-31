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
        'category',
        'taxed_price'
    ];

    public function category()
    {
        return $this->belongsTo('App\Models\Category');
    }

    public function getCategoryAttribute()
    {
        if ($this->category_id) {
            return Category::find($this->category_id)?->category ?? '不明';
        }

        return match ($this->attributes['category']) {
            '1' => 'ファッション',
            '2' => 'ホビー',
            '3' => '書籍',
            default => 'その他',
        };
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

}
