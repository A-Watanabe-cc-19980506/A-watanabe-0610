<?php

namespace App\Models;

use App\Models\Category;
use App\Models\Favorite;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'name',
        'price',
        'image_path',
        'category_id',
    ];

    protected $appends = [
        'category',
        'taxed_price'
    ];

    public function getTaxedPriceAttribute(){
        return $this->price * 1.10;
        
    }
    public function category()
    {
        return $this->belongsTo('App\Models\Category', 'category_id', 'id');
    }

    public function getCategoryAttribute()
    {
        $category = Category::find($this->category_id);
        return $category ? $category->category : '不明';
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }
    
}
