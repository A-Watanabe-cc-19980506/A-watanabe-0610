<!DOCTYPE html>
<html lang="ja">

  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>トップページ</title>
    <link rel="stylesheet" href="{{ asset('/css/user_top.css') }}">
  </head>

  <body>
   <header class="top_area">
        <div class="header_list">
            <div class="start-section">
              <a href="{{ route('index') }}">
                <img src="/img/category/logo.png" alt="ロゴ画像" class="logo">
              </a>
              </div>
            <div class="center-section"></div>
            <div class="end-section">
                <ul class="header_ul">
                    <li class="header_li">
                      <a class="li_a" href="{{ route('notices.index') }}">お知らせ</a>
                    </li>
                    @auth
                    @if(Auth::check() && Auth::user()->isAdmin())

                    <li class="header_li">
                        <a class="li_a" href="{{ route('admin.index') }}">管理画面</a>
                    </li>
                    @endif
                    <li class="header_li">
                      <a class="li_a" href="{{ route('logout') }}">ログアウト</a>
                   </li>
                   @endauth
                    @guest
                    <li class="header_li">
                      <a class="li_a" href="{{ route('login') }}">ログイン</a>
                    </li>
                    <li class="header_li">
                      <a class="li_a" href="{{ route('register.form') }}">会員登録</a>
                    </li>
                    @endguest
                </ul>
            </div>
        </div>
        <div class="products_tub_list">
            <input id="list" type="radio" name="tab_item" checked>
            <label class="tab_label" for="list">一覧</label>
            <input id="favorite" type="radio" name="tab_item">
            <label class="tab_label" for="favorite">お気に入り</label>
            <input id="category" type="radio" name="tab_item">
            <label class="tab_label" for="category">カテゴリ別</label>
        </div>
    </header>
    <div id="container">
        {{-- 一覧 --}}
        <div id="list_content" class="display_block">
            <div class="triple_div_parent">
                @foreach ($products as $product)
                <div class="triple_div_child product_item" data-favorited="{{ $product->is_favorited ? 'true' : 'false' }}">
                    <a class="product_link" href="{{ route('products.show', $product->id) }}">
                        <div class="product_list_div">
                            <div class="product_upper">
                                <img
                                    src="{{ asset('storage/' . $product->image_path) }}" class="product_img" alt="商品画像">
                            </div>
                            <div class="product_bottom">
                                <span class="product_name">{{ $product->name }}</span>
                                <span class="product_price">¥{{ number_format($product->price) }}</span>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>

        {{-- お気に入り --}}
        <div id="favorite_content">
            @guest
            <p>
                お気に入り機能はログインするとご利用できます。
            </p>
            @endguest

            @auth
            @php
            $favoriteProducts = $products->where('is_favorited', true);
            @endphp
            @if ($favoriteProducts->isEmpty())
            <p class="display_none">
                お気に入り登録されている商品はありません。
            </p>
            @else
            <div class="triple_div_parent">
                @foreach ($favoriteProducts as $product)
                <div class="triple_div_child">
                    <a class="product_link" href="{{ route('products.show', $product->id) }}">
                        <div class="product_list_div">
                            <div class="product_upper">
                                <img src="{{ asset('storage/' . $product->image_path) }}"
                                    class="product_img">
                            </div>
                            <div class="product_bottom">
                                <span class="product_name">{{ $product->name }}</span>
                                <span class="product_price">¥{{ number_format($product->price) }}</span>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
            @endif
            @endauth
        </div>

        {{-- カテゴリ --}}
        <div id="category_content" class="display_none display_block">
            <div class="triple_div_parent">
                <div class="triple_div_child">
                    <a class="product_link" href="{{ route('categories.show', 1) }}">
                        <div class="product_upper">
                            <div class="img_space"></div>
                            <img src="/img/category/fashion.jpg" class="product_img">
                            <div class="img_space"></div>
                        </div>
                        <div class="product_bottom">
                            <div class="img_space"></div>
                            <span>ファッション</span>
                            <div class="img_space"></div>
                        </div>
                    </a>
                </div>
                <div class="triple_div_child">
                    <a class="product_link" href="{{ route('categories.show', 2) }}">
                        <div class="product_upper">
                            <div class="img_space"></div>
                            <img src="/img/category/toys.jpg" class="product_img">
                            <div class="img_space"></div>
                        </div>
                        <div class="product_bottom">
                            <div class="img_space"></div>
                            <span>ホビー</span>
                            <div class="img_space"></div>
                        </div>
                    </a>
                </div>
                <div class="triple_div_child">
                    <a class="product_link" href="{{ route('categories.show', 3) }}">
                        <div class="product_upper">
                            <div class="img_space"></div>
                            <img src="/img/category/books.jpg" class="product_img">
                            <div class="img_space"></div>
                        </div>
                        <div class="product_bottom">
                            <div class="img_space"></div>
                            <span>書籍</span>
                            <div class="img_space"></div>
                        </div>
                    </a>
                </div>
            </div>
        </div>

    </div>
    <script src="/js/user_top.js"></script>
</body>
  
</html>