<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Favorite;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'price',
        'image_path',
        'category_id',
    ];
    
    public function getPriceWithTaxAttribute()
    {
        return floor($this->price * 1.1);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function favorites()
    {
    return $this->hasMany(Favorite::class);
    }
    
    public function isFavoritedBy($user)
    {
    return $user
        ? $this->favorites()->where('user_id', $user->id)->exists()
        : false;
    }

}
