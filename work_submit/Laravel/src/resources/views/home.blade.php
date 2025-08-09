@extends('layouts.user')

@section('title', 'ホーム')

@section('tab')
<div class="products_tub_list">
  <input id="list" type="radio" name="tab_item" checked>
  <label class="tab_label" for="list">一覧</label>
  <input id="favorite" type="radio" name="tab_item">
  <label class="tab_label" for="favorite">お気に入り</label>
  <input id="category" type="radio" name="tab_item">
  <label class="tab_label" for="category">カテゴリ別</label>
</div>
@endsection

@section('content')
<!-- 一覧 -->
<div id="list_content">
  <div class="triple_div_parent">
    @foreach ($products as $product)
    <div class="triple_div_child">
      <a class="product_link" href="{{ route('product.detail', $product->id) }}">
        <div class="product_list_div">
          <div class="product_upper">
            <img src="{{asset('storage/product/' . $product->image_path) }}" class="product_img" />
          </div>
          <div class="product_bottom">
            <span>{{ \Illuminate\Support\Str::limit($product->name, 15, '…') }}</span>&nbsp;&nbsp;
            <span class="product_price">¥{{ number_format($product->price * 1.1) }}</span>
          </div>
        </div>
      </a>
    </div>
    @endforeach
  </div>
</div>
<!-- お気に入り -->
<div id="favorite_content">
  @auth
  @if(auth()->user()->favoriteProducts->isEmpty())
  <p>お気に入り登録されている商品はありません。</p>
  @else
  <div class="triple_div_parent">
    @foreach (auth()->user()->favoriteProducts as $product)
    <div class="triple_div_child">
      <a class="product_link" href="{{ route('product.detail', $product->id) }}">
        <div class="product_list_div">
          <div class="product_upper">
            <img src="{{ asset('storage/product/' . $product->image_path) }}" class="product_img" />
          </div>
          <div class="product_bottom">
            <span>{{ \Illuminate\Support\Str::limit($product->name, 15, '…') }}</span>&nbsp;&nbsp;
            <span class="product_price">¥{{ number_format($product->price * 1.1) }}</span>
          </div>
        </div>
      </a>
    </div>
    @endforeach
  </div>
  @endif
  @else
  <p>お気に入り機能はログインするとご利用できます。</p>
  @endauth
</div>
<!-- カテゴリ -->
<div id="category_content">
  <div class="triple_div_parent">
    @foreach ($categories as $category)
    <div class="triple_div_child">
      <a class="product_link" href="{{ route('product.category', $category->id) }}">
        <div class="product_upper">
          <img src="{{ asset($category->category_img_path) }}" alt="{{ $category->category }}" class="product_img">
        </div>
        <div class="product_bottom">
          <span>{{ $category->category }}</span>
        </div>
      </a>
    </div>
    @endforeach
  </div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('js/home.js') }}"></script>
@endsection