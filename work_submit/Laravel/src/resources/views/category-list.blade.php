<html>
    <head>
        <title>No Name</title>
        <link rel="stylesheet" href="{{ asset('/css/category-list.css') }}">
    </head>
    <body>
        <div class="top-area">
            <div class="header-logo">
                <a href="{{route('top')}}"><img src="{{asset('/img/Logo.jpg')}}" alt="NoName"></a>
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
        <div class="container">
            <h1>{{$category['name']}}</h1>
            <div class="category-item">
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
    </body>
</html>