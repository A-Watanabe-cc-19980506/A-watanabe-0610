<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // 商品追加画面
    public function add()
    {
        $categories = Category::all();
        return view('admin.product.add', compact('categories'));
    }

    // 商品登録処理
    public function store(Request $request)
    {
        $request->validate(
            $this->rules(),
            $this->messages(),
            $this->attributes()
        );

        // 画像アップロード
        if ($request->hasFile('image_path')) {
            $imagePath = $request->file('image_path')->store('public/images');
            $imagePath = str_replace('public/', 'storage/', $imagePath);
        }

        // データ保存
        Product::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'price' => $request->price,
            'image_path' => $imagePath ?? null,
        ]);

        return redirect()->route('admin.product.list')->with('success', '商品を登録しました。');
    }

    // 商品一覧画面
    public function list()
    {
        $products = Product::with('category')->get();
        return view('admin.product.list', compact('products'));
    }

    // 商品詳細
    public function detail($id)
    {
        $product = Product::with('category')->findOrFail($id);
        return view('admin.product_detail', compact('product'));
    }

    // 商品削除
    public function delete($id)
    {
        $product = Product::findOrFail($id);

        if ($product->image_path && Storage::exists(str_replace('storage/', 'public/', $product->image_path))) {
            Storage::delete(str_replace('storage/', 'public/', $product->image_path));
        }

        $product->delete();

        return redirect()->route('admin.product.list')->with('success', '商品を削除しました。');
    }

    // 商品更新処理
    public function update(Request $request, $id)
    {
        $request->validate(
            $this->rules(true),
            $this->messages(),
            $this->attributes()
        );

        $product = Product::findOrFail($id);
        $product->name = $request->name;
        $product->price = $request->price;
        $product->save();

        return redirect()->route('admin.product.list')->with('success', '商品情報を更新しました。');
    }

    // 共通のバリデーションルール
    protected function rules($isUpdate = false)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'price' => 'required|integer|digits_between:1,9',
        ];

        if (!$isUpdate) {
            $rules['category_id'] = 'required|exists:categories,id';
            $rules['image_path'] = 'required|image|mimes:jpeg,png,jpg|max:2048';
        }

        return $rules;
    }

    // エラーメッセージ
    protected function messages()
    {
        return [
            'category_id.required' => 'カテゴリを選択してください。',
            'category_id.exists' => '存在しないカテゴリです。',
            'name.required' => '商品名は必ず入力してください。',
            'name.max' => '商品名は255文字以内で入力してください。',
            'price.required' => '価格は必ず入力してください。',
            'price.integer' => '価格は整数で入力してください。',
            'price.digits_between' => '価格は1桁から9桁の間で設定してください。',
            'image_path.required' => '商品画像は必ず入力してください。',
            'image_path.image' => '画像ファイルを選択してください。',
            'image_path.mimes' => 'JPEGまたはPNG画像を選択してください。',
            'image_path.max' => '画像サイズは2MB以内にしてください。',
        ];
    }

    // 属性名
    protected function attributes()
    {
        return [
            'category_id' => 'カテゴリ',
            'name' => '商品名',
            'price' => '商品価格',
            'image_path' => '商品画像',
        ];
    }
}