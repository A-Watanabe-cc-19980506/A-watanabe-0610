<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Notification extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'title',
        'text',
        'start_at',
        'end_at'
    ];

    protected $casts = [
        'start_at',
        'end_at'
    ];

    //モデル関連付けるテーブル
    protected $table = 'notifications';
    //テーブルに関連付ける主キー
    protected $primaryKey = 'id';
}
