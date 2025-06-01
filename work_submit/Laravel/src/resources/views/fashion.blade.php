<html>
    <head>
        <title>No Name</title>
        <link rel="stylesheet" href="{{ asset('css/category.css') }}">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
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
        <h1 style="text-align:center;">ファッション</h1>
        <div id="container">
            <?php for($i = 0; $i < count($Product_info['id_data']); $i++): 
                $id = $Product_info['id_data'][$i]['id'];?>
                <div class="triple_div_parent">
                    <div class="triple_div_child">
                        <a class="product_link" href="{{ route('product_info',"id=$id")}}">
                            <div class="product_upper">
                                <div class="img_space"></div>
                                <img src="{{asset('storage/img/category/'.$Product_info['image_data'][$i]['image_path'])}}" class="product_img">
                                <div class="img_space"></div>
                            </div>
                            <div class="product_bottom">
                                <div class="img_space"></div>
                                    <span>
                                        <?php 
                                            if(mb_strlen($Product_info['name_data'][$i]['name'],'UTF-8') > 7){
                                                $title = mb_substr($Product_info['name_data'][$i]['name'],0,7);
                                                echo $title.'…' ;
                                            }else{
                                                echo  $Product_info['name_data'][$i]['name'];}
                                        ?>
                                    </span>&nbsp;&nbsp;
                                    <span class="product_price">&yen;<?php echo $Product_info['price_data'][$i]; ?></span>
                                <div class="img_space"></div>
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
    </body>
</html>
