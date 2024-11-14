<?php
namespace App\Http\Controllers\User;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Favorite;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function top()
    {
        $products = Product::all();
        $favorites = [];
        if (Auth::check()) {
            $favorites = Favorite::where('user_id', Auth::id())
                                        ->with('product')
                                        ->orderBy('product_id', 'asc')
                                        ->get();
        }
        $categories = Category::all();
        return view('user.top', [
            'product_list' => $products, 
            'favorite_list' => $favorites, 
            'category_list' => $categories
        ]);
    }
}
