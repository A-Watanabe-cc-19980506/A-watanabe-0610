<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'product_name',
        'price',
        'image_path',
        'category_id',
        'description',
    ];

    protected $appends = ['taxed_price'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function getTaxedPriceAttribute()
    {
        return $this->price ? $this->price * 1.10 : 0;
    }

    public function getCategoryNameAttribute()
    {
        return $this->category ? $this->category->name : null;
    }
}
