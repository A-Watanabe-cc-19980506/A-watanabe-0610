<?php

namespace App\Http\Controllers\admin\product;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegistProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use Exception;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    // 商品登録画面遷移処理
    public function add()
    {
        $categories = Category::all();
        return view('admin.product.add', compact('categories'));
    }

    // 商品登録
    public function register(RegistProductRequest $registProductRequest)
    {
        $validated = $registProductRequest->validated();
        try {
            $validated['image_path'] = $registProductRequest->file('image_path')->store('products', 'public');
            Product::create([
                'name' => $validated['name'],
                'price' => $validated['price'],
                'image_path' => $validated['image_path'],
                'category_id' => $validated['category_id']
            ]);
            return redirect()->route('admin.product.list');
        } catch (Exception $e) {
            // catchに入ったらログにエラー内容出力
            Log::error('An error occurred: ' . $e->getMessage());
        }
    }

    // 商品一覧
    public function list()
    {
        $products = Product::all();
        return view('admin.product.list', compact('products'));
    }

    // 商品内容の詳細
    public function detail($id)
    {
        $product = Product::find($id);
        return view('admin.product.detail', compact('product'));
    }

    // 商品の削除
    public function destroy($id)
    {
        $product = Product::find($id);
        $product->delete();
        return redirect()->route('admin.product.list');
    }

    // 商品内容の更新
    public function update(UpdateProductRequest $request, $id)
    {
        $validated = $request->validated();
        try {
            $product = Product::find($id);
            $product->update($validated);
            return redirect()->route('admin.product.list');
        } catch (Exception $e) {
            // catchに入ったらログにエラー内容出力
            Log::error('An error occurred: ' . $e->getMessage());
        }
    }
}
