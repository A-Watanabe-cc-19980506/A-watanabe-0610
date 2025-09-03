@extends('layouts.header', ['headerClass' => 'top-height', 'showTabs' => true])

@section('title', 'NO NAME')

@section('css')
<link rel="stylesheet" href="{{ asset('css/home.css') }}">
@endsection

@section('content')

<!-- 一覧 -->
<div id="list-content">
    <div class="triple-div-parent">
        @foreach ($products as $product)
        <div class="triple-div-child">
            <a class="product-link" href="{{ route('products.show', $product->id) }}">
                    <div class="product-upper">
                        <img src="{{ asset('storage/' . $product->image_path) }}" class="product-img">
                    </div>
                    <div class="product-bottom">
                        <span class="product-name">{{ \Illuminate\Support\Str::limit($product->name, 15) }}</span>&nbsp;
                        <span class="product-price">¥{{ number_format($product->taxed_price) }}</span>
                    </div>
            </a>
        </div>
        @endforeach
    </div>
</div>

<!-- お気に入り -->
<div id="favorite-content">
    @if(auth()->check())
    @if(count($favorites))
    <div class="triple-div-parent">
        @foreach($favorites as $product)
        <div class="triple-div-child">
            <a class="product-link" href="{{ route('products.show', $product->id) }}">
                <div class="product-upper">
                    <img src="{{ asset('storage/' . $product->image_path) }}" class="product-img">
                </div>
                <div class="product-bottom">
                    <span class="product-name">{{ \Illuminate\Support\Str::limit($product->name, 15) }}</span>&nbsp;
                    <span class="product-price">¥{{ number_format($product->taxed_price) }}</span>
                </div>
            </a>
        </div>
        @endforeach
    </div>
    @else
    <p>お気に入り登録されている商品はありません。</p>
    @endif
    @else
    <p>お気に入り機能はログインするとご利用できます。</p>
    @endif
</div>

<!-- カテゴリ -->
<div id="category-content">
    <div class="triple-div-parent">
        @foreach ($categories as $category)
        <div class="triple-div-child">
            <a class="product-link" href="{{ route('categories.show', $category->id) }}">
                <div class="product-upper">
                    <div class="img-space"></div>
                    <img src="{{ asset($category->category_img_path) }}" class="product-img">
                    <div class="img-space"></div>
                </div>
                <div class="product-bottom">
                    <div class="img-space"></div>
                    <span>{{ $category->category }}</span>&nbsp;&nbsp;
                    <div class="img-space"></div>
                </div>
            </a>
        </div>
        @endforeach
    </div>
</div>
@endsection

@section('js')
<script src="{{ asset('js/home.js') }}"></script>
@endsection
