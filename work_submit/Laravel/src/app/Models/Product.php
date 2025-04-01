<?php

namespace App\Models;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User;
use Illuminate\Support\Facades\Auth;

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
        return $this->belongsTo('App\Models\Category');
    }

    public function favorite(){
        return $this->hasMany(Favorite::class);
    }

    public function isLikedByAuthUser() :bool{
        $authUserId = Auth::id();
        $likesArr = array();

        foreach($this->likes as $favorite){
            array_push($likesArr, $favorite->user_id);
        }

        if (in_array($authUserId, $likesArr)){
            return true;
        }else{
            return false;
        }
    }

    public function getCategoryAttribute(){
        return Category::find($this->category_id)->category;
    }

    public function getTaxedPriceAttribute(){
        return $this->price * 1.10;
    }
    
}
