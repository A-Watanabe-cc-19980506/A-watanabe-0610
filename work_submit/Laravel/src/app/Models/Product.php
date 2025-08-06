<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Category;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'price',
        'image_path',
        'category_id',
        'description',
    ];

    protected $appends = [
        'taxed_price'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function getTaxedPriceAttribute()
    {
        return round($this->price * 1.10);
    }
}
