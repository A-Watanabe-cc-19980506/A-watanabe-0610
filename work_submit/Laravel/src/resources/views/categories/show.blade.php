@extends('layouts.app')

@section('content')
    <div class="category_show_container">
        <h2 class="category_show_title">{{ $categories->category}}</h2>
        <div class="product_container">
            @foreach($products as $product)
                <a href="{{ route('products.show', $product->id) }}" class="product_card_link">
                    <div class="product_card">
                        <div class="image_area">
                            <img class="product_image" src="{{ asset('storage/' . $product->image_path) }}" alt="商品画像">
                        </div>
                        <div class="product_text">
                            <h3 class="product_name">{{ $product->name }}</h3>
                            <p class="product_price">¥{{ number_format($product->taxed_price) }}</p>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
@endsection