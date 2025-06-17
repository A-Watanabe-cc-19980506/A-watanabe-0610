<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Http\Controllers\Controller;


class ProductController extends Controller
{
    public function create(){
        // ここに商品登録処理を実装していく

        // $categories = Category::all()->toArray();
        // return view('admin.product.add', compact('categories'));
        return redirect()->route('admin.product.all');
    }
      
    public function index(){
        // 商品一覧を取得
        return view('admin.product.all');
    }
      public function newsAdd(){
        // ニュース登録画面を表示
        return view('admin.product.newsAdd');
    }
      public function newsAll(){
        //ニュース一覧を表示
        return view('admin.product.newsAll');
    }



    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}

