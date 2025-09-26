<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
  use HasApiTokens, HasFactory, Notifiable;

  public const ROLE_USER  = 0;
  public const ROLE_ADMIN = 1;

  protected $fillable = [
    'last_name_kana',
    'first_name_kana',
    'last_name_kanji',
    'first_name_kanji',
    'email',
    'password',
    'role',
  ];

  protected $hidden = [
    'password',
    'remember_token',
  ];

  protected $casts = [
    'email_verified_at' => 'datetime',
    'role' => 'integer',
  ];

  public function favorites()
  {
      return $this->belongsToMany(\App\Models\Product::class, 'favorites')->withTimestamps();
  }
  
}