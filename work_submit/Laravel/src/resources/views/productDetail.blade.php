<html>
    <head>
        <title><?php echo $productInfo['name'] ?></title>
        <!-- ajax用にjQuery読み込み -->
        <script src="https://code.jquery.com/jquery-3.6.1.min.js"></script>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="stylesheet" href="{{ asset('css/productDetail.css') }}">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    </head>
    <header class="top_area">
        <?php use App\Models\User;?>
        <div class="header_list">
            <div class="start-section">
                <a href="{{ route('index')}}"><img src="{{asset('/img/category/No_Name.png')}}" alt="ロゴ画像" class="logo"></a>
            </div>
            <div class="center-section"></div>
            <div class="end-section">
                <ul class="header_ul">
                    <li class="header_li">
                        <div class="notification">
                            <a class="li_a" href="{{route('notifications.index')}}">お知らせ</a>
                        </div>
                    </li>
                    <?php if (Auth::check()) { ?>
                        <form  class="li_a" action="{{ route('logout') }}" method="post" style="margin-top:1rem">
                            @csrf
                            <label for="logout">
                                <div class="logout">ログアウト</div>
                            </label>
                            <input type="submit" id="logout" hidden>
                        </form>
                    <?}else{?>
                      <div class="login">
                        <a class="li_a" href="{{route('login')}}">ログイン</a>
                      </div>
                    <?}?>
                    <li class="header_li">
                        <a class="li_a" href="{{route('register')}}">
                            <?php
                            if (Auth::user() != NULL && Auth::user()->role == User::ADMIN) { ?>
                                <div class="admin">
                                  <a class="li_a" href="{{route('admin.index')}}">管理画面</a>
                                </div>
                            </form>
                            <?}?>
                            <?php
                            switch (Auth::user()) {
                                case User::ADMIN:?>
                                  <div class="admin">
                                    <a class="li_a" href="{{route('admin.index')}}">管理画面</a>
                                  </div>
                            <?  case User::GUEST:?>
                                  <div class="regist">
                                    <a class="li_a" href="{{route('register')}}">会員登録</a>
                                  </div>
                            <?}?>
                        </a>
                    </li>
                </ul>  
            </div>
        </div>
    </header>
    <body>
      <div id="container">
        <div class="product_div">
          <div class="left_div">
            <img class="detail_image" src="{{asset('storage/img/category/'.$productInfo['image_path'])}}">
          </div>
          <div class="right_div">
            <p class="product_name"><?php echo $productInfo['name'] ?></p>
            <?php if(Auth::id() != NULL && Auth::user()->role == 1 || Auth::id() != NULL && Auth::user()->role == 0){?>
              <span class="material-symbols-outlined fav_on" id="fav_icon">favorite</span>
            <?php }?>
              <p><span class="price">&yen;<?php echo $productInfo['price'] ?></span>(税込)</p>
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
      <span hidden id="hidden_product_id" data-product-id="<?php echo $productInfo['id'] ?>"></span>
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