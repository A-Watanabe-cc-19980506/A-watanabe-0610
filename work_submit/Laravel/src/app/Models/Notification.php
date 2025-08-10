<?php

namespace App\Models;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;


class Notification extends Model{
  use HasFactory;
  use SoftDeletes;

  protected $fillable = [
    'title',
    'text',
    'start_at',
    'end_at',
  ];
  protected $casts = [
    'start_at' => 'datetime',
    'end_at' => 'datetime',
  ];

  public function scopeActive($query)
    {
      $today = Carbon::now()->toDateString();

    return $query->where('start_at', '<=', $today)
                 ->where('end_at', '>=', $today);
}
}

?>