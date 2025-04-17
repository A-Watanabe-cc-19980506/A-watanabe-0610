<html>
    <head>
        <meta charset="UTF-8">
        <title>No Name</title>
        <link rel="stylesheet" href="{{asset('/css/top.css')}}">

    </head>
    <body>
        <div class="header">
            <div class="top-area">
                <div class="header-logo">
                    <a href="#"><img src="{{asset('/img/Logo.jpg')}}" alt="NoName"></a>
                </div>
                <ul class="header-list">
                    <li class="list-item"><a href="{{route('notice')}}">お知らせ</a></li>
                    @guest
                        <li class="list-item"><a href="{{route('login')}}">ログイン</a></li>
                        <li class="list-item"><a href="{{route('registration')}}">会員登録</a></li>
                    @endguest
                    @auth
                    @php $user = Auth::user(); @endphp
                        @if($user->role === 1)
                        <li class="list-item"><a href="{{route('admin.index')}}">管理画面</a></li>
                        <li class="list-item"><a href="{{route('logout')}}">ログアウト</a></li>
                        @else
                        <li class="list-item"><a href="{{route('logout')}}">ログアウト</a></li>
                        @endif
                    @endauth
                </ul>
            </div>
            <div class="product-switch">
                <label id="list" class="tab-item" ><input class="tab-check"  type="radio" name="tab-list" >一覧</label>
                <label id="favorite" class="tab-item"><input class="tab-check"  type="radio" name="tab-list">お気に入り</label>                
                <label id="category" class="tab-item"><input class="tab-check"  type="radio" name="tab-list">カテゴリ別</label>
            </div>
        </div>
        </header>
        <div class="tab-area">
            <div id="list-tab">
                <div class="content">
               
                    @foreach($product as $product)
                    <div class="content-item">
                        <a class="product-item" href="{{route('product.detail',$product['id'])}}">
                       
                            <div class="product-top">
                                <img src= "{{ asset('storage/' . $product['image_path'])}}" alt="{{$product['name']}}" class="img">
                            </div>
                            <div class="product-bottom">
                                <p class="product-name">{{Str::limit($product->name, 8, '...') }}</p>
                                <p class="product-price">￥{{$product['price']}}</p>
                            </div>
                       
                        </a>
                    </div>
                    @endforeach
                    
                </div>
            </div>
            <div id="favorite-tab">
                @guest
                <p>お気に入り機能はログインをするとご利用いただけます。</p>
                @endguest
                @auth
                    @if($favoriteList->isEmpty())
                        <p>お気に入り登録されている商品はありません。</p>
                    @else
                        <div class="content">
                        @foreach($favoriteList as $favorite)
                        <div class="content-item">
                            <a class="product-item" href="{{route('product.detail',$favorite->id)}}">
                                <div class="product-top">
                                    <img src= "{{ asset('storage/' . $favorite->image_path)}}" alt="{{$favorite->name}}" class="img">
                                </div>
                                <div class="product-bottom">
                                    <p class="product-name">{{Str::limit($favorite->name, 8, '...') }}</p>
                                    <p class="product-price">￥{{$favorite->price}}</p>
                                </div>
                            </a>
                        </div>
                        @endforeach
                    @endif
                </div>
                @endauth

            </div>
            <div id="category-tab">
                <div class="content">
                    @foreach($category as $category)
                    <div class="content-item">
                        <a class="product-item" href="{{ route('category.list', $category['id']) }}">
                            <div class="product-top">
                                <img src="{{ asset($category['category_img_path']) }}" alt="{{$category['name']}}" class="img">
                            </div>
                            <div class="product-bottom">
                                <p class="category-name">{{$category['name']}}</p>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>

            </div>
        </div>
        <script src="{{asset('/JS/top.js')}}"></script>
    </body>
</html>