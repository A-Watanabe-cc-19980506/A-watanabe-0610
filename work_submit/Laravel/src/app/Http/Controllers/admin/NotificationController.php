<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegistProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!auth()->check()) {
                return redirect()->route('login.form');
            }

            /** @var User $user */
            $user = auth()->user();

            if (!$user->isAdmin()) {
                return redirect()->route('top');
            }

            return $next($request);
        });
    }

    /**
     * 商品一覧を表示
     */
    public function index()
    {
        $products = Product::with('category')->get();
        return view('admin.products.index', compact('products'));
    }

    /**
     * 商品登録画面を表示
     */
    public function create()
    {
        if (Category::count() === 0) {
            Category::insert([
                ['name' => 'ファッション', 'created_at' => now(), 'updated_at' => now()],
                ['name' => 'ホビー', 'created_at' => now(), 'updated_at' => now()],
                ['name' => '書籍', 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    /**
     * 商品を保存
     */
    public function store(RegistProductRequest $request)
    {
        $imagePath = null;

        if ($request->hasFile('image_path')) {
            $imagePath = $request->file('image_path')->store('products', 'public');
        }

        Product::create([
            'category_id'  => $request->category_id,
            'product_name' => $request->product_name,
            'price'        => $request->price,
            'image_path'   => $imagePath,
        ]);

        return redirect()->route('admin.products.index')->with('success', '商品を登録しました');
    }

    /**
     * 商品詳細兼編集画面を表示
     */
    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);
        return view('admin.products.show', compact('product'));
    }

    /**
     * 商品を更新
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'category_id'  => 'required|exists:categories,id',
            'product_name' => 'required|max:255',
            'price'        => 'required|digits_between:1,9',
            'image'        => 'nullable|image',
        ]);

        $imagePath = $product->image_path;

        if ($request->hasFile('image')) {
            if ($product->image_path && Storage::disk('public')->exists($product->image_path)) {
                Storage::disk('public')->delete($product->image_path);
            }

            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product->update([
            'category_id'  => $request->category_id,
            'product_name' => $request->product_name,
            'price'        => $request->price,
            'image_path'   => $imagePath,
        ]);

        return redirect()->route('admin.products.index')->with('success', '商品を更新しました');
    }

    /**
     * 商品を削除
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->image_path && Storage::disk('public')->exists($product->image_path)) {
            Storage::disk('public')->delete($product->image_path);
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', '商品を削除しました');
    }
}