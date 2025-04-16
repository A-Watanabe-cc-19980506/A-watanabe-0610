<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notice;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class TopController extends Controller
{
    //
    public function top()
    {
        $product = Product::all();
        $category = Category::all();
        $user = Auth::id();
        
        $favoriteList = collect(); 

        if (Auth::check()) {
            $favoriteList = Auth::user()->favorite; 
        }
        return view('top',compact('product','category','user','favoriteList'));
    }
    public function toppost()
    {
        return view('top');
    }
    //お知らせ
    public function notice()
    {
        $today = Carbon::today();
        $today->toDateString(); 

        $notice = Notice::whereDate('start', '<=', $today)
                        ->whereDate('end', '>=', $today)
                        ->get();

        return view('notice',compact('notice'));
    }
    public function detail($id)
    {
        $notice = Notice::find($id);
        return view('notice-detail',compact('notice'));   
    }
    //商品一覧
    public function list($id)
    {
        $product = Product::find($id);
        $isFavorite =false;
        if(Auth::check()){
            $isFavorite = Auth::user()->favorite->contains($id);
        }
        return view('product-detail',compact('product','isFavorite'));   
    }

    
    //カテゴリ別
    public function category($id)
    {
        $category = Category::find($id);
        $product = Product::where('category_id',$id)->get();
        return view('category-list',compact('category','product'));   
    }

}
