
@extends('layouts.header', ['showTabs' => true])

@section('title', 'NO NAME')

@section('content')
    <!-- 一覧 -->
    <div id="list_content" class="tab_content">
        <div class="triple_div_parent">
            @foreach ($products as $product)
                <div class="triple_div_child">
                    <a class="product_link" href="{{ route('products.show', $product->id) }}">
                        <div class="product_upper">
                            <img src="{{ asset('storage/' . $product->image_path) }}" class="product_img">
                        </div>
                        <div class="product_bottom">
                            <span class="product_name">{{ Str::limit($product->name, 10) }}</span>&nbsp;
                            <span class="product_price">¥{{ number_format($product->taxed_price) }}</span>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
    <!-- お気に入り -->
    <div id="favorite_content" class="tab_content">
        @if (auth()->check())
            @if (count($favorites))
                <div class="triple_div_parent">
                    @foreach ($favorites as $product)
                        <div class="triple_div_child">
                            <a class="product_link" href="{{ route('products.show', $product->id) }}">
                                <div class="product_upper">
                                    <img src="{{ asset('storage/' . $product->image_path) }}" class="product_img"
                                        alt="{{ $product->name }}">
                                </div>
                                <div class="product_bottom">
                                    <span class="product_name">{{ Str::limit($product->name, 10) }}</span>&nbsp;
                                    <span class="product_price">¥{{ number_format($product->taxed_price) }}</span>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        @else
            <p>お気に入り機能はログインするとご利用できます。</p>
        @endif
    </div>

    <!-- カテゴリ -->
    <div id="category_content" class="tab_content">
        <div class="triple_div_parent">
            @foreach ($categories as $category)
                <div class="triple_div_child">
                    <a class="product_link" href="{{ route('categories.show', $category->id) }}">
                        <div class="product_upper">
                            <div class="img_space"></div>
                            <img src="{{ asset($category->category_img_path) }}" class="product_img">
                            <div class="img_space"></div>
                        </div>
                        <div class="product_bottom">
                            <div class="img_space"></div>
                            <span>{{ $category->category }}</span>&nbsp;&nbsp;
                            <div class="img_space"></div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
@endsection

@section('js')
    <script src="{{ asset('/js/top.js') }}"></script>
@endsection
