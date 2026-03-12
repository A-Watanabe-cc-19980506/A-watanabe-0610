<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sample extends Model
{
    use HasFactory;

    public function input(){
      $samples = Sample::get();
      return $samples;
  }
}

// use App\Models\Sample;

// class SampleController extends Controller
// {
 
// }