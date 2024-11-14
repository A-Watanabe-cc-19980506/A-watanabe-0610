<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function detail($categoryId)
    {
        $category = Category::with('products')->find($categoryId);
        return view('user.category.detail', [
            'category' => $category
        ]);
    }
}
