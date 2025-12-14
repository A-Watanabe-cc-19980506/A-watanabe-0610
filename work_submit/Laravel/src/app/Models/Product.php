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
        'category_id',
        'image_path',
        'description',
    ];

    protected $appends = [
        'category',
        'taxed_price'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function getCategoryAttribute()
    {
        return $this->category()->first()?->category ?? '';
    }

    public function getTaxedPriceAttribute(){
        return $this->price * 1.10;
    }
    
    public function getCategoryNameAttribute()
    {
        return Category::find($this->category_id)?->category ?? '不明';
    }
    
    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }
}
