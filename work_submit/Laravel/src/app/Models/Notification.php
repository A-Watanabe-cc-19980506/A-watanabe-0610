<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Notification extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'text',
        'start_at',
        'end_at',
        'is_active',
    ];

    protected $dates = [
        'start_at',
        'end_at',
        'deleted_at',
    ];
}