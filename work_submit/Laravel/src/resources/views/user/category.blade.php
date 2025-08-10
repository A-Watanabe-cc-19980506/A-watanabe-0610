@extends('layouts.user')

@section('title', $category->category)

@section('content')
<h1 class="category-title">{{ $category->category }}</h1>

<div class="category-page">
    <div class="triple_div_parent">
        @foreach($products as $product)
        <div class="triple_div_child">
            <a class="product_link" href="{{ route('product.detail', $product->id) }}">
                <div class="category_list_div">
                    <div class="product_upper">
                        <img src="{{ asset('storage/product/' . $product->image_path) }}" class="product_img">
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
@endsection