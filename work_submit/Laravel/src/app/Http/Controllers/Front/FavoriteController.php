<?php
namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\QueryException;

class FavoriteController extends Controller
{

    public function store(Product $product)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        try {
            $user->favorites()->syncWithoutDetaching([$product->id]);
        } catch (QueryException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
        }

        return response()->noContent(); // 204
    }

    public function destroy(Product $product)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->favorites()->detach($product->id);
        return response()->noContent(); // 204
    }
}
