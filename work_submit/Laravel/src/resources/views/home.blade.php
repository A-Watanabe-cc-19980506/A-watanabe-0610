@extends('layouts.app')
@section('title' , 'No Name')
@section('css')
    <link rel="stylesheet" href="{{ asset('/css/top.css') }}">
@endsection

@section('content')
@include('components.header')
    <!-- カテゴリ別商品一覧 -->
    <div class="product_line products_tub_list">
        <input id="list" type="radio" name="tab_item" checked>
        <label class="tab_label" for="list">一覧</label>
        <input id="favorite" type="radio" name="tab_item">
        <label class="tab_label" for="favorite">お気に入り</label>
        <input id="category" type="radio" name="tab_item">
        <label class="tab_label" for="category">カテゴリ別</label>
    </div>

    <div id="container">
        <!-- 一覧 -->
        <div id="list_content" style="display: block;">
            @foreach ($products->chunk(3) as $chunk)
                <div class="triple_div">
                    @foreach ($chunk as $product)
                        <div class="triple_div_child">
                            <a href="{{ route('products.show', $product)}}" class="product_link">
                                <div class="product_list_div">
                                    <div class="product_upper">
                                        <img src="{{ asset($product->image_path) }}" class="product_img" alt="{{ $product->name }}">
                                    </div>
                                    <div class="product_bottom">
                                        <span class="product_name">{{ Str::limit($product->name, 12) }}</span>
                                        &nbsp;&nbsp;
                                        <div id="product_price{{ $product->id }}" class="product_price">
                                            ¥{{ number_format($product->taxed_price) }}
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>

        <!-- お気に入り -->
        @php $isGuest = !Auth::check(); @endphp
        <div id="favorite_content" style="display: none;">          
             @if($isGuest)
                <p>お気に入り機能はログインするとご利用できます。</p>
            @elseif($favoriteProducts->isEmpty())
                <p>お気に入り登録されている商品はありません。</p>
            @else
                @foreach ($favoriteProducts->chunk(3) as $favoriteChunk)
                        <div class="triple_div">
                            @foreach ($favoriteChunk as $favorite)
                                <div class="triple_div_child">
                                    <a class="product_link" href="{{ route('products.show', ['id' => $favorite->id]) }}">
                                        <div class="product_list_div">
                                            <div class="product_upper">
                                                <img src="{{ asset($favorite->image_path) }}" class="product_img">
                                            </div>
                                            <div class="product_bottom">
                                                <span class="product_name">{{ Str::limit($favorite->name, 12) }}</span>
                                                &nbsp;&nbsp;
                                                <span class="product_price{{ $favorite->id }}">
                                                    ¥{{ number_format($favorite->getTaxedPriceAttribute()) }}
                                                </span>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                @endforeach
            @endif
        </div>

        <!-- カテゴリ別 -->
        <div id="category_content" style="display: none;">
            <div class="triple_div">
                @foreach($categories as $category)
                <div class="triple_div_child">
                    <a class="product_link" href="{{route('user.product.category',$category->id)}}">
                        <div class="product_frame">
                            <img src="{{ asset($category->category_img_path) }}" alt="{{$category->name}}" class="product_img">
                        </div>
                        <div class="product_bottom">
                            <span class="product_name">{{$category->name}}</span>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script src="{{ asset('js/app.js') }}" defer></script>
@endsection