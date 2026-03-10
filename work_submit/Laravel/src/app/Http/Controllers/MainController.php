<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Notification;
use App\Models\User;
use App\Models\Category;

class MainController extends Controller
{
    public function main()
    {
        return view('main');
    }
}
