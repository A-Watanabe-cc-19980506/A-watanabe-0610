<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function toggle(Request $request, Product $product)
    {
        $user = $request->user();

        if (!$user) {
            \Log::error('★ ユーザー未認証');
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $action = $request->input('action');

        if ($action === 'add') {
            $user->favorites()->syncWithoutDetaching([$product->id]);
            $status = 'added';
        } elseif ($action === 'remove') {
            $user->favorites()->detach($product->id);
            $status = 'removed';
        } else {
            \Log::warning('★ 無効なアクション: ' . $action);
            return response()->json(['error' => 'Invalid action'], 400);
        }

        \Log::info("★ お気に入り {$status}：Product ID {$product->id}");

        return response()->json([
            'status' => $status,
            'product_id' => $product->id
        ]);
    }
}
