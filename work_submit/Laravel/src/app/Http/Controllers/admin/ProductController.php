<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // 商品一覧表示
    public function index()
    {
        // return view('admin.index');
    }

    // 商品新規作成フォーム表示
    public function create()
    {
        //
    }

    // 商品新規作成処理
    public function store(Request $request)
    {
        //
    }

    // 商品詳細表示
    public function show($id)
    {
        //
    }

    // 商品更新処理
    public function update(Request $request, $id)
    {
        //
    }

    // 商品削除処理
    public function destroy($id)
    {
        //
    }
}