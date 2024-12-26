<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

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


    public function getTrimStartAtAttribute()
    {
        return Carbon::parse($this->start_at)->format('Y/m/d');
    }


    public function getTrimEndAtAttribute()
    {
        return Carbon::parse($this->end_at)->format('Y/m/d');
    }
}
