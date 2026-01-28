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
        'id',
        'name',
        'price',
        'image_path',
        'category_id',
    ];

    protected $appends = [
        'category',
        'catagory_img_path',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function show()
    {
        $products = Product::with('category')->get(); // 一覧取得
        return view('admin.product.table', compact('products'));
    }

    public function getCategoryAttribute()
    {
        return Category::find($this->category_id)->category;
    }

}
