<!DOCTYPE html>
<html lang="ja">

<head>
  <title>No Name</title>
  <link rel="stylesheet" href="{{ asset('css/home.css')}}?v={{ time() }}">
  <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
  <header class="top_area">
    <div class="header_list">
      <div class="start-section">
        <a href="{{route('home')}}"><img src="img/logo.png" alt="ロゴ画像" class="logo"></a>
      </div>
      <div class="center-section">
      </div>
      <div class="end-section">
        <ul class="header_ul">
          <li class="header_li">
            <a class="li_a" href="">お知らせ</a>
          </li>
          @if(auth()->check())
          <li class="header_li"><a class="li_a" href="{{route('logout')}}">ログアウト</a></li>
          @else
          <li class="header_li"><a class="li_a" href="{{ route('login')}}">ログイン</a></li>
          <li class="header_li"><a class="li_a" href="{{route('register')}}">会員登録</a></li>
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
    <!-- 一覧 -->
    <div id="list_content">
      <div class="triple_div_parent">
        <div class="triple_div_child" style="">
          <a class="product_link" href="">
            <div class="product_list_div">
              <div class="product_upper">
                <img src="" class="product_img">
              </div>
              <div class="product_bottom">
                <span class="product_name">a</span>&nbsp;&nbsp;
                <span class="product_price">¥1</span>
              </div>
            </div>
          </a>
        </div>
        <div class="triple_div_child" style="">
          <a class="product_link" href="">
            <div class="product_list_div">
              <div class="product_upper">
                <img src="" class="product_img">
              </div>
              <div class="product_bottom">
                <span class="product_name">l</span>&nbsp;&nbsp;
                <span class="product_price">¥1</span>
              </div>
            </div>
          </a>
        </div>
        <div class="triple_div_child" style="">
          <a class="product_link" href="">
            <div class="product_list_div">
              <div class="product_upper">
                <img src="" class="product_img">
              </div>
              <div class="product_bottom">
                <span class="product_name">あああ</span>&nbsp;&nbsp;
                <span class="product_price">¥122,222,222</span>
              </div>
            </div>
          </a>
        </div>
      </div>
      <div class="triple_div_parent">
        <div class="triple_div_child" style="">
          <a class="product_link" href="">
            <div class="product_list_div">
              <div class="product_upper">
                <img src="" class="product_img">
              </div>
              <div class="product_bottom">
                <span class="product_name">book</span>&nbsp;&nbsp;
                <span class="product_price">¥343</span>
              </div>
            </div>
          </a>
        </div>
        <div class="triple_div_child" style="">
          <a class="product_link" href="">
            <div class="product_list_div">
              <div class="product_upper">
                <img src="" class="product_img">
              </div>
              <div class="product_bottom">
                <span class="product_name">ああああ…</span>&nbsp;&nbsp;
                <span class="product_price">¥1</span>
              </div>
            </div>
          </a>
        </div>
        <div class="triple_div_child" style="">
          <a class="product_link" href="">
            <div class="product_list_div">
              <div class="product_upper">
                <img src="" class="product_img">
              </div>
              <div class="product_bottom">
                <span class="product_name">100円</span>&nbsp;&nbsp;
                <span class="product_price">¥110</span>
              </div>
            </div>
          </a>
        </div>
      </div>
      <div class="triple_div_parent">
        <div class="triple_div_child" style="">
          <a class="product_link" href="">
            <div class="product_list_div">
              <div class="product_upper">
                <img src="" class="product_img">
              </div>
              <div class="product_bottom">
                <span class="product_name">お箸</span>&nbsp;&nbsp;
                <span class="product_price">¥109</span>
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
        <!--カテゴリ・ファッション-->
        <div class="triple_div_child">
          <a class="product_link" href="">
            <div class="product_upper">
              <div class="img_space"></div>
              <img src="" class="product_img">
              <div class="img_space"></div>
            </div>
            <div class="product_bottom">
              <div class="img_space"></div>
              <span>ファッション</span>&nbsp;&nbsp;
              <div class="img_space"></div>
            </div>
          </a>
        </div>
        <!--カテゴリ・ホビー-->
        <div class="triple_div_child">
          <a class="product_link" href="">
            <div class="product_upper">
              <div class="img_space"></div>
              <img src="" class="product_img">
              <div class="img_space"></div>
            </div>
            <div class="product_bottom">
              <div class="img_space"></div>
              <span>ホビー</span>&nbsp;&nbsp;
              <div class="img_space"></div>
            </div>
          </a>
        </div>
        <!--カテゴリ・書籍-->
        <div class="triple_div_child">
          <a class="product_link" href="">
            <div class="product_upper">
              <div class="img_space"></div>
              <img src="" class="product_img">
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
  <script type="text/javascript" src="{{ asset('js/home.js')}}"></script>

</body>

</html>