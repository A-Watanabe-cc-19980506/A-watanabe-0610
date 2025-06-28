<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use App\Models\Product;
use App\Models\user;
use Illuminate\Auth\Access\AuthorizationException;


class StoreProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return Auth::check() && Auth::user()->role == '1';
    }
    protected function failedAuthorization()
    {
        $response = redirect()->route('shop')
            ->withErrors(['authorization' => 'この操作を実行する権限がありません。']);
        throw new HttpResponseException($response);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules() 
    {
        return [
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
            'price'       => 'required|integer|digits_between:1,9',
            'image_path'      => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'category_id.required' => 'カテゴリは必ず選択してください。',
            'category_id.exists' => '選択されたカテゴリは存在しません。',
            'name.required' => '商品名は必ず入力してください。',
            'name.string' => '商品名は文字列で入力してください。',
            'name.max' => '商品名は255文字以内で入力してください。',
            'price.required' => '価格は必ず入力してください。',
            'price.integer' => '価格は整数で入力してください。',
            'price.digits_between' => '価格は1から9桁の整数で入力してください。',
            'image_path.required' => '商品画像は必ず選択してください。',
            'image_path.image' => '商品画像は画像ファイルでなければなりません。',
            'image_path.mimes' => '商品画像はjpeg, png, jpg, gif, svgのいずれかの形式を使用してください。',
            'image_path.max' => '商品画像のサイズは2048KB以下で選択してください。',
        ];
    }
}
