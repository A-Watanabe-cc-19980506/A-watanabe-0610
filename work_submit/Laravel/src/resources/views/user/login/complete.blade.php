<?php
session_start();


?>
<html>

<head>
    <title>登録情報確認</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <h2 class="title">ユーザー登録が完了しました。</h2>
    <div class="registration_form">
        <button class="submit_registration" type="button" onclick="location.href=' {{ route('user.top') }}'">トップへ戻る</button>
    </div>
    <div class="registration_form">
        <button class="back_registration" type="button" onclick="location.href='{{ route('login') }}' ">ログイン</button>
    </div>
</body>

</html>