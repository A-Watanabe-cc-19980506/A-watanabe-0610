<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Category;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    // 商品詳細画面
    public function detail(Product $product)
    {
        //対象IDのクラスを引き渡し
        return view('product.detail', ['product' => $product]);
    }

    // お気に入り機能
    public function favorite(Request $request)
    {
        $user = Auth::user(); //認証ユーザー情報
        $favorite = new Favorite(); //favoriteインスタンス取得

        if ($request->favorite_status == 1) { //お気に入り登録していた場合
            //認証ユーザーのIDかつ、商品IDと一致するレコードを取得
            $favorite = Favorite::where('user_id', $user->id)->where('product_id', $request->product_id)->first();
            //対象のレコードを削除
            $favorite->delete();
        } elseif ($request->favorite_status == 0) { //お気に入り登録していない場合
            //お気に入り情報をテーブルに登録（1つのお気に入りにつき、1つのレコードを作成）
            if ($this->preventDoubleRequest($request)) {
                $favorite = new Favorite();
                $favorite->user_id = $user->id;
                $favorite->product_id = $request->product_id;
                $favorite->save();
            }
        }
        return;
    }

    public function preventDoubleRequest(Request $request)
    {
        $user = Auth::user(); //認証ユーザー取得
        $favorite = Favorite::where('user_id', $user->id)->where('product_id', $request->product_id)->first();
        if ($favorite == null) { //データベースにお気に入り登録したレコードがない場合
            return true;
        } else {    //データベースにお気に入り登録したレコードがある場合
            return false;
        }
    }

    //カテゴリ商品一覧
    public function categoryIndex(Category $category)
    {
        //対象IDのクラスを引き渡しする
        return view('product.category_product_index', ['category' => $category]);
    }
}
