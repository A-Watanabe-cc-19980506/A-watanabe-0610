<?php
namespace App\Http\Controllers\User;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Favorite;
use App\Models\Product;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TopController extends Controller
{
    public function top()
    {
        $product_list = Product::all();
        $favorite_list = [];
        if (Auth::check()) {
            $favorite_list = Favorite::where('user_id', Auth::id())
                                        ->with('product')
                                        ->orderBy('product_id', 'asc')
                                        ->get();
        }
        $category_list = Category::all();
        return view('user.top', [
            'product_list' => $product_list, 
            'favorite_list' => $favorite_list, 
            'category_list' => $category_list
        ]);
    }
    
    public function productDetail($id)
    {
        $product = Product::find($id);
        $isFavorite = false;
        if (Auth::check()) {
            $isFavorite = Favorite::where('user_id', Auth::id())
                                    ->where('product_id', $product->id)
                                    ->exists();
        }
        return view('user.product.detail', [
            'product' => $product, 
            'isFavorite' => $isFavorite
        ]);
    }

    public function notificationList()
    {
        $notification_list = Notification::where('start_at', '<=', Carbon::today())
                                            ->where('end_at', '>=', Carbon::today())
                                            ->get();
        return view('user.notification.list', [
            'notification_list' => $notification_list
        ]);
    }

    public function notificationDetail($id)
    {
        $notification = Notification::find($id);
        
        return view('user.notification.detail', [
            'notification' => $notification
        ]);
    }

    public function categoryDetail($id)
    {
        $category = Category::with('products')->find($id);

        return view('user.category.detail', [
            'category' => $category
        ]);
    }
}
