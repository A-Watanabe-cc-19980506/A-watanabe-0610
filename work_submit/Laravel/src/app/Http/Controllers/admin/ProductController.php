<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // 商品名の省略文字数
    const NAME_LIMIT = 38;

    // 商品一覧画面表示
    public function index()
    {
        $products = Product::with('category')->get();
        return view('admin.product.index', [
            'products' => $products,
            'nameLimit' => self::NAME_LIMIT,
        ]);
    }

    // 商品登録画面表示
    public function create()
    {
        $categories = Category::All();
        return view('admin.product.create', compact('categories'));
    }

    // 登録処理
    public function store(Request $request)
    {
        // バリデーション
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
            'price'       => 'required|digits_between:1,9',
            'image_path'  => 'required|image',
        ], [
            'category_id.required'  => 'カテゴリIDは必ず入力してください。',
            'category_id.exists'  => '存在しないカテゴリです。',

            'name.required'  => '商品名は必ず入力してください。',
            'name.max'       => '商品名は255文字以内で入力してください。',

            'price.required' => '価格は必ず入力してください。',
            'price.digits_between' => '価格は1桁から9桁の間で指定してください。',

            'image_path.required' => '商品画像は必ず入力してください。',
            'image_path.image'    => '商品画像は画像ファイルを選択してください。',
        ]);

        // ファイル保存
        $path = $request->file('image_path')->store('public/products');
        $validated['image_path'] = $path;

        // 登録
        Product::create($validated);

        return redirect()->route('admin.products.index');
    }

    // 商品詳細画面表示
    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('admin.product.show', compact('product'));
    }

    // 更新処理
    public function update(Request $request, Product $product)
    {
        // バリデーション
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'price' => 'required|digits_between:1,9',
        ], [
            'name.required'  => '商品名は必ず入力してください。',
            'name.max'       => '商品名は255文字以内で入力してください。',

            'price.required' => '値段は必ず入力してください。',
            'price.digits_between' => '値段は1桁から9桁の間で指定してください。',
        ]);

        // 更新処理
        $product->update($validated);

        // リダイレクト
        return redirect()->route('admin.products.index');
    }

    // 削除処理
    public function destroy(Product $product)
    {
        // 論理削除
        $product->delete();

        return redirect()->route('admin.products.index');
    }
}
