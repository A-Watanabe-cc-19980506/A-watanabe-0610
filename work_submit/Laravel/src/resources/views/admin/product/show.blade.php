@extends('user.top')

@push('css')
<link rel="stylesheet" href="{{ asset('css/product.css') }}">
@endpush

@section('content')
<div id="container">
  <div class="product_div">
        <div class="left_div">
        <img
            class="detail_image"
            src="{{ asset('storage/' . $product->image_path) }}"
        >
        </div>

        <div class="right_div">
            <p class="product_name">{{ $product->name }}</p>

            <p>
                <span class="price">¥{{ number_format($product->taxed_price)}}</span>(税込)
            </p>

            <div class="note">
                <p><strong>注意事項</strong></p>
                <p>発送にはご注文から最長で1週間かかります。</p>
                <p>お住いの地域によっては、発送からご到着まで最長3日間かかります。</p>
                <p>離島への配送は、別途料金をいただく場合がございます。</p>
            </div>

            <div class="buy_btn">          
                @auth
                    <a href="#">
                        購入に進む
                    </a>
                @endauth

                @guest
                    <button type="button" onclick="alert('購入するにはログインが必要です。')">
                        購入に進む
                    </button>
                @endguest
            </div>
        </div>
    </div>
</div>
@endsection
