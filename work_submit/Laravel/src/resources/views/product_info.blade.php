<html>
    <head>
        <title><?php echo $product_data['name'] ?></title>
        <!-- ajax用にjQuery読み込み -->
        <script src="https://code.jquery.com/jquery-3.6.1.min.js"></script>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="stylesheet" href="{{ asset('css/product_info.css') }}">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    </head>
    <body>
        <header class="top_area" style="height: 3rem;">
          <div class="header_list" style="padding-top: 8px;">
            <div class="start-section">
              <a href="{{ route('users')}}"><img src="{{asset('/img/category/No_Name.png')}}" alt="ロゴ画像" class="logo"></a>
            </div>
            <div class="center-section">
            </div>
            <div class="end-section">
                <ul class="header_ul">
                    <li class="header_li"><a class="li_a" href="{{route('announcement_list')}}">お知らせ</a></li>
                    <li class="header_li">
                      <a class="li_a" href="{{ route('logout')}}">
                        <?php
                            if (Auth::id() != NULL && Auth::user()->role == 1 || Auth::id() != NULL && Auth::user()->role == 0) {
                                echo 'ログアウト';
                            }else{
                                echo 'ログイン';
                            }
                        ?>
                      </a>
                    </li>
                    <li class="header_li">
                        <a class="li_a" href="{{ route('filter')}}">
                          <?php
                              if (Auth::id() != NULL && Auth::user()->role == 1) {
                                  echo '管理画面';
                              }else{
                                  echo '会員登録';
                              }
                          ?>
                        </a>
                    </li>
                </ul>  
            </div>
          </div>
        </header>
        <div id="container">
          <div class="product_div">
            <div class="left_div">
              <img class="detail_image" src="{{asset('storage/img/category/'.$product_data['image_path'])}}">
            </div>
            <div class="right_div">
              <p class="product_name"><?php echo $product_data['name'] ?></p>
              <?php if(Auth::id() != NULL && Auth::user()->role == 1 || Auth::id() != NULL && Auth::user()->role == 0){?>
                <span class="material-symbols-outlined fav_on" id="fav_icon">favorite</span>
              <?php }?>
                <p><span class="price">&yen;<?php echo $product_data['price'] ?></span>(税込)</p>
              <div class="note">
                <p><strong>注意事項</strong></p>
                <p>発送にはご注文から最長で1週間かかります。</p>
                <p>お住いの地域によっては、発送からご到着まで最長3日間かかります。</p>
                <p>離島への配送は、別途料金をいただく場合がございます。</p>
              </div>
              <div class="buy_btn">
    	        <a href="" <?php 
              if(!(Auth::id() != NULL && Auth::user()->role == 1 || Auth::id() != NULL && Auth::user()->role == 0)){ ?>
                onclick="return alert('購入するにはログインが必要です。')"
              <?php }?>>購入に進む</a>
              </div>
            </div>
          </div>
        </div>
        <span hidden id="hidden_product_id" data-product-id="<?php echo $product_data['id'] ?>"></span>
        <span hidden id="hidden_user_id" data-user-id=""></span>
        <script src="{{ asset('/js/favorite.js') }}"></script>
        <script>
          const elementHeight = document.querySelector('.top_area').offsetHeight;
          const container = document.getElementById("container");
          container.style.height = 'calc(100% - ' + elementHeight + 'px)';
        </script>
        <?php if($favorite['toggle'] != NULL && $favorite['toggle'] == 'true'){?>
          <script>
            fav_change();
          </script>
        <?php }?>
    </body>
</html>