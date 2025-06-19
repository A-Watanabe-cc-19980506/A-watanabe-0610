@extends('layouts.app')
@section('title' , 'No Name')
@section('css')
    <link rel="stylesheet" href="{{ asset('/css/top.css') }}">
@endsection

@section('content')
    <header class="top_area">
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
                        @if($user->role === \App\Models\User::ROLE_ADMIN)
                            <li class="menu_li">
                                <a class="li_a" href="">お知らせ</a>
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

                        @if($user->role === \App\Models\User::ROLE_USER)
                            <li class="menu_li">
                                <a class="li_a" href="">お知らせ</a>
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
                            <a class="li_a" href="">お知らせ</a>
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

        <!-- カテゴリ別商品一覧 -->
        <div class="product_line">
            <input id="list" type="radio" name="tab_item" checked>
            <label class="tab_label" for="list">一覧</label>
            <input id="favorite" type="radio" name="tab_item">
            <label class="tab_label" for="favorite">お気に入り</label>
            <input id="category" type="radio" name="tab_item">
            <label class="tab_label" for="category">カテゴリ別</label>
        </div>
    </header>

    <div id="container">
        <div id="list_content">
            @foreach ($products->chunk(3) as $chunk)
                <div class="triple_div">
                    @foreach ($chunk as $product)
                        <div class="triple_div_child">
                            <a href="{{ route('products.show', $product)}}" class="product_link">
                                <div class="product_list_div">
                                    <div class="product_upper">
                                        <img src="{{ asset($product->image_path) }}" class="product_img" alt="{{ $product->name }}">
                                    </div>
                                    <div class="product_bottom">
                                        <span class="product_name">{{ $product->name }}</span>
                                        <div id="product_price{{ $product->id }}" class="product_price">
                                            ¥{{ number_format($product->taxed_price) }}
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
@endsection