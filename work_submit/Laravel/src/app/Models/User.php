<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Product;

class User extends Authenticatable {
  use HasApiTokens, HasFactory, Notifiable;

  /**
    * The attributes that are mass assignable.
    *
    * @var array<int, string>
  */

  public const ROLE_USER = 0;  
  public const ROLE_ADMIN = 1;

  protected $fillable = [
    'name',
    'email',
    'password',
    'last_name_kana',
    'first_name_kana',
    'last_name_kanji',
    'first_name_kanji',
    'role',
  ];

  /**
    * The attributes that should be hidden for serialization.
    *
    * @var array<int, string>
  */

  protected $hidden = [
    'password',
    'remember_token',
  ];

  /**
    * The attributes that should be cast.
    *
    * @var array<string, string>
  */

  protected $casts = [
    'email_verified_at' => 'datetime',
  ];

  public function favorites() {
    return $this->belongsToMany(Product::class, 'favorites');
  }

  public function isAdmin(): bool {
    return $this->role === self::ROLE_ADMIN;
  }
}
