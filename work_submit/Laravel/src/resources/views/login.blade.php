<?php

?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ログイン</title>
    <link rel="stylesheet" href="{{ asset('/css/login.css') }}">

</head>

<body>
    <div id="container">
        <p class="title">ログイン</p>
        @if (session('message'))
        <p style="color: red;">{{ session('message') }}</p>
        @endif
        <form method="post" action="{{ route('login.exec') }}">
            @csrf
            <label class="input_label" for="email">メールアドレス</label>
            <br>
            <input class="text_input" style="margin-bottom: 20px;" id="email" type="email" name="email" value="{{ old('email') }}" required>
            <br>
            <label class="input_label" for="password">パスワード</label>
            <br>
            <input class="text_input" id="password" type="password" name="password" required>
            <br>
            <input class="submit_btn" type="submit" value="ログイン">
        </form>
        <a class="regist_link" href="{{ route('register.input') }}">会員登録がまだの方はコチラ</a>
    </div>
</body>

</html>