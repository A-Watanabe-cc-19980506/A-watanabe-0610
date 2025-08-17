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
    private function getProducts()
    {
        //商品情報
        $id = Product::select('id')->get()->flatten()->toArray();
        $name = Product::select('name')->get()->flatten()->toArray();
        $price = Product::select('price')->get()->flatten()->toArray();
        $image_path = Product::select('image_path')->get()->flatten()->toArray();
        $categoryId = Product::with('category:id,category')->get();
        $category = $categoryId->pluck('category')->flatten()->toArray();

        $productInfo = [
            'id' => $id,
            'name' => $name,
            'price' => $price,
            'category' => $category,
            'image_path' => $image_path
        ];

        return $productInfo;
    }
    public function index()
    {
        $productInfo = $this->getProducts();

        return view('admin.product.list', ['productInfo' => $productInfo]);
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
                "name" =>  $request->get('name'),
                "price" => $request->get('price'),
                "image_path" => $request->file('image_path') -> hashName(),
                "category_id" => $category_id['id']
            ]);

            //データベースの商品情報をまとめて取得
            $productInfo = $this->getProducts();
            $productInfo = [
                'image' => $productInfo->input('image_path'),
                'error_msg' => []
            ];

            return view('admin.product.list', ['productInfo' => $productInfo]);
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
       $recordInfo = Product::where('id',$product)->first();
       //カテゴリー情報取得
       $category = Category::where('id',$recordInfo['category_id'])->first();
       //レコードのカテゴリーを数字から文字列へ変換
       $recordInfo['category_id'] = $category['category'];

       return view('admin.product.show',['recordInfo' => $recordInfo]);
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

        $productInfo = $this->getProducts();

        return view('admin.product.list', ['productInfo' => $productInfo]);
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

        $productInfo = $this->getProducts();

        return view('admin.product.list', ['productInfo' => $productInfo]);
    }
}
