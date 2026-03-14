@extends('layouts.app')

@section('content')
<div class="product_show_container">
    <div class="show_image_area">
        <img class="show_product_image" src="{{ asset('storage/' . $product->image_path) }}" alt="商品画像">
    </div>
    <div class="show_text_area">
        <h2 class="show_product_name">{{ $product->name}}</h2>
        @auth
            <button
                class="favorite_button {{ $favorite ? 'is-favorite' : '' }}"
                id="favorite-button"
                type="button"
                data-product-id="{{ $product->id }}"
                data-favorite-id="{{ $favorite ? $favorite->id : '' }}"
                data-is-favorite="{{ $favorite ? '1' : '0' }}"
            >♡
            </button>
        @endauth
            <h3 class="show_product_price">¥{{ number_format($product->taxed_price) }}(税込)</h3>
            <p class="show_notice_title">注意事項</p>
            <ul class="show_notice_list">
                <li>発送にはご注文から最長で1週間かかります。</li>
                <li>お住いの地域によっては、発送からご到着まで最長3日間かかります。</li>
                <li>離島への配送は、別途料金をいただく場合がございます。</li>
            </ul>
        @guest
            <a href="" class="btn" onclick="return confirm('購入するにはログインが必要です。')">購入に進む</a>
        @endguest
        @auth
            <a href="" class="btn">購入に進む</a>
        @endauth
    </div>
</div>
@endsection
@section('scripts')
    @auth
        <script src="{{ asset('js/product_show.js') }}"></script>
    @endauth
@endsection