@extends('layouts.header')

@section('title', $product->name)

@section('css')
    <link rel="stylesheet" href="{{ asset('/css/product.css') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" />
@endsection

@section('content')
    <div class="product_div">
        <div class="left_div">
            <img class="detail_image" src="{{ asset('storage/' . $product->image_path) }}">
        </div>
        <div class="right_div">
            <p class="product_name">{{ $product->name }}</p>

            @auth
                <span
                    class="material-symbols-outlined fav_icon {{ auth()->user()->favorites->contains($product->id) ? 'fav_on' : 'fav_off' }}"
                    data-product-id="{{ $product->id }}">
                    favorite
                </span>
            @endauth

            <p><span class="price">¥{{ number_format($product->taxed_price) }}</span>(税込)</p>
            <div class="note">
                <p><strong>注意事項</strong></p>
                <p>発送にはご注文から最長で1週間かかります。</p>
                <p>お住いの地域によっては、発送からご到着まで最長3日間かかります。</p>
                <p>離島への配送は、別途料金をいただく場合がございます。</p>
            </div>
            <div class="buy_btn">
                @auth
                    <a href="#">購入に進む</a>
                @else
                    <a href="#" onclick="alert('購入するにはログインが必要です。'); return false;">購入に進む</a>
                @endauth
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="{{ asset('/js/favorite.js') }}"></script>
@endsection
