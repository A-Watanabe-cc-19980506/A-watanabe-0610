<?php
namespace App\Http\Controllers;
use App\Http\Requests\RegistProductRequest;
use App\Models\Notice;
use App\Models\Product;
use App\Models\Category;
use App\Models\Favorite;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
class TopController extends Controller
{
    public function showTopForm()
    {
        $products = Product::all();
        $favorites = [];

        if (Auth::check()) {
            $user = Auth::user();
            $favorites = Product::whereIn('id', Favorite
                ::where('user_id', $user->id)
                ->pluck('product_id'))->get();
        }
        return view("top", compact('products', 'favorites'));
    }
    public function noticeIndex()
    {
        $today = Carbon::today();
        $notices = Notice::whereDate('end_at', '>=', $today)->get();
        $notifications = Notice::all();
        return view("top_notice", compact('notices'));
    }
    public function noticeShow($id)
    {
        $notifications = Notice::find($id);
        return view('top_notice_detail', compact('notifications'));
    }
    public function productShow($id)
    {
        $products = Product::find($id);

        $user = Auth::user();
        $isFavorited = false;

        if ($user) {
            $isFavorited = Favorite::where('user_id', $user->id)
                ->where('product_id', $products->id)
                ->exists();
        }

        return view("top_product_detail", compact('products', 'isFavorited'));
    }
    public function categoryShow($id)
    {
        $categorys = Category::find($id);
        $products = Product::where('category_id',$id)->get();

        return view("category", compact('categorys', 'products'));
    }
    public function favorite(RegistProductRequest $request, Product $product)
    {
        // 認証済みユーザーを取得
        $user = Auth::user();

        if ($user) {
            // Userのid取得
            $user_id = Auth::id();
            $existingFavorite = Favorite::where('product_id', $product->id)
                ->where('user_id', $user_id)
                ->first();

            if (!$existingFavorite) {
                $favorite = new Favorite();
                $favorite->product_id = $product->id;
                $favorite->user_id = $user_id;
                $favorite->save();
            }
            // 記事の状態を返す
            return response()->json(['favorited' => true]);
        } else {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
    }
    public function unfavorite(Product $product)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        } else {
            $favorite = Favorite::where('user_id', $user->id)
                ->where('product_id', $product->id)
                ->first();

            if ($favorite) {
                $favorite->delete();
            }

            return response()->json(['favorited' => false]);
        }
    }
}