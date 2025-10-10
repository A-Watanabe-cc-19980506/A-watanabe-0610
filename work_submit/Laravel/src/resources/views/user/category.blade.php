@extends('layouts.header')

@section('title', 'カテゴリ別一覧')

@section('css')
    <link rel="stylesheet" href="{{ asset('/css/category.css') }}">
@endsection

@section('content')
    <div id="category_content">
        <h1 class="category_title">{{ $category->category }}</h1>
        <div class="triple_div_parent">
            @foreach ($products as $product)
                <div class="triple_div_child">
                    <a class="product_link" href="{{ route('products.show', $product->id) }}">
                        <div class="product_upper">
                            <div class="img_space"></div>
                            <img src="{{ asset('storage/' . $product->image_path) }}" class="product_img">
                            <div class="img_space"></div>
                        </div>
                        <div class="product_bottom">
                            <div class="img_space"></div>
                            <span class="product_name">{{ Str::limit($product->name, 10) }}</span>&nbsp;
                            <span class="product_price">¥{{ number_format($product->taxed_price) }}</span>
                            <div class="img_space"></div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
@endsection
