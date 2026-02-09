@extends('layout.user')

    {{-- 一覧表示のときだけタブを出す --}}
    @section('tabs')
        @if(!isset($category))
            <input id="list" type="radio" name="tab_item" checked>
            <label class="tab_label" for="list">一覧</label>

            <input id="favorite" type="radio" name="tab_item">
            <label class="tab_label" for="favorite">お気に入り</label>

            <input id="category" type="radio" name="tab_item">
            <label class="tab_label" for="category">カテゴリ別</label>
        @endif
    @endsection


    @section('content')

        {{-- カテゴリ名表示 --}}
        @if(isset($category))
            <h1 class="category_title">
                {{ $category->category }}
            </h1>
        @endif

        {{-- 一覧 --}}
        <div id="list_content" class="tab_content">
            <div id="container">

                @if (!$products->isEmpty())
                    @foreach ($products->chunk(3) as $chunk)
                        <div class="triple_div_parent">
                            @foreach ($chunk as $product)
                                <div class="triple_div_child">
                                    <a class="product_link" href="{{ route('product.show', $product->id) }}">
                                        <div class="product_list_div">

                                            <div class="product_upper">
                                                <img
                                                    src="{{ asset('storage/' . $product->image_path) }}"
                                                    class="product_img">
                                            </div>

                                            <div class="product_bottom">
                                                <span class="product_name">{{ $product->name }}</span>
                                                <span class="product_price">
                                                    ¥{{ number_format($product->taxed_price) }}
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
        </div>

        {{-- お気に入り --}}
        <div id="favorite_content" class="tab_content">
            <div id="container">

                @guest
                    <p>お気に入りはログイン後に利用できます</p>
                @endguest

                @auth
                    @if($favoriteProducts->isEmpty())
                        <p>お気に入りに登録された商品はありません</p>
                    @else
                        @foreach ($favoriteProducts->chunk(3) as $chunk)
                            <div class="triple_div_parent">
                                @foreach ($chunk as $product)
                                    <div class="triple_div_child">
                                        <a class="product_link"
                                        href="{{ route('product.show', $product->id) }}">
                                            <div class="product_list_div">
                                                <div class="product_upper">
                                                    <img
                                                        src="{{ asset('storage/' . $product->image_path) }}"
                                                        class="product_img">
                                                </div>
                                                <div class="product_bottom">
                                                    <span class="product_name">
                                                        {{ $product->name }}
                                                    </span>
                                                    <span class="product_price">
                                                        ¥{{ number_format($product->taxed_price) }}
                                                    </span>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    @endif
                @endauth

            </div>
        </div>

        {{-- カテゴリ --}}
        <div id="category_content" class="tab_content">
            <div id="container">
                <div class="triple_div_parent">

                    @foreach ($categories as $cat)
                        <div class="triple_div_child">
                            <a class="product_link"
                            href="{{ route('user.category', $cat->id) }}">

                                <div class="product_upper">
                                    <img
                                        src="{{ asset($cat->category_img_path) }}"
                                        class="product_img">
                                </div>

                                <div class="product_bottom">
                                    <span class="product_name">
                                        {{ $cat->category }}
                                    </span>
                                </div>

                            </a>
                        </div>
                    @endforeach

                </div>
            </div>
        </div>

    @endsection
