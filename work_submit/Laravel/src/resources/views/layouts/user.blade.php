<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>@yield('title','No Name')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}?v={{ time() }}">
    @yield('css')
</head>

<body>
    @include('user.common.header')
    <div id="container">
        @yield('content')
    </div>
    @yield('scripts')
</body>

</html>