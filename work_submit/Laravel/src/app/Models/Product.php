<?php

namespace App\Models;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Favorite;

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

    public function category(){
        return $this->belongsTo(\App\Models\Category::class);
    }

    public function getCategoryAttribute(){
        return Category::find($this->category_id)->category;
    }

    public function getTaxedPriceAttribute(){
        return $this->price * 1.10;
    }

    public function favorites(){
        return $this->hasMany(Favorite::class);
    }

    public function favorited($user){
        if (!$user) return false;

        return $this->favorites()
                    ->where('user_id', $user->id)
                    ->exists();
    }
    
}
