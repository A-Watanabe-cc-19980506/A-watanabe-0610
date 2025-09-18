<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Http\Requests\ProductUpdateRequest;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;
class ProductController extends Controller
{
  /** 商品一覧表示 */
  public function index()
  {
    $products = Product::with('category')->orderBy('created_at', 'desc')->get();
    return view('admin.product.indexlist', compact('products'));
  }
  /** 商品登録フォーム表示（独自） */
  public function add()
  {
    $categories = Category::orderBy('id')->get();
    return view('admin.product.add', compact('categories'));
  }
  /** 商品登録フォーム表示（/admin/products/create 用） */
  public function create()
  {
    return $this->add();
  }
  /** 商品登録処理 */
  public function store(ProductRequest $request)
  {
    $validated = $request->validated();
    $path = null;
    if ($request->hasFile('image')) {
      $path = $request->file('image')->store('products', 'public');
    }
    Product::create([
      'category_id' => $validated['category_id'],
      'name' => $validated['name'],
      'price' => $validated['price'],
      'description' => $validated['description'] ?? null,
      'image_path' => $path,
    ]);
    return redirect()->route('admin.products.index')->with('success', '商品を登録しました。');
  }
  /** 商品編集フォーム表示（見本の「商品詳細」） */
  public function edit(Product $product)
  {
    return view('admin.product.edit', compact('product'));
  }
  /** 商品更新処理 */
  public function update(ProductUpdateRequest $request, Product $product)
  {
    $data = $request->validated();
    if ($request->hasFile('image')) {
      if ($product->image_path && Storage::disk('public')->exists($product->image_path)) {
        Storage::disk('public')->delete($product->image_path);
      }
      $data['image_path'] = $request->file('image')->store('products', 'public');
    } else {
      unset($data['image']);
    }
    $product->update([
      'name' => $data['name'],
      'price' => $data['price'],
      'image_path' => $data['image_path'] ?? $product->image_path,
    ]);
    return redirect()->route('admin.products.index')->with('success', '商品を更新しました。');
  }
  /** 商品削除（論理削除） */
  public function destroy(Product $product)
  {
    $product->delete();
    return redirect()->route('admin.products.index')->with('success', '商品を削除しました。');
  }
}
