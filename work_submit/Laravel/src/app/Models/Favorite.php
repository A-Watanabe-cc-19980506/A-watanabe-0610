<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    use HasFactory;

    public function isLikedByAuthUser() :bool
    {
        $authUserId = \Auth::id();
        $likersArr = array();

        foreach($this->likes as $productLike){
            array_push($likersArr,$productLike->user_id);
        }
        if(in_array($authUserId,$likersArr)){
            return true;
        }else{
            return false;
        }
    }
}
