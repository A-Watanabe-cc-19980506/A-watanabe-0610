<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Favorite;
use Illuminate\Support\Facades\DB;

class FavoriteController extends Controller {

    public function index()
    {
        return view('favorite.index');
    }

    public function store(Request $request): JsonResponse
    {
        if(Favorite::where('product_id', $request->product_id)->where('user_id', Auth::user()->id)->exists()){
            Favorite::where('product_id', $request->product_id)->where('user_id', Auth::user()->id)->delete();
            $this->sendResponse();
            return response()->json(['result' => 'delete']);
        }else{
            try {
                Favorite::create([
                    'user_id' => Auth::user()->id,
                    'product_id' => $request->product_id,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                $this->sendResponse();
                return response()->json(['result' => 'true']);
            } catch (\Exception $e) {
                $error_message = $e->getMessage();
                $this->sendErrorResponse($error_message);
                return response()->json(['result' => 'false']);
            }
        }
    }

    public function delete(Request $request): JsonResponse
    {
        if(Favorite::where('product_id', $request->product_id)->where('user_id', Auth::user()->id)->exists()){
            Favorite::where('product_id', $request->product_id)->where('user_id', Auth::user()->id)->delete();
            $this->sendResponse();
            return response()->json(['result' => 'delete']);
        }else{
            try {
                Favorite::create([
                    'user_id' => Auth::user()->id,
                    'product_id' => $request->product_id,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                $this->sendResponse();
                return response()->json(['result' => 'true']);
            } catch (\Exception $e) {
                $error_message = $e->getMessage();
                $this->sendErrorResponse($error_message);
                return response()->json(['result' => 'false']);
            }
        }
    }
        

    private function sendResponse()
    {
        return response()->json([
            'success' => true,
            'data' => 'json',
            'message' => 'ok'
        ], 200);
    }

    private function sendErrorResponse($error_message)
    {
        return response()->json([
            'success' => false,
            'message' => $error_message
        ], 400);
    }
}
