<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Favorite extends Model
{
    use HasFactory;
    // use SoftDeletes; //論理削除

    protected $fillable = [
        'id',
        'user_id',
        'product_id',
    ];
}
