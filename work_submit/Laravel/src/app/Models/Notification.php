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
        'end_at',
    ];

    protected $casts = [
        'start_at' => 'date',
        'end_at' => 'date',
    ];

    public function getFormattedStartAtAttribute()
    {
        return $this->start_at ? \Carbon\Carbon::parse($this->start_at)->format('Y/m/d') : null;
    }

    public function getFormattedEndAtAttribute()
    {
        return $this->end_at ? \Carbon\Carbon::parse($this->end_at)->format('Y/m/d') : null;
    }
}
