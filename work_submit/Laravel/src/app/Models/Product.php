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
    'category_name',
    'taxed_price'
    ];

    protected $dates = ['deleted_at'];

    public function category()
    {
        return $this->belongsTo(\App\Models\Category::class);
    }

    public function getCategoryNameAttribute()
    {
        return $this->category?->category;
    }

    public function getTaxedPriceAttribute()
    {
        return $this->price * 1.10;
    }

    public function favoritedUsers()
    {
        return $this->belongsToMany(User::class, 'favorites');
    }


}
