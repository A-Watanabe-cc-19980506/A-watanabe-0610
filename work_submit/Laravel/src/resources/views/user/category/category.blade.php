@extends('layouts.header') 

@section('title', 'カテゴリ別一覧')

@section('css')
<link rel="stylesheet" href="{{ asset('css/home.css') }}">
@endsection

@section('content')
<h1 class="category-title">{{ $category->category }}</h1>

<div class="triple-div-parent">
    @foreach ($products as $product)
        <div class="triple-div-child">
            <a class="product-link" href="{{ route('products.show', $product->id) }}">
                <div class="product-upper">
                    <div class="img-space"></div>
                    <img src="{{ asset('storage/' . $product->image_path) }}" class="product-img">
                    <div class="img-space"></div>
                </div>
                <div class="product-bottom">
                    <div class="img-space"></div>
                    <span>{{ \Illuminate\Support\Str::limit($product->name, 15) }}</span>&nbsp;
                    <span class="product-price">¥{{ number_format($product->taxed_price) }}</span>
                    <div class="img-space"></div>
                </div>
            </a>
        </div>
    @endforeach
</div>
@endsection