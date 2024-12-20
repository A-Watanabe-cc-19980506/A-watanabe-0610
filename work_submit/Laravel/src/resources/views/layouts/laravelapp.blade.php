<html>
  <head>
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/laravel.css') }}">
    @yield('css')
  </head>
    <body>
        <header class="top_area" @yield('header_style')>
            <div class="header_list" @yield('header_list_style')>
                    <div class="start_section">
                        <a href="{{ route('laravel.index') }}"><img src="{{ asset('png/logo.png') }}" alt="ロゴ画像" class="logo"></a>
                    </div>
                    <div class="center_section">
                    </div>
                    <div class="end_section">
                        <ul class="header_ul">
                            <li class="li_a"><a class="li_a" href="{{ route('laravel.showNotificationList') }}">お知らせ</a></li>
                            @yield('header')
                        </ul>
                    </div>
            </div>
            @yield('products_tab_list')
        </header>
        @yield('index')    
        @yield('product_detail')
        @yield('category')
        @yield('js')        
    </body>
</html>