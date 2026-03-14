@extends('layouts.app')

@section('header_bottom')
    <div class="header_bottom">
        <nav class="bottom_nav">
            <ul class="bottom_nav_list">
                <li><a href="#" class="tab_link active" data-tab="all">一覧</a></li>
                <li><a href="#" class="tab_link" data-tab="favorite">お気に入り</a></li>
                <li><a href="#" class="tab_link" data-tab="category">カテゴリ別</a></li>
            </ul>
        </nav>
    </div>
@endsection

@section('content')
    {{-- 一覧 --}}
    <div class="tab_content active" id="tab-all">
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
    {{-- お気に入り登録一覧 --}}
    <div class="tab_content" id="tab-favorite">
        @guest
            <p class="favorite_message">お気に入り機能はログインするとご利用できます。</p>
        @endguest

        @auth
            <div class="product_container">
                @forelse($favoriteProducts as $product)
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
                @empty
                    <p class="favorite_message">お気に入り登録されている商品はありません。</p>
                @endforelse
            </div>
        @endauth
    </div>
    {{-- カテゴリ別一覧 --}}
    <div class="tab_content" id="tab-category">
        <div class="product_container">
            @foreach($categories as $category)
                <a href="{{ route('categories.show', $category->id) }}" class="product_card_link">
                    <div class="product_card">
                        <div class="image_area">
                            <img class="category_image" src="{{ asset($category->category_img_path) }}" alt="カテゴリ画像">
                        </div>
                        <div class="product_text">
                            <h3 class="product_name">{{ $category->category }}</h3>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
        
    </div>
@endsection
@section('scripts')
    <script src="{{ asset('js/main_tab.js') }}"></script>
@endsection