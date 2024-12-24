<?php

namespace App\Models;

use App\Models\Category;
use App\Models\Favorite;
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


    public function user()
    {
        return $this->belongsTo('App\Models\User');
    }


    public function favorite()
    {
        return $this->hasMany('App\Models\Favorite');
    }


    public function getCategoryAttribute()
    {
        return Category::find($this->category_id)->category;
    }


    public function getTaxedPriceAttribute()
    {
        return $this->price * 1.10;
    }

    
    public function isFavoriteBy($user): bool
    {
        return Favorite::where('user_id', $user->id)->where('product_id', $this->id)->first() !== null;
    }
}
