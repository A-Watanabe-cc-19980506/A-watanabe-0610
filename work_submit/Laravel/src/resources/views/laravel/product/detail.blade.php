@extends('layouts.laravelapp')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200">
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endsection

@section('header_style', 'style=height:3rem;')

@section('header')
    @auth
        @if (auth()->user()->role === 1)
            <li class="li_a"><a class="li_a" href="{{ route('admin.showIndex') }}">管理画面</a></li>
            <li class="li_a"><a class="li_a" href="{{ route('login.logout') }}">ログアウト</a></li>
        @elseif (auth()->user()->role === 0)
            <li class="li_a"><a class="li_a" href="{{ route('login.logout') }}">ログアウト</a></li>
        @endif
    @endauth

    @guest
        <li class="li_a"><a class="li_a" href="{{ route('login.showLogin') }}">ログイン</a></li>
        <li class="li_a"><a class="li_a" href="{{ route('registration.showIndex') }}">会員登録</a></li>
    @endguest
@endsection

@section('header_list_style', 'style=padding-top:8px;')

@section('product_detail')
    <div id="container" style="height: calc(100% - 49px)">
        <div class="product_div">
            <div class="left_div">
                <img class="detail_image" src="{{ asset('storage/' . $product->image_path) }}">
            </div>
            <div class="right_div">
                <p class="product_name">{{ $product->name }}</p>
                @auth
                    @if (auth()->user()->role === 1 || auth()->user()->role === 0)
                        @if (!$favorite->isEmpty() && $favorite->first()->product_id == $product->id)
                            <span class="material-symbols-outlined fav_on" id="fav_icon">favorite</span>
                        @else
                            <span class="material-symbols-outlined" id="fav_icon">favorite</span>
                        @endif
                    @endif
                @endauth

                <p>
                    <span class="price">¥{{ number_format($product->taxed_price, 0) }}</span>
                    （税込）
                </p>
                <div class="note">
                    <p>
                        <strong>注意事項</strong>
                    </p>
                    <p>発送にはご注文から最長で1週間かかります。</p>
                    <p>お住いの地域によっては、発想からご到着まで最長3日間かかります。</p>
                    <p>離島への配送は、別途料金をいただく場合がございます</p>
                </div>
                <span hidden id="hidden_product_id" data-product-id="{{ $product->id }}"></span>
                @auth
                    <span hidden id="hidden_user_id" data-user-id="{{ auth()->user()->id }}"></span>
                @endauth
                @guest
                    <span hidden id="hidden_user_id" data-user-id></span>
                @endguest
                <div class="buy_btn">
                    <a href="#" @guest onclick="alert('購入するにはログインが必要です。'); return false;" @endguest>購入に進む</a>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src={{ asset('js/fetch.js') }}></script>
@endsection
