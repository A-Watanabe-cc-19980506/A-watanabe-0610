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
        'taxed_price'
    ];

    public function category(){
        return $this->belongsTo(Category::class);
    }

    public function getTaxedPriceAttribute(){
        return $this->price * 1.10;
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function favoredByUsers()
    {
        return $this->belongsToMany(User::class, 'favorites');
    }
}
