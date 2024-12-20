@extends('layouts.laravelapp')

@section('title','No name')

@section('header')
    @auth
        @if (auth()->user()->role === 1)
            <li class="li_a"><a class="li_a" href="{{ route('admin.index') }}">管理画面</a></li>
            <li class="li_a"><a class="li_a" href="{{ route('login.logout') }}">ログアウト</a></li>
        @elseif (auth()->user()->role === 0)
            <li class="li_a"><a class="li_a" href="{{ route('login.logout') }}">ログアウト</a></li>
        @endif
    @endauth

    @guest
        <li class="li_a"><a class="li_a" href="{{ route('login.showLogin') }}">ログイン</a></li>
        <li class="li_a"><a class="li_a" href="{{ route('registration.index') }}">会員登録</a></li>
    @endguest
@endsection

@section('products_tab_list')
    <div class="products_tab_list">
        <input id="list" type="radio" name="tab_item" checked>
        <label class="tab_label" for="list">一覧</label>
        <input id="favorite" type="radio" name="tab_item">
        <label class="tab_label" for="favorite">お気に入り</label>
        <input id="category" type="radio" name="tab_item">
        <label class="tab_label" for="category">カテゴリ別</label>
    </div>
@endsection

@section('index')
    <div id="container">
        <div id="list_content" style="display: block">
            @if(isset($products))
            <?php $count = 0; ?>
                @foreach($products as $product)
                @if($count % 3 == 0)
                    <div class="triple_div_parent">
                @endif
                        <div class="triple_div_child">
                            <a class="product_link" href="{{ route('laravel.showDetail',$product->id) }}">
                                <div class="product_list_div">
                                    <div class="product_upper">
                                        <img src="{{ asset('storage/' . $product->image_path) }}" class="product_img">
                                    </div>
                                    <div class="product_bottom">
                                        <span class="product_name">{{ Str::limit($product->name, 9, '…') }}</span>
                                        &nbsp;&nbsp;
                                        <span class="product_price">{{ number_format($product->taxed_price,0) }}</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                        @if($count % 3 == 2)
                            </div>
                        @endif
                        <?php $count++ ?>
                @endforeach
                @if($count % 3 != 0)
                    </div>
                @endif
            @endif
        </div>
        <div id="favorite_content" style="display: none">
            @auth
                @if (auth()->user()->role === 1 || auth()->user()->role === 0)
                    @if(!$favorites_prodcuts->isEmpty())
                    <?php $count = 0; ?>
                        @foreach($favorites_prodcuts as $favorites_prodcut)
                            @if($count % 3 == 0)
                                <div class="triple_div_parent">
                            @endif
                            <div class="triple_div_child">
                                <a class="product_link" href="{{ route('laravel.showDetail',$favorites_prodcut->id) }}">
                                    <div class="product_list_div">
                                        <div class="product_upper">
                                            <img src="{{ asset('storage/' . $favorites_prodcut->image_path) }}" class="product_img">
                                        </div>
                                        <div class="product_bottom">
                                            <span class="product_name">{{ Str::limit($favorites_prodcut->name, 9, '…') }}</span>
                                            &nbsp;&nbsp;
                                            <span class="product_price">{{ number_format($favorites_prodcut->taxed_price,0) }}</span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            @if($count % 3 == 2)
                                </div>
                            @endif
                            <?php $count++ ?>
                        @endforeach
                        @if($count % 3 != 0)
                            </div>
                        @endif

                    @else
                        お気に入り登録されている商品はありません。
                    @endif
                @endif
            @endauth

            @guest
                お気に入り機能はログインするとご利用できます。
            @endguest
        </div>
        <div id="category_content" style="display: none">
            <div class="triple_div_parent">
                <div class="triple_div_child">
                    <a class="product_link" href="{{ route('laravel.showCategory',$id = 1) }}">
                        <div class="product_list_div">
                            <div class="product_upper">
                                <img src="{{ asset('img/category/fashion.jpg/') }}" class="product_img">
                            </div>
                            <div class="product_bottom">
                                <span>ファッション</span>
                                &nbsp;&nbsp;
                                <span></span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="triple_div_child">
                    <a class="product_link" href="{{ route('laravel.showCategory',$id = 2) }}">
                        <div class="product_list_div">
                            <div class="product_upper">
                                <img src="{{ asset('img/category/toys.jpg/') }}" class="product_img">
                            </div>
                            <div class="product_bottom">
                                <span>ホビー</span>
                                &nbsp;&nbsp;
                                <span></span>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="triple_div_child">
                    <a class="product_link" href="{{ route('laravel.showCategory',$id = 3) }}">
                        <div class="product_list_div">
                            <div class="product_upper">
                                <img src="{{ asset('img/category/books.jpg/') }}" class="product_img">
                            </div>
                            <div class="product_bottom">
                                <span>書籍</span>
                                &nbsp;&nbsp;
                                <span></span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src={{ asset("js/top.js") }}></script>
@endsection