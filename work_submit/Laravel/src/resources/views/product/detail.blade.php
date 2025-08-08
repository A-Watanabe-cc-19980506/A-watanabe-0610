@extends('layouts.user')

@section('title', $product->name)

@section('css')
  <link rel="stylesheet" href="{{ asset('css/product.css') }}?v={{ time() }}">
  <link rel="stylesheet" href="{{ asset('css/top.css') }}?v={{ time() }}">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined">
@endsection

@section('content')
        <div class="product_div">
            <div class="left_div">
                <img class="detail_image" src="{{ asset('storage/product/' . $product->image_path) }}">
            </div>
            <div class="right_div">
                <p class="product_name">{{ $product->name }}</p>
                @auth
                <button id="fav_button"
                    class="fav_button material-symbols-outlined"
                    data-liked="{{ auth()->user()->favorites()->where('product_id', $product->id)->exists() ? '1' : '0' }}">
                    favorite
                </button>
                @endauth

                <p><span class="price">¥{{ number_format($product->price * 1.1) }}</span>(税込)</p>
                <div class="note">
                    <p><strong>注意事項</strong></p>
                    <p>発送にはご注文から最長で1週間かかります。</p>
                    <p>お住いの地域によっては、発送からご到着まで最長3日間かかります。</p>
                    <p>離島への配送は、別途料金をいただく場合がございます。</p>
                </div>
                <div class="buy_btn">
                    @auth
                    <a href="#">購入に進む</a>
                    @endauth
                    @guest
                    <a href="#" onclick="return alert('購入するにはログインが必要です。')">購入に進む</a>
                    @endguest
                </div>
            </div>
        </div>
    </div>

    <span hidden id="hidden_product_id" data-product-id="{{ $product->id }}"></span>
    <span hidden id="hidden_user_id" data-user-id="{{ Auth::id() }}"></span>
@endsection

@section('scripts')
  <script src="{{ asset('js/favorite.js') }}?v={{ time() }}"></script>
@endsection