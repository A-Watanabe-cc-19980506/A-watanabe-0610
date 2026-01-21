<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;
    // use SoftDeletes;

    protected $fillable = [
        'title',
        'text',
        'start_at',
        'end_at',
        // 'deleted_at',
    ];
}
