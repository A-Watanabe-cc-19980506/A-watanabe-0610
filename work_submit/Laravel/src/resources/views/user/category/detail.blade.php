<html>
    <head>
        <link rel="stylesheet" href="{{ asset('css/top.css') }}">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>No Name</title>
    </head>
        <body>
        <header class="top_area" style="height: 3rem;">
            @auth
                @if(Auth::user()->role === 1)
                <div class="header_list" style="padding-top: 8px;">
                    <div class="start_section"><a href="{{ route('user.top') }}"><img src="{{ asset('img/logo/logo.jpg') }}" class="logo"></a></div>
                    <div class="center_section"></div>
                    <div class="end_section">
                        <ul class="header_ul">
                            <li class="header_link"><a class="link_text" href="{{ route('user.notification.list') }}">お知らせ</a></li>
                            <li class="header_link"><a class="link_text" href="{{ route('admin.top') }}">管理画面</a></li>
                            <li class="header_link">
                                <a class="link_text_logout" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    ログアウト
                                </a>
                                <form id="logout-form" action="{{ route('auth.logout') }}" method="POST" style="display: none;">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
                @else
                <div class="header_list" style="padding-top: 8px;">
                    <div class="start_section"><a href="{{ route('user.top') }}"><img src="{{ asset('img/logo/logo.jpg') }}" class="logo"></a></div>
                    <div class="center_section"></div>
                    <div class="end_section">
                        <ul class="header_ul">
                            <li class="header_link"><a class="link_text" href="{{ route('user.notification.list') }}">お知らせ</a></li>
                            <li class="header_link">
                                <a class="link_text_logout" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    ログアウト
                                </a>
                                <form id="logout-form" action="{{ route('auth.logout') }}" method="POST" style="display: none;">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
                @endif
            @endauth
            @guest
                <div class="header_list" style="padding-top: 8px;">
                    <div class="start_section"><a href="{{ route('user.top') }}"><img src="{{ asset('img/logo/logo.jpg') }}" class="logo"></a></div>
                    <div class="center_section"></div>
                    <div class="end_section">
                        <ul class="header_ul">
                            <li class="header_link"><a class="link_text" href="{{ route('user.notification.list') }}">お知らせ</a></li>
                            <li class="header_link"><a class="link_text" href="{{ route('auth.login') }}">ログイン</a></li>
                            <li class="header_link"><a class="link_text" href="{{ route('auth.register') }}">会員登録</a></li>
                        </ul>
                    </div>
                </div>
            @endguest
        </header>
        <div class="container">
            <h1 style="text-align:center;">{{ $category->category }}</h1>
            <div class="triple_div_parent">
                @foreach ($category->products as $product)
                    <div class="triple_div_child">
                        <a href="{{ route('user.product.detail',['id' => $product->id]) }}"  class="product_link">
                            <div class="category_list_div">
                                <div class="product_upper">
                                <img src="{{ asset('storage/' . $product->image_path) }}" class="product_img" alt="{{ $category->name }}">
                                    <div></div>
                                </div>
                                <div class="product_bottom">
                                        <span class="product_name">{{ Str::limit($product->name, 9,'…')}}</span>
                                        <span class="product_price">￥{{ number_format($product->taxed_price) }}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach    
            </div>
        </div>
    </body>
</html>
