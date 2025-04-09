<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Notice extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'notice';
    protected $fillable = [
        'title',
        'content',
        'start',
        'end',
    ];
    protected $casts = [
        'start' => 'date',
        'end' => 'date',
    ];
}
