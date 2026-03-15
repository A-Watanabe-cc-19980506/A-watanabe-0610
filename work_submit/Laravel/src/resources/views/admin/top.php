<html>
  <head>
    <title>No Name</title>
    <link rel="stylesheet" href="{{ asset('css/top.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <header class="top_area">
      <div class="header_list">
        <div class="start-section">
          <a href="{{ route('admin.top') }}"><img src="https://work.code-strategy.app/img/laravel_shopping/logo.png" alt="ロゴ画像" class="logo"></a>
        </div>
        <div class="center-section">
        </div>
        <div class="end-section">
          <ul class="header_ul">
             <li class="header_li"><a class="li_a" href="/notification_list">お知らせ</a></li>
             <li class="header_li"><a class="li_a" href="/admin">管理画面</a></li>
              <li class="header_li"><a class="li_a" href="{{ route('guest.top') }}">ログアウト</a></li>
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
      <!-- 一覧 -->
      <div id="list_content">
        <div class="triple_div_parent">
              <div class="triple_div_child" style="">
          <a class="product_link" href="https://work.code-strategy.app/work/laravel/product/detail/1">
            <div class="product_list_div">
              <div class="product_upper">
                <img src="https://work.code-strategy.app/img/laravel_shopping/clothing/suit.jpg" class="product_img">
              </div>
              <div class="product_bottom">
                <span class="product_name">aaaaaaaaa…</span>&nbsp;&nbsp;
                <span class="product_price">&yen;122</span>
              </div>
            </div>
          </a>
        </div>
              <div class="triple_div_child" style="">
          <a class="product_link" href="https://work.code-strategy.app/work/laravel/product/detail/2">
            <div class="product_list_div">
              <div class="product_upper">
                <img src="https://work.code-strategy.app/img/laravel_shopping/toys/marbles.jpg" class="product_img">
              </div>
              <div class="product_bottom">
                <span class="product_name">1</span>&nbsp;&nbsp;
                <span class="product_price">&yen;12</span>
              </div>
            </div>
          </a>
        </div>
              <div class="triple_div_child" style="">
          <a class="product_link" href="https://work.code-strategy.app/work/laravel/product/detail/3">
            <div class="product_list_div">
              <div class="product_upper">
                <img src="https://work.code-strategy.app/img/laravel_shopping/books/book.jpg" class="product_img">
              </div>
              <div class="product_bottom">
                <span class="product_name">aaaa</span>&nbsp;&nbsp;
                <span class="product_price">&yen;1,222</span>
              </div>
            </div>
          </a>
        </div>
          </div>
      <div class="triple_div_parent">
              <div class="triple_div_child" style="">
          <a class="product_link" href="https://work.code-strategy.app/work/laravel/product/detail/4">
            <div class="product_list_div">
              <div class="product_upper">
                <img src="https://work.code-strategy.app/img/laravel_shopping/books/book.jpg" class="product_img">
              </div>
              <div class="product_bottom">
                <span class="product_name">aaaa</span>&nbsp;&nbsp;
                <span class="product_price">&yen;12,222,222</span>
              </div>
            </div>
          </a>
        </div>
          </div>
        </div>
      <!-- お気に入り -->
      <div id="favorite_content">
        お気に入り機能はログインするとご利用できます。
      </div>
      <!-- カテゴリ -->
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
    <script type="text/javascript" src="https://work.code-strategy.app/JS/laravel/top.js"></script>
  </body>
</html>