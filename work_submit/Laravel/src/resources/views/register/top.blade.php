<html>
  <head>
    <title>No Name</title>
    <link rel="stylesheet" href="{{ asset('top.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <header class="top_area">
      <div class="header_list">
        <div class="start-section">
          <a href="http://localhost:8081"><img src="https://work.code-strategy.app/img/laravel_shopping/logo.png" alt="ロゴ画像" class="logo"></a>
        </div>
        <div class="center-section">
        </div>
        <div class="end-section">
          <ul class="header_ul">
            <li class="header_li"><a class="li_a" href="https://work.code-strategy.app/work/laravel/notification/list">お知らせ</a></li>
             @if(Auth::check())
        @if(Auth::user()->isAdmin())
            <li class="header_li">
                <a class="li_a" href="{{ route('admin.index') }}">管理画面</a>
            </li>
        @endif

        <li class="header_li">
            <form method="POST" action="{{ route('logout') }}" class="logout_form">
                @csrf
                <button type="submit" class="li_a logout_button">ログアウト</button>
            </form>
        </li>
        @else
        <li class="header_li"><a class="li_a" href="http://localhost:8081/login">ログイン</a></li>
        <li class="header_li"><a class="li_a" href="http://localhost:8081/register/new">会員登録</a></li>
        @endif
         </ul>
        </div>
      </div>
      <div class="products_tub_list">
        <input id="list" type="radio" name="tab_item" checked="">
        <label class="tab_label" for="list">一覧</label>
        <input id="favorite" type="radio" name="tab_item">
        <label class="tab_label" for="favorite">お気に入り</label>
        <input id="category" type="radio" name="tab_item">
        <label class="tab_label" for="category">カテゴリ別</label>
      </div>
    </header>
    <div id="container">
      <div id="list_content">
        <div class="triple_div_parent">
              <div class="triple_div_child" style="">
          <a class="product_link" href="https://work.code-strategy.app/work/laravel/product/detail/2">
            <div class="product_list_div">
              <div class="product_upper">
                <img src="https://work.code-strategy.app/img/laravel_shopping/clothing/suit.jpg" class="product_img">
              </div>
              <div class="product_bottom">
                <span class="product_name">スーツA</span>&nbsp;&nbsp;
                <span class="product_price">¥6,160</span>
              </div>
            </div>
          </a>
        </div>
              <div class="triple_div_child" style="">
          <a class="product_link" href="https://work.code-strategy.app/work/laravel/product/detail/3">
            <div class="product_list_div">
              <div class="product_upper">
                <img src="https://work.code-strategy.app/img/laravel_shopping/clothing/suit.jpg" class="product_img">
              </div>
              <div class="product_bottom">
                <span class="product_name">スーツB</span>&nbsp;&nbsp;
                <span class="product_price">¥6,160</span>
              </div>
            </div>
          </a>
        </div>
              <div class="triple_div_child" style="">
          <a class="product_link" href="https://work.code-strategy.app/work/laravel/product/detail/4">
            <div class="product_list_div">
              <div class="product_upper">
                <img src="https://work.code-strategy.app/img/laravel_shopping/clothing/suit.jpg" class="product_img">
              </div>
              <div class="product_bottom">
                <span class="product_name">あああ</span>&nbsp;&nbsp;
                <span class="product_price">¥7,456</span>
              </div>
            </div>
          </a>
        </div>
          </div>
      <div class="triple_div_parent">
              <div class="triple_div_child" style="">
          <a class="product_link" href="https://work.code-strategy.app/work/laravel/product/detail/10">
            <div class="product_list_div">
              <div class="product_upper">
                <img src="https://work.code-strategy.app/img/laravel_shopping/books/book.jpg" class="product_img">
              </div>
              <div class="product_bottom">
                <span class="product_name">ｇｈｇｈ</span>&nbsp;&nbsp;
                <span class="product_price">¥4,997</span>
              </div>
            </div>
          </a>
        </div>
              <div class="triple_div_child" style="">
          <a class="product_link" href="https://work.code-strategy.app/work/laravel/product/detail/11">
            <div class="product_list_div">
              <div class="product_upper">
                <img src="https://work.code-strategy.app/img/laravel_shopping/clothing/suit.jpg" class="product_img">
              </div>
              <div class="product_bottom">
                <span class="product_name">a</span>&nbsp;&nbsp;
                <span class="product_price">¥2</span>
              </div>
            </div>
          </a>
        </div>
              <div class="triple_div_child" style="">
          <a class="product_link" href="https://work.code-strategy.app/work/laravel/product/detail/13">
            <div class="product_list_div">
              <div class="product_upper">
                <img src="https://work.code-strategy.app/img/laravel_shopping/clothing/suit.jpg" class="product_img">
              </div>
              <div class="product_bottom">
                <span class="product_name">あ</span>&nbsp;&nbsp;
                <span class="product_price">¥292</span>
              </div>
            </div>
          </a>
        </div>
          </div>
      <div class="triple_div_parent">
              <div class="triple_div_child" style="">
          <a class="product_link" href="https://work.code-strategy.app/work/laravel/product/detail/14">
            <div class="product_list_div">
              <div class="product_upper">
                <img src="https://work.code-strategy.app/img/laravel_shopping/clothing/suit.jpg" class="product_img">
              </div>
              <div class="product_bottom">
                <span class="product_name">a</span>&nbsp;&nbsp;
                <span class="product_price">¥1</span>
              </div>
            </div>
          </a>
        </div>
              <div class="triple_div_child" style="">
          <a class="product_link" href="https://work.code-strategy.app/work/laravel/product/detail/15">
            <div class="product_list_div">
              <div class="product_upper">
                <img src="https://work.code-strategy.app/img/laravel_shopping/clothing/suit.jpg" class="product_img">
              </div>
              <div class="product_bottom">
                <span class="product_name">b</span>&nbsp;&nbsp;
                <span class="product_price">¥1</span>
              </div>
            </div>
          </a>
        </div>
              <div class="triple_div_child" style="">
          <a class="product_link" href="https://work.code-strategy.app/work/laravel/product/detail/16">
            <div class="product_list_div">
              <div class="product_upper">
                <img src="https://work.code-strategy.app/img/laravel_shopping/clothing/suit.jpg" class="product_img">
              </div>
              <div class="product_bottom">
                <span class="product_name">aaaa</span>&nbsp;&nbsp;
                <span class="product_price">¥1,222</span>
              </div>
            </div>
          </a>
        </div>
          </div>
      <div class="triple_div_parent">
              <div class="triple_div_child" style="">
          <a class="product_link" href="https://work.code-strategy.app/work/laravel/product/detail/17">
            <div class="product_list_div">
              <div class="product_upper">
                <img src="https://work.code-strategy.app/img/laravel_shopping/clothing/suit.jpg" class="product_img">
              </div>
              <div class="product_bottom">
                <span class="product_name">ああああ…</span>&nbsp;&nbsp;
                <span class="product_price">¥19,385</span>
              </div>
            </div>
          </a>
        </div>
              <div class="triple_div_child" style="">
          <a class="product_link" href="https://work.code-strategy.app/work/laravel/product/detail/24">
            <div class="product_list_div">
              <div class="product_upper">
                <img src="https://work.code-strategy.app/img/laravel_shopping/clothing/suit.jpg" class="product_img">
              </div>
              <div class="product_bottom">
                <span class="product_name">あ</span>&nbsp;&nbsp;
                <span class="product_price">¥1</span>
              </div>
            </div>
          </a>
        </div>
              <div class="triple_div_child" style="">
          <a class="product_link" href="https://work.code-strategy.app/work/laravel/product/detail/25">
            <div class="product_list_div">
              <div class="product_upper">
                <img src="https://work.code-strategy.app/img/laravel_shopping/clothing/suit.jpg" class="product_img">
              </div>
              <div class="product_bottom">
                <span class="product_name">q</span>&nbsp;&nbsp;
                <span class="product_price">¥122,222,222</span>
              </div>
            </div>
          </a>
        </div>
          </div>
      <div class="triple_div_parent">
              <div class="triple_div_child" style="">
          <a class="product_link" href="https://work.code-strategy.app/work/laravel/product/detail/26">
            <div class="product_list_div">
              <div class="product_upper">
                <img src="https://work.code-strategy.app/img/laravel_shopping/clothing/suit.jpg" class="product_img">
              </div>
              <div class="product_bottom">
                <span class="product_name">a</span>&nbsp;&nbsp;
                <span class="product_price">¥11,000</span>
              </div>
            </div>
          </a>
        </div>
              <div class="triple_div_child" style="">
          <a class="product_link" href="https://work.code-strategy.app/work/laravel/product/detail/27">
            <div class="product_list_div">
              <div class="product_upper">
                <img src="https://work.code-strategy.app/img/laravel_shopping/books/book.jpg" class="product_img">
              </div>
              <div class="product_bottom">
                <span class="product_name">あ</span>&nbsp;&nbsp;
                <span class="product_price">¥2</span>
              </div>
            </div>
          </a>
        </div>
          </div>
        </div>
      <div id="favorite_content">
        お気に入り機能はログインするとご利用できます。
      </div>
      <div id="category_content">
        <div class="triple_div_parent">
              <div class="triple_div_child">
          <a class="product_link" href="https://work.code-strategy.app/work/laravel/product/category/1">
            <div class="product_upper">
              <div class="img_space"></div>
              <img src="https://work.code-strategy.app/img/laravel_shopping/category/fashion.jpg" class="product_img">
              <div class="img_space"></div>
            </div>
            <div class="product_bottom">
              <div class="img_space"></div>
                <span>ファッション</span>&nbsp;&nbsp;
              <div class="img_space"></div>
            </div>
          </a>
        </div>
              <div class="triple_div_child">
          <a class="product_link" href="https://work.code-strategy.app/work/laravel/product/category/2">
            <div class="product_upper">
              <div class="img_space"></div>
              <img src="https://work.code-strategy.app/img/laravel_shopping/category/toys.jpg" class="product_img">
              <div class="img_space"></div>
            </div>
            <div class="product_bottom">
              <div class="img_space"></div>
                <span>ホビー</span>&nbsp;&nbsp;
              <div class="img_space"></div>
            </div>
          </a>
        </div>
              <div class="triple_div_child">
          <a class="product_link" href="https://work.code-strategy.app/work/laravel/product/category/3">
            <div class="product_upper">
              <div class="img_space"></div>
              <img src="https://work.code-strategy.app/img/laravel_shopping/category/books.jpg" class="product_img">
              <div class="img_space"></div>
            </div>
            <div class="product_bottom">
              <div class="img_space"></div>
                <span>書籍</span>&nbsp;&nbsp;
              <div class="img_space"></div>
            </div>
          </a>
        </div>
          </div>
        </div>
    </div>
    <script type="text/javascript" src="top.js"></script>
 </body>
</html>