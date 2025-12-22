<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>{{ $product->name }} | 商品詳細</title>
    <script src="https://code.jquery.com/jquery-3.0.0.min.js"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="stylesheet" href="{{ asset('product.css') }}">
    <link rel="stylesheet" href="{{ asset('top.css') }}">
    <link rel="stylesheet" href="{{ asset('detail.css') }}">
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200">
</head>
<body>
@include('layouts.header')
<div id="container">
    <div class="product_div">
        <div class="left_div">
          <img src="{{ asset('storage/' . $product->image_path) }}" class="product_img">
        </div>
        <div class="right_div">
            <span class="product_name">{{ Str::limit($product->name, 15) }}</span>
            
            <div class="fav_price_container">
            @auth
                <div id="hidden_user_id" data-user-id="{{ Auth::id() }}"></div>
                <span class="fav_icon {{ $isFavorite ? 'fav_on' : '' }}" data-product-id="{{ $product->id }}"></span>
            @endauth
            </div>
            <span class="tax_price">¥{{ number_format($product->price_incl_tax) }}</span>(税込)
            <div class="note">
                <p><strong>注意事項</strong></p>
                <br>
                @if($product->note)
                    <p>{{ $product->note }}</p>
                @endif
                <p>発送にはご注文から最長で1週間かかります。</p>
                <br>
                <p>お住いの地域によっては、発送からご到着まで最長3日間かかります。</p>
                <br>
                <p>離島への配送は、別途料金をいただく場合がございます。</p>
            </div>
                <br>
            @auth
                {{-- ログイン時 --}}
                <a href="#" class="buy_btn">購入に進む</a>
            @else
                {{-- 未ログイン時 --}}
                <button type="button" class="buy_btn" onclick="alert('購入するにはログインが必要です。')">購入に進む</button>
            @endauth
        </div>
    </div>

    <span hidden id="hidden_product_id" data-product-id="{{ $product->id }}"></span>
</div>
<script src="{{ asset('detail.js') }}"></script>
</body>
</html>