<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    use HasFactory;

    // Userモデルとリレーション
    public function User()
    {
        return $this->belongsTo('App\Models\User');
    }

    // Productモデルとリレーション
    public function Product()
    {
        return $this->belongsTo('App\Models\Product');
    }
}
