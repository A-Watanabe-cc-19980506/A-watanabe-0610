<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Favorite;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'price',
        'image_path',
        'category_id',
        'category_img_path', 
        'description',
    ];

    protected $appends = [
        'category_name',
        'price_incl_tax',
    ];

    public function category(){
        return $this->belongsTo(Category::class);
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function getCategoryNameAttribute(){
        return $this->category ? $this->category->category : null;
    }

    public function getPriceInclTaxAttribute(){
      return floor($this->price * 1.1);
    }

    public function isFavoritedBy($user)
    {
        if (!$user) return false;
        return $this->favorites()->where('user_id', $user->id)->exists();
    }
}