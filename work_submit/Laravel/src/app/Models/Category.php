<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Product;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'category',
    ];

    protected $table = 'categories';

    public function products(){
        return $this->hasMany(Product::class, 'category_id');
    }
}
