<html>
  <head>
    <title>No Name</title>
    <link rel="stylesheet" href="{{ asset('css/users.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
    <body>
    @include('header')
        <div id="container">
            <!-- 一覧 -->
            <div id="list_content">
                <?php for($i = 0; $i < count($product_info['id']); $i++): 
                    $id = $product_info['id'][$i];?>
                    <div class="triple_div_parent">
                        <div class="triple_div_child">
                            <a class="product_link" href="{{ route('products.show',"id=$id")}}">
                                <div class="product_list_div">
                                    <div class="product_upper">
                                        <img src="{{asset('storage/img/category/'.$product_info['image'][$i])}}" class="product_img">
                                    </div>
                                    <div class="product_bottom">
                                        <span class="product_name">
                                            <?php 
                                                if(mb_strlen($product_info['name'][$i],'UTF-8') > 7){
                                                    $title = mb_substr($product_info['name'][$i],0,7);
                                                    echo $title.'…' ;
                                                }else{
                                                    echo $product_info['name'][$i] ;}
                                            ?>
                                        </span>
                                        <span class="product_price">&yen;<?php echo number_format($product_info['price'][$i]) ?></span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                <?php endfor;?>
                <?php for($i = 0; $i < 3-count($product_info['id'])%3; $i++): ?>
                    <div class="triple_div_parent">
                        <div class="triple_div_child">
                        </div>
                    </div>
                <?php endfor;?>
            </div>
            <!-- お気に入り -->
            <div id="favorite_content">
                <?php 
                    if (Auth::check()) {
                        for($i = 0; $i < count($favorite); $i++): {?>
                                <div class="triple_div_parent">
                                    <div class="triple_div_child" style="">
                                        <a class="product_link" href="{{ route('products.show',"id=$favorite[$i]")}}">
                                            <div class="product_list_div">
                                                <div class="product_upper">
                                                    <img src="{{asset('storage/img/category/'.$product_info['image'][$i])}}" class="product_img">
                                                </div>
                                                <div class="product_bottom">
                                                    <span class="product_name">
                                                    <?php 
                                                        if(mb_strlen($product_info['name'][$i],'UTF-8') > 7){
                                                            $title = mb_substr($product_info['name'][$i],0,7);
                                                            echo $title.'…' ;
                                                        }else{
                                                            echo  $product_info['name'][$i];}
                                                    ?>
                                                    </span>
                                                    <span class="product_price">&yen;<?php echo number_format($product_info['price'][$i]) ?></span>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            <?php 
                            }
                        endfor;
                        ?>
                        <?php for($i = 0; $i < 3-count($product_info['id'])%3; $i++): ?>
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
            <?php 
            use App\Models\Category;
            $category = Category::all()->toArray();
            dd($category);
            ?>
            <div id="category_content">
                <div class="category">
                    <div class="category_child">
                        <a class="product_link" href="">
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
                        <a class="product_link" href="">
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
                        <a class="product_link" href="">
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