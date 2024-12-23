@extends('layouts.laravelapp')

@section('css')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200">
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endsection

@section('header_style','style=height:3rem;')

@section('header')
    @auth
        @if (auth()->user()->role === 1)
            <li class="li_a"><a class="li_a" href="{{ route('admin.index') }}">管理画面</a></li>
            <li class="li_a"><a class="li_a" href="{{ route('login.logout') }}">ログアウト</a></li>
        @elseif (auth()->user()->role === 0)
            <li class="li_a"><a class="li_a" href="{{ route('login.logout') }}">ログアウト</a></li>
        @endif
    @endauth

    @guest
        <li class="li_a"><a class="li_a" href="{{ route('login.showLogin') }}">ログイン</a></li>
        <li class="li_a"><a class="li_a" href="{{ route('registration.index') }}">会員登録</a></li>
    @endguest
@endsection

@section('header_list_style','style=padding-top:8px;')

@section('category')
    <div id="container">
        <h1 style="text-align: center">
            @if($id == 1)
                ファッション
            @elseif($id == 2)
                ホビー
            @elseif($id == 3)
                書籍
            @endif
        </h1>
        @if(isset($products))
        <?php $count = 0; ?>
            @foreach($products as $product)
            @if($count % 3 == 0)
                <div class="triple_div_parent">
            @endif
                    <div class="triple_div_child">
                        <a class="product_link" href="{{ route('laravel.showDetail',$product->id) }}">
                            <div class="product_list_div">
                                <div class="product_upper">
                                    <img src="{{ asset('storage/' . $product->image_path) }}" class="product_img">
                                </div>
                                <div class="product_bottom">
                                    <span class="product_name">{{ Str::limit($product->name, 9, '…') }}</span>
                                    &nbsp;&nbsp;
                                    <span class="product_price">{{ number_format($product->taxed_price,0) }}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    @if($count % 3 == 2)
                        </div>
                    @endif
                    <?php $count++ ?>
            @endforeach
            @if($count % 3 != 0)
                </div>
            @endif
        @endif
    </div>
@endsection