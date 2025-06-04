<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Notice;
use Illuminate\Http\Request;

class ProductController extends Controller
{
<<<<<<< Updated upstream
  public function home() {
    return view('product.home');
  }
  public function add() {
    $categories = Category::all();
    return view('admin.product.add', compact('categories'));
  }
  public function list() {
    $products = Product::all();
    return view('admin.product.list', compact('products'));
  }
  public function show($id)
  {
    $product = Product::findOrFail($id);
    return view('product.show', compact('product'));
  }

=======
    // 管理商品一覧
    public function index() {
        $products = Product::with('category')->get();
        return view('admin.product.index', compact('products'));
    }

    // 一般商品一覧
    public function userIndex() {
        $products = Product::where('display_flg', 1)->with('category')->get();
        return view('product.index', compact('products'));
    }

    // 商品登録フォーム
    public function showForm() {
        $categories = Category::all();
        return view('admin.product.showForm', compact('categories'));
    }

    // 商品詳細（管理）
    public function detail($id) {
        $product = Product::findOrFail($id);
        return view('product.detail', compact('product'));
    }

    // 商品登録
    public function store(Request $request) {
        $messages = [
            'name.required'        => '商品名は必ず入力してください。',
            'price.required'       => '価格は必ず入力してください。',
            'price.max'            => '価格は1桁から9桁の間で指定してください。',
            'price.min'            => '価格は1桁から9桁の間で指定してください。',
            'category_id.required' => 'カテゴリは必ず入力してください。',
            'category_id.exists'   => '存在しないカテゴリです。',
            'image_path.image'     => '商品画像は画像ファイルを指定してください。',
        ];
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0|max:999999999',
            'category_id' => 'required|exists:categories,id',
            'image_path' => 'nullable|image|max:2048',
        ], $messages);

        $product = new Product();
        $product->name = $request->name;
        $product->price = $request->price;
        $product->category_id = $request->category_id;
        $product->display_flg = 1;

        if ($request->hasFile('image_path')) {
            $file = $request->file('image_path');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/product_images', $filename);
            $product->image_path = 'storage/product_images/' . $filename;
        }

        $product->save();

        return redirect()->route('admin.product.index');
    }

    // 商品削除
    public function destroy($id) {
        $product = Product::findOrFail($id);
        $product->delete();
        return redirect()->route('admin.product.index');
    }

    // 商品更新
    public function update(Request $request, $id) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
        ]);
        $product = Product::findOrFail($id);
        $product->name = $validated['name'];
        $product->price = $validated['price'];
        $product->category_id = $validated['category_id'];
        $product->save();
        return redirect()->route('admin.product.index');
    }

    // カテゴリ別
    public function category($id) {
        $category = Category::findOrFail($id);
        $products = Product::where('category_id', $id)
            ->where('display_flg', 1)
            ->get();
        return view('product.category', compact('category', 'products'));
    }
}
