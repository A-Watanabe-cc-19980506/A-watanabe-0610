<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;
    protected $fillable= [
        'title',
        'content',
        'start_date',
        'end_date',
        'deleted_flag',
    ];
}
