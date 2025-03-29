<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Notification extends Model
{
    use HasFactory;
    use SoftDeletes; //論理削除

    protected $fillable = [
        'id',
        'title',
        'text',
        'start_at',
        'end_at',
    ];

    //以下2つはDateとして扱うことを再定義
    protected $dates = ['start_at', 'end_at'];

}
