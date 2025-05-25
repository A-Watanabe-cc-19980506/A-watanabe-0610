<html>
  <head>
    <title>No Name</title>
    <link rel="stylesheet" href="{{ asset('css/users.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <header class="top_area">
        <div class="header_list">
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
            <?php for($i = 0; $i < count($Product_info['id_data']); $i++): 
                $id = $Product_info['id_data'][$i]?>
                <div class="triple_div_parent">
                    <div class="triple_div_child">
                        <a class="product_link" href="{{ route('product_info',"id=$id")}}">
                            <div class="product_list_div">
                                <div class="product_upper">
                                    <img src="{{asset('storage/img/category/'.$Product_info['image_data'][$i])}}" class="product_img">
                                </div>
                                <div class="product_bottom">
                                    <span class="product_name">
                                        <?php 
                                            if(mb_strlen($Product_info['name_data'][$i],'UTF-8') > 7){
                                                $title = mb_substr($Product_info['name_data'][$i],0,7);
                                                echo $title.'…' ;
                                            }else{
                                                echo $Product_info['name_data'][$i] ;}
                                        ?>
                                    </span>
                                    <span class="product_price">&yen;<?php echo number_format($Product_info['price_data'][$i]) ?></span>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            <?php endfor;?>
            <?php for($i = 0; $i < 3-count($Product_info['id_data'])%3; $i++): ?>
                <div class="triple_div_parent">
                    <div class="triple_div_child">
                    </div>
                </div>
            <?php endfor;?>
        </div>
      <!-- お気に入り -->
        <div id="favorite_content">
            <?php 
                if (Auth::id() != NULL && Auth::user()->role == 1 || Auth::id() != NULL && Auth::user()->role == 0) {
                    for($i = 0; $i < count($Product_info['id_data']); $i++): 
                        if(in_array($Product_info['id_data'][$i],$favorite)){?>
                            <div class="triple_div_parent">
                                <div class="triple_div_child" style="">
                                    <a class="product_link" href="{{ route('product_info',"id=$i")}}">
                                        <div class="product_list_div">
                                            <div class="product_upper">
                                                <img src="{{asset('storage/img/category/'.$Product_info['image_data'][$i])}}" class="product_img">
                                            </div>
                                            <div class="product_bottom">
                                                <span class="product_name">
                                                <?php 
                                                    if(mb_strlen($Product_info['name_data'][$i],'UTF-8') > 7){
                                                        $title = mb_substr($Product_info['name_data'][$i],0,7);
                                                        echo $title.'…' ;
                                                    }else{
                                                        echo  $Product_info['name_data'][$i];}
                                                ?>
                                                </span>
                                                <span class="product_price">&yen;<?php echo number_format($Product_info['price_data'][$i]) ?></span>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        <?php 
                        }
                    endfor;
                    ?>
                    <?php for($i = 0; $i < 3-count($Product_info['id_data'])%3; $i++): ?>
                        <div class="triple_div_parent">
                            <div class="triple_div_child">
                            </div>
                        </div>
                    <?php endfor;?>
            <?php
                }else{
                    echo 'お気に入り機能はログインするとご利用できます。';
                }
            ?>
        </div>
      <!-- カテゴリ -->
        <div id="category_content">
            <div class="category">
                <div class="category_child">
                    <a class="product_link" href="{{ route('fashion')}}">
                        <div class="product_upper">
                            <div class="img_space"></div>
                                <img src="{{asset('/img/category/fashion.jpg')}}" class="product_img">
                            <div class="img_space"></div>
                        </div>
                        <div class="product_bottom">
                            <div class="img_space"></div>
                                <span>ファッション</span>&nbsp;&nbsp;
                            <div class="img_space"></div>
                        </div>
                    </a>
                </div>
                <div class="category_child">
                <a class="product_link" href="{{ route('hobby')}}">
                    <div class="product_upper">
                        <div class="img_space"></div>
                            <img src="{{asset('/img/category/toys.jpg')}}" class="product_img">
                        <div class="img_space"></div>
                    </div>
                    <div class="product_bottom">
                        <div class="img_space"></div>
                            <span>ホビー</span>&nbsp;&nbsp;
                        <div class="img_space"></div>
                    </div>
                </a>
            </div>
            <div class="category_child">
                <a class="product_link" href="{{ route('book')}}">
                    <div class="product_upper">
                        <div class="img_space"></div>
                            <img src="{{asset('/img/category/books.jpg')}}" class="product_img">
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
    <script src="{{ asset('/js/users.js') }}"></script>
  </body>
</html>