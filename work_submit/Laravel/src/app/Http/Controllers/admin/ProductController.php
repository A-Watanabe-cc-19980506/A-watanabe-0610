<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\Category;
use App\Http\Requests\ProductCreateRequest;
use App\Http\Requests\ProductShowRequest;


class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //商品情報
        $id = Product::all()->pluck('id')->toArray();
        $name = Product::all()->pluck('name')->toArray();
        $price = Product::all()->pluck('price')->toArray();

        $category = DB::table('products')->join('categories','categories.id', '=', 'products.category_id')->select('category')->get()->toArray();
        for( $i = 0 ;$i < count($id) ;$i++){
            $category[$i] = (array)$category[$i];
        }

        $product_info = [
        'id' => $id,
        'name' => $name,
        'price' => $price,
        'category' => $category
        ];

        return view('admin.product.list', ['product_info' => $product_info]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.product.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ProductCreateRequest $request)
    {
        //イメージパス
        $dir = 'img/category';
        $request->file('image_path')->store('public/' . $dir);
        $category_id = Category::all()->where('category',$request -> category_id)->first();

        if(isset($category_id)){
        Product::create([
            "name" =>  $request -> get('name'),
            "price" => $request -> get('price'),
            "image_path" => $request->file('image_path') -> hashName(),
            "category_id" => $category_id['id']
        ]);

        //データベースの商品情報をまとめて取得
        $id = Product::all()->pluck('id')->toArray();
        $name = Product::all()->pluck('name')->toArray();
        $price = Product::all()->pluck('price')->toArray();

        $category = DB::table('products')->join('categories','categories.id', '=', 'products.category_id')->select('category')->get()->toArray();
        for( $i = 0 ;$i < count($id) ;$i++){
            $category[$i] = (array)$category[$i];
        }
        $products = Product::select('id', 'name', 'price', 'image_path')->get();

        $product_info = [
        'id' => $id,
        'name' => $name, 
        'price' => $price,
        'image' => $products->pluck('image_path')->toArray()
        ];
        //税金の計算
        for( $i = 0 ;$i < count($product_info['id']) ;$i++){
        $price[$i] = round($price[$i]*1.1);
        }
        $product_info = [
        'id' => $id,
        'name' => $name,
        'price' => $price,
        'category' => $category,
        'error_msg' => []
        ];

        return view('admin.product.list', ['product_info' => $product_info]);
        }else{
        $error_msg = '存在しないカテゴリです。';
        return view('admin.product.create', ['error_msg' => $error_msg]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $request
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request,$product)
    {
       //製品IDからレコードを取得
       $record_info = Product::where('id',$product)->first();
       //カテゴリー情報取得
       $category = Category::where('id',$record_info['category_id'])->first();
       //レコードのカテゴリーを数字から文字列へ変換
       $record_info['category_id'] = $category['category'];

       return view('admin.product.show',['record_info' => $record_info]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(ProductShowRequest $request, $product)
    {
        //リクエストから変更したいレコード取得
        $product = Product::where('id',$product)->first();
        //リクエストの内容をレコードに挿入
        $product->update([  
            "name" => $request->name,  
            "price" => $request->price,  
        ]);

        //連想配列定義
        $id = Product::all()->pluck('id')->toArray();
        $name = Product::all()->pluck('name')->toArray();
        $price = Product::all()->pluck('price')->toArray();
        //カテゴリ情報を取得
        $category = DB::table('products')->join('categories','categories.id', '=', 'products.category_id')->select('category')->get()->toArray();
        for( $i = 0 ;$i < count($id) ;$i++){
        $category[$i] = (array)$category[$i];
        }

        $product_info = [
        'id' => $id,
        'name' => $name,
        'price' => $price,
        'category' => $category
        ];

        return view('admin.product.list',['product_info' => $product_info]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $request
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request,$product)
    {
        //データ削除
        $record_info = Product::where('id',$product)->first();
        $record_info->forceDelete();

        //連想配列定義
        $id = Product::all()->pluck('id')->toArray();
        $name = Product::all()->pluck('name')->toArray();
        $price = Product::all()->pluck('price')->toArray();
        //カテゴリ情報を取得
        $category = DB::table('products')->join('categories','categories.id', '=', 'products.category_id')->select('category')->get()->toArray();
        for( $i = 0 ;$i < count($id) ;$i++){
            $category[$i] = (array)$category[$i];
        }

        $product_info = [
        'id' => $id,
        'name' => $name,
        'price' => $price,
        'category' => $category
        ];

        return view('admin.product.list',['product_info' => $product_info]);
    }
}
