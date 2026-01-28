<html>

<head>
    <title>No Name</title>
    <link rel="stylesheet" href="{{ asset('css/top.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <header class="top_area height">
        <div class="header_list padding-top">
            <div class="start-section">
                <a href="{{ route('top') }}">
                    <img src="https://work.code-strategy.app/img/laravel_shopping/logo.png" alt="ロゴ画像"
                        class="logo">
                </a>
            </div>

            <div class="center-section">
            </div>
            <div class="end-section">
                <ul class="header_ul">
                    <li class="header_li">
                        <a class="li_a" href="#">お知らせ</a>
                    </li>

                    @guest
                        <li class="header_li">
                            <a class="li_a" href="{{ route('login') }}">ログイン</a>
                        </li>

                        <li class="header_li">
                            <a class="li_a" href="{{ route('register.form') }}">会員登録</a>
                        </li>
                    @endguest

                    @if (Auth::check() && Auth::user()->role == \App\Models\User::ADMIN)
                        <li class="admin-menu">
                            <form method="post" action="{{ route('logout') }}" class="logout_form">
                                @csrf
                                <a class="li_a none" href="{{ route('admin.index') }}">管理画面</a>
                                </button>
                            </form>
                        </li>
                    @endif


                    @auth
                        <li class="header_li">
                            <form method="post" action="{{ route('logout') }}" class="logout_form">
                                @csrf
                                <button type="submit" class="li_a none">
                                    ログアウト
                                </button>
                            </form>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </header>
    <div id="container">
        <h1 class="text-align">{{ $category->category }}</h1>
        <div class="triple_div_parent">
            @foreach ($products as $product)
                <div class="triple_div_child">
                    <a class="product_link" href="{{ route('showDetail', $product->id) }}">
                        <div class="product_list_div">
                            <div class="product_upper">
                                <img src="{{ asset('storage/' . $product->image_path) }}" class="product_img">
                            </div>
                            <div class="product_bottom">
                                <span class="product_name overflow">{{ $product->name }}</span>&nbsp;&nbsp;
                                <span class="product_price">&yen;{{ $product->taxed_price }}</span>
                            </div>
                        </div>
                    </a>
                </div>
            
                
            @endforeach
        </div>
    </div>
</body>

</html>
