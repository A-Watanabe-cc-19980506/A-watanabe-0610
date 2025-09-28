<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Notice extends Model
{
  use HasFactory, SoftDeletes;
  protected $fillable = ['title','body','start_at','end_at'];

  protected $casts = [
    'start_at' => 'date',
    'end_at'   => 'date',
];

public function scopePublished($query)
{
    $today = now('Asia/Tokyo')->toDateString();
    return $query
        ->where(fn($q) => $q->whereNull('start_at')->orWhere('start_at', '<=', $today))
        ->where(fn($q) => $q->whereNull('end_at')->orWhere('end_at', '>=', $today));
}
}
