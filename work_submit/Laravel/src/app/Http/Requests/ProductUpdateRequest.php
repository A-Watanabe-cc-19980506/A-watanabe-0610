<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\CheckCategoryIdRule;

class ProductUpdateRequest extends FormRequest{
  public function authorize(){
    return true; // 認可チェックが不要な場合は true
  }
  public function rules(){
    return [
        'name' => 'required|max:255',
        'price' => 'required|integer|digits_between:1,9',
    ];
  }
}

?>