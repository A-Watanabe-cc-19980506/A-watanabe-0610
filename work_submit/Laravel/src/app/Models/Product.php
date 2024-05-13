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
    ];

    protected $appends = [
        'category',
        'taxed_price'
    ];

    public function category(){
        return $this->belongsTo('App\Models\Category');
    }

    public function getCategoryAttribute(){
        return Category::find($this->category_id)->category;
    }

    public function getTaxedPriceAttribute(){
        return $this->price * 1.10;
    }


    // お気に入り
    public function favorites()
    {
        return $this->hasMany('App\Models\Favorite');
    }
    //後でViewで使う、いいねされているかを判定する
    public function isPreferredBy($user): bool {
        return Favorite::where('user_id', $user->id)->where('product_id', $this->id)->first() !==null;
    }
}
