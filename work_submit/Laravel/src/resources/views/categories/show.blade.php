<html>
    <head>
        <title>No Name</title>
        <link rel="stylesheet" href="{{ asset('css/home.css') }}">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <header class="top_area" style="height: 3rem;">
            <div class="header_list" style="padding-top: 8px;">
                <div class="start-section">
                    <a href="{{ route('home') }}">
                        <img src="{{ asset('img/logo.png') }}" alt="ロゴ画像" class="logo">
                    </a>
                </div>
                <div class="center-section"> </div>
                <div class="end-section">
                    <ul class="header_ul">
                        <li class="header_li">
                            <a class="li_a" href="{{ route('notifications.list') }}">お知らせ</a>
                        </li>
                        @guest
                            <li class="header_li">
                                <a class="li_a" href="{{ route('login') }}">ログイン</a>
                            </li>
                            <li class="header_li">
                                <a class="li_a" href="{{ route('sign-up.showSignupForm') }}">会員登録</a>
                            </li>
                        @endguest

                        @auth
                            @if(Auth::user()->role === \App\Models\User::ROLE_ADMIN)
                                <li class="header_li">
                                    <a class="li_a" href="{{ url('/admin') }}">管理画面</a>
                                </li>
                            @endif
                            <li class="header_li">
                                <a class="li_a" href="{{ route('logout') }}"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">ログアウト</a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                    @csrf
                                </form>
                            </li>
                        @endauth
                    </ul>  
                </div>
            </div>
        </header>
        <div id="container">
            <h1 style="text-align:center;">{{ $category->category }}</h1>
            <div class="triple_div_parent">
                @foreach ($category->products as $product)
                <div class="triple_div_child">
                    <a class="product_link" href="{{ route('products.show', $product->id) }}">
                        <div class="product_upper">
                            <div class="img_space"></div>
                            <img src="{{ asset('storage/' . $product->image_path) }}" class="product_img">
                            <div class="img_space"></div>
                        </div>
                        <div class="product_bottom">
                            <div class="img_space"></div>
                            <span class="product_name">{{ $product->name }}</span>&nbsp;&nbsp;
                            <span class="product_price">&yen;{{ $product->taxed_price }}</span>
                            <div class="img_space"></div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </body>
</html>