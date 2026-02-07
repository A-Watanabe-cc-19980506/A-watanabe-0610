<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <title>
           @yield('title', 'No Name')
        </title>

        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="stylesheet" href="{{ asset('css/top.css') }}">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined">
        @stack('css')
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>
    <body>

        <div class="tab_wrapper">
            <header class="top_area">
                <div class="header_list">
                    <div class="start-section">
                        <a href="{{ route('user.index') }}" class="logo">ロゴ</a>
                    </div>

                    <div class="center-section"></div>

                    <div class="end-section">
                        @include('user.header')
                    </div>
                </div>

                @if(View::hasSection('tabs'))
                    <div class="products_tub_list">
                        @yield('tabs')
                    </div>
                @endif

            </header>

            <main>
                <div class="tab_contents">
                    @yield('content')
                </div>
            </main>
        </div>

        <script src="https://code.jquery.com/jquery-3.0.0.min.js"></script>
        <script src="{{ asset('js/favorite.js') }}"></script>
        <script src="{{ asset('js/tab.js') }}"></script>

    </body>
</html>
