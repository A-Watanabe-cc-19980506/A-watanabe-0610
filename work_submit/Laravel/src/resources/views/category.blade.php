<html>
    <head>
        <title>No Name</title>
        <link rel="stylesheet" href="{{ asset('css/category.css') }}">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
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
                                <a class="li_a" href="{{route('admin.index')}}">管理画面</a>
                            </form>
                            <?}?>
                            <?php
                            switch (Auth::user()) {
                                case User::ADMIN:?>
                                    <a class="li_a" href="{{route('admin.index')}}">管理画面</a>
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
        <h1 style="text-align:center;"><?php echo $categoryInfo[0]['category'];?></h1>
        <div id="container">
            <?php for($i = 0; $i < count($categoryInfo); $i++):?>
                <div class="triple_div_parent">
                    <div class="triple_div_child">
                        <a class="product_link" href="{{ route('products.show',['id'=>$categoryInfo[$i]['id']])}}">
                            <div class="product_upper">
                                <div class="img_space"></div>
                                <img src="{{asset('storage/img/category/'.$categoryInfo[$i]['image_path'])}}" class="product_img">
                                <div class="img_space"></div>
                            </div>
                            <div class="product_bottom">
                                <div class="img_space"></div>
                                    <span>
                                        <?php 
                                            if(mb_strlen($categoryInfo[$i]['name'],'UTF-8') > 7){
                                                $title = mb_substr($categoryInfo[$i]['name'],0,7);
                                                echo $title.'…' ;
                                            }else{
                                                echo  $categoryInfo[$i]['name'];}
                                        ?>
                                    </span>&nbsp;&nbsp;
                                    <span class="product_price">&yen;<?php echo number_format($categoryInfo[$i]['price']); ?></span>
                                <div class="img_space"></div>
                            </div>
                        </a>
                    </div>
                </div>
            <?php endfor;?>
            <?php if(count($categoryInfo)%3 == 0){
                        }else{
                            for($i = 0; $i < 3-count($categoryInfo)%3; $i++): ?>
                                <div class="triple_div_parent">
                                    <div class="triple_div_child">
                                    </div>
                                </div>
                        <?php  
                            endfor;
                        }
            ?>
        </div>
    </body>
</html>
