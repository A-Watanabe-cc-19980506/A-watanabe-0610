<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class ProductUpdateRequest extends FormRequest
{
  public function authorize(): bool
  {
    return true;
  }
  public function rules(): array
  {
    return [
      'name' => ['required','string','max:255'],
      'price' => ['required','digits_between:1,9'],
      'image' => ['nullable','image','max:2048'],
    ];
  }
  public function attributes(): array
  {
    return [
      'name' => '商品名',
      'price' => '値段',
      'image' => '商品画像',
    ];
  }
}
