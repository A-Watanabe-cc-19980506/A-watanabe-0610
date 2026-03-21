<html>
    <head>
        <title>No Name</title>
        <link rel="stylesheet" href="{{asset('css/user.css')}}">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
     @include('layouts.header')
        <div id=container>
            <!--一覧-->
            <div id="list_content">
                <div class="triple_div_parent">
                    <div class="triple_div_child" style>
                        <a class="product_link" href="#">
                            <div class="product_list_div">
                                <div class="product_upper">
                                    <img src="{{asset('img/category/fashion.jpg')}}" class="product_img">
                                </div>
                                <div class="product_bottom">
                                    <span class="product_name">test1</span>
                                    <span class="product_price">¥1,000</span>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
                <!-- お気に入り -->
                <div id="favorite_content">お気に入り機能はログインするとご利用できます。</div>
                <!-- カテゴリ -->
                <div class="category_content">
                    <div class="triple_div_parent">
                        <div class="triple_div_child">
                            <a class="product_link" href="#">
                                <div class="product_upper">
                                    <div class="img_space"></div>
                                    <img src="{{asset('img/category/toys.png')}}" class="product_img">
                                    <div class="img_space"></div>
                                </div>
                                <div class="product_bottom">
                                    <div class="img_space"></div>
                                    <span>ファッション</span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                <script type="text/javascript" src="{{asset('js/user.js')}}"></script>
            </div>
        </div>
    </body>
</html>

