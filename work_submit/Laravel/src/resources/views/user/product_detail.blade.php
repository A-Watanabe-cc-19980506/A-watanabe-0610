@extends('layouts.tab')

@section('title', $product->name)

@push('styles')
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@48,400,0,0" />
  <link rel="stylesheet" href="{{ asset('css/product_detail.css') }}?v=1.4">
@endpush
@section('content')
<div class="pd-container">
    <div class="product_div">
      <div class="left_div">
        <img
          class="detail_image"
          src="{{ $product->image_path ? asset('storage/'.$product->image_path) : asset('img/noimage.png') }}"
          alt="{{ $product->name }}">
      </div>
      <div class="right_div">
        <p class="product_name">{{ $product->name }}</p>
        @auth
          <button id="fav_btn"
                  class="fav_btn"
                  type="button"
                  data-product-id="{{ $product->id }}"
                  data-url="{{ route('favorites.toggle', $product) }}">
                  <span id="fav_icon" class="material-symbols-outlined {{ !empty($isFav) ? 'fav_on' : '' }}">favorite</span>
          </button>
        @endauth
        <p><span class="price">¥{{ number_format($product->taxed_price) }}</span>(税込)</p>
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
@endsection
@section('script')
  <script src="{{ asset('js/product_detail.js') }}?v=1"></script>
@endsection
