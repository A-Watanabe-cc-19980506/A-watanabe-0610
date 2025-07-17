@extends('layouts.app')

@section('title', '商品詳細')

@section('head')
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200">
@endsection

@section('content')
<header class="top_area">
  <div class="header_list">
    <div class="start-section">
      <a href="{{ url('/') }}"><img src="{{ asset('') }}" alt="ロゴ画像" class="logo"></a>
    </div>
    <div class="center-section"></div>
    <div class="end-section">
      <ul class="header_ul">
        <li class="header_li"><a class="li_a" href="#">お知らせ</a></li>
        <li class="header_li"><a class="li_a" href="#">ログイン</a></li>
        <li class="header_li"><a class="li_a" href="#">会員登録</a></li>
      </ul>
    </div>
  </div>
</header>

<div id="container">
  <div class="product_div">
    <div class="left_div">
      <img class="detail_image" src="{{ asset('') }}" alt="商品画像">
    </div>
    <div class="right_div">
      <p class="product_name">{{ $product->name ?? '商品名' }}</p>
      <p><span class="price">¥{{ $product->price ?? 0 }}</span>(税込)</p>
      <div class="note">
        <p><strong>注意事項</strong></p>
        <p>発送にはご注文から最長で1週間かかります。</p>
        <p>お住いの地域によっては、発送からご到着まで最長3日間かかります。</p>
        <p>離島への配送は、別途料金をいただく場合がございます。</p>
      </div>
      <div class="buy_btn">
        <a href="#">購入に進む</a>
      </div>
    </div>
  </div>
</div>

<span hidden id="hidden_product_id" data-product-id="{{ $product->id ?? '' }}"></span>
<span hidden id="hidden_user_id" data-user-id="{{ Auth::id() }}"></span>
@endsection

@section('scripts')
  <script src="{{ asset('js/product.js') }}"></script>
@endsection
