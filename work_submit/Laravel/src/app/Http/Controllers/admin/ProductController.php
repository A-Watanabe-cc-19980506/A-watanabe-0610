<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Http\Requests\RegistProductRequest;
use App\Http\Requests\RegistEditProductRequest;

class ProductController extends Controller
{

      /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(){
      $categories = Category::all()->toArray();
      $products = Product::get();
      return view('admin.product.products', compact('categories','products'));
    }

    /**
     * Show the form for creating a new resource.
     *
     *
     *  @return \Illuminate\Http\Response
     */
    public function create()
    {
      // $categories = Category::all()->toArray();
      $categories = Category::get();
      // dd($categories);
      return view('admin.product.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(RegistProductRequest $request)
    {
      $create = new Product;
      $create -> name = $request -> name;
      $create -> price = $request -> price;
      $create -> category_id = $request -> category_id;

      // fileに画像を格納する
      $file = $request -> image_path;
      // getClientOrientalExtension()でファイルの拡張子を取得する
      $extension = $file->getClientOriginalExtension();
      //ランダムな文字列を作成する
      $file_token = Str::random(32);
      //取得した拡張子をファイル名に付与
      $filename = $file_token . '.' . $extension;
      // move(フォルダ名,ファイル名)で、フォルダに保存する
      $file->move('img/product', $filename);
      // 表示用のファイルパスとしてをDBに保存
      $create -> image_path = '/img/product/' . $filename;
      // image_path
      $create -> save();
      return redirect()->route('admin.products.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return redirect()->route('admin.products.index');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $categories = Category::get();
        $product = Product::get()->where('id',$id)->first();
        //一致するカテゴリid発見し、カテゴリ名を取得する
        foreach($categories as $category){
          if($category->id == $product->category_id){
            $product->category_id = $category->category;
            break;
          }
        }
        return view('admin.product.edit', compact('product','categories'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(RegistEditProductRequest $request, $id)
    {

      // return redirect()->route('admin.products.index');
        $product = Product::get()->where('id',$id)->first();
        $product->name = $request->name;
        $product->price = $request->price;
        $product->update();
        return redirect()->route('admin.products.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $db_data = new Product;
        $db_data->destroy($id);
        return redirect()->route('admin.products.index');
    }
}
