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
                <?php for($i = 0; $i < count($productInfo['id']); $i++): 
                    $id = $productInfo['id'][$i];?>
                    <div class="triple_div_parent">
                        <div class="triple_div_child">
                            <a class="product_link" href="{{ route('products.show',['id' => $productInfo['id'][$i]])}}">
                                <div class="product_list_div">
                                    <div class="product_upper">
                                        <img src="{{asset('storage/img/category/'.$productInfo['image'][$i])}}" class="product_img">
                                    </div>
                                    <div class="product_bottom">
                                        <span class="product_name">
                                            <?php 
                                                if(mb_strlen($productInfo['name'][$i],'UTF-8') > 7){
                                                    $title = mb_substr($productInfo['name'][$i],0,7);
                                                    echo $title.'…' ;
                                                }else{
                                                    echo $productInfo['name'][$i];}
                                            ?>
                                        </span>
                                        <span class="product_price">&yen;<?php echo number_format($productInfo['price'][$i]) ?></span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                <?php endfor;?>
                <?php for($i = 0; $i < 3-count($productInfo['id'])%3; $i++): ?>
                    <div class="triple_div_parent">
                        <div class="triple_div_child">
                        </div>
                    </div>
                <?php endfor;?>
            </div>
            <!-- お気に入り -->
            <div id="favorite_content">
                <?php
                    if(Auth::check() && count($favorite)==0){
                        echo 'お気に入り登録されている商品はありません。';
                    }
                ?>
                <?php 
                    if (Auth::check()) {
                        for($i = 0; $i < count($favorite); $i++): {?>
                                <div class="triple_div_parent">
                                    <div class="triple_div_child" style="">
                                        <a class="product_link" href="{{ route('products.show',['id' => $productInfo['id'][$i]])}}">
                                            <div class="product_list_div">
                                                <div class="product_upper">
                                                    <img src="{{asset('storage/img/category/'.$productInfo['image'][$i])}}" class="product_img">
                                                </div>
                                                <div class="product_bottom">
                                                    <span class="product_name">
                                                    <?php 
                                                        if(mb_strlen($productInfo['name'][$i],'UTF-8') > 7){
                                                            $title = mb_substr($productInfo['name'][$i],0,7);
                                                            echo $title.'…' ;
                                                        }else{
                                                            echo  $productInfo['name'][$i];}
                                                    ?>
                                                    </span>
                                                    <span class="product_price">&yen;<?php echo number_format($productInfo['price'][$i]) ?></span>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            <?php 
                            }
                        endfor;
                        ?>
                        <?php if(count($favorite)%3 == 0){
                        }else{
                            for($i = 0; $i < 3-count($favorite)%3; $i++): ?>
                                <div class="triple_div_parent">
                                    <div class="triple_div_child">
                                    </div>
                                </div>
                        <?php  
                            endfor;
                        }
                ?>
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
            ?>
            <div id="category_content">
                <?php for($i = 0; $i < count($category); $i++): ?>
                    <div class="category_child">
                        <a class="product_link" href=" {{route('category.products',['id' => $category[$i]['id']])}}">
                            <div class="product_upper">
                                <div class="img_space"></div>
                                    <img src="{{asset('storage/img/category/'.$category[$i]['category_img_path'])}}" class="product_img">
                                <div class="img_space"></div>
                            </div>
                            <div class="product_bottom">
                                <div class="img_space"></div>
                                    <span><?php echo $category[$i]['category'] ?></span>&nbsp;&nbsp;
                                <div class="img_space"></div>
                            </div>
                        </a>
                    </div>
                <?php endfor;?>
                <?php if(count($category)%3 == 0){
                        }else{
                            for($i = 0; $i < 3-count($category)%3; $i++): ?>
                                <div class="triple_div_parent">
                                    <div class="triple_div_child">
                                    </div>
                                </div>
                        <?php  
                            endfor;
                        }
                ?>
            </div>
        <script src="{{ asset('/js/users.js') }}"></script>
    </body>
</html>