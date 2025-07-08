@extends('layouts.app')
@section('title' , 'No Name')
@section('css')
    <link rel="stylesheet" href="{{ asset('/css/top.css') }}">
@endsection

@section('content')
<header class="top_area_index">
        <div class="header_list">
            <div class="header_logo">
                <a href="{{ route('home') }}">
                    <img src="{{ asset('img/logo.png') }}" alt="トップロゴ" class="logo">
                </a>
            </div>
            <div class="center_space"></div>
            <div class="header_menu">
                <ul class="menu_ul">
                    @auth
                        @if(Auth::user()->role === \App\Models\User::ROLE_ADMIN)
                            <li class="menu_li">
                                <a class="li_a" href="{{ route('user.notification.list') }}">お知らせ</a>
                            </li>
                            <li class="menu_li">
                                <a class="li_a" href="{{ route('admin.index') }}">管理画面</a>
                            </li>
                            <li class="menu_li">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="li_a" style="background: none; border: none; padding: 0; cursor: pointer;">
                                        ログアウト
                                    </button>
                                </form>
                            </li>
                        @endif

                        @if(Auth::user()->role === \App\Models\User::ROLE_USER)
                        <li class="menu_li">
                                <a class="li_a" href="{{ route('user.notification.list') }}">お知らせ</a>
                            </li>
                            <li class="menu_li">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="li_a" style="background: none; border: none; padding: 0; cursor: pointer;">
                                        ログアウト
                                    </button>
                                </form>
                            </li>
                        @endif
                    @endauth

                    @guest
                        <li class="menu_li">
                            <a class="li_a" href="{{ route('user.notification.list') }}">お知らせ</a>
                        </li>
                        <li class="menu_li">
                            <a class="li_a" href="{{ route('login') }}">ログイン</a>
                        </li>
                        <li class="menu_li">
                            <a class="li_a" href="{{ route('register.form') }}">会員登録</a>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </header>

    <div id="container">
        <h1 style="text-align:center;">{{$category->name}}</h1>
        @foreach($products as $product)
        @if ($loop->index % 3 == 0)
        <div class="triple_div">
            @endif
            <div class="triple_div_child">
                <a class="product_link" href="{{ route('products.show', $product->id) }}">
                    <div class="product_upper">
                        <img src="{{ asset($category->category_img_path) }}" alt="{{$category->name}}" class="product_img">
                    </div>
                    <div class="product_bottom">
                        <span>{{Str::limit($product->name, 10, '...')}}</span>&nbsp;&nbsp;
                        <span class="product_price">&yen;{{number_format($product->getTaxedPriceAttribute())}}</span>
                    </div>
                </a>
            </div>
            @if ($loop->index % 3 == 2 || $loop->last)
        </div>
        @endif
        @endforeach
    </div>
@endsection