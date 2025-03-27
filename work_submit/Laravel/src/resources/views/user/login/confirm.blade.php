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
    <h2 class="title">以下の内容で登録します。お間違いないですか？</h2>
    <div class="registration_form">
        <div class="name">
            <div class="name_form">
                <label class="label" for="last_name_kana">セイ</label>
                <input class="input_name" type="text" id="last_name_kana" name="last_name_kana" value="{{ $user_register['last_name_kana'] }}" readonly>
            </div>
            <div class="space_10"></div>
            <div class="name_form">
                <label class="label" for="first_name_kana">メイ</label>
                <input class="input_name" type="text" id="first_name_kana" name="first_name_kana" value="{{ $user_register['first_name_kana'] }}" readonly>
            </div>
        </div>
        <div class="name">
            <div class="name_form">
                <label class="label" for="last_name_kanji">姓</label>
                <input class="input_name" type="text" id="last_name_kanji" name="last_name_kanji" value="{{ $user_register['last_name_kanji'] }}" readonly>
            </div>
            <div class="space_10"></div>
            <div class="name_form">
                <label class="label" for="first_name_kanji">名</label>
                <input class="input_name" type="text" id="first_name_kanji" name="first_name_kanji" value="{{ $user_register['first_name_kanji'] }}" readonly>
            </div>
        </div>
        <label class="label" for="email">メールアドレス</label>
        <input class="input_100" type="email" id="email" name="email" value="{{ $user_register['email'] }}" readonly>

        <form method="POST" action="{{ route('registration.complete') }}">
            @csrf
            <input type="hidden" id="last_name_kana" name="last_name_kana" value="{{ $user_register['last_name_kana'] }}">
            <input type="hidden" id="first_name_kana" name="first_name_kana" value="{{ $user_register['first_name_kana'] }}">
            <input type="hidden" id="last_name_kanji" name="last_name_kanji" value="{{ $user_register['last_name_kanji'] }}">
            <input type="hidden" id="first_name_kanji" name="first_name_kanji" value="{{ $user_register['first_name_kanji'] }}">
            <input type="hidden" id="email" name="email" value="{{ $user_register['email'] }}">
            <input type="hidden" id="password" name="password" value="{{ $user_register['password'] }}">
            <div class="submit_btn">
                <button class="submit_registration" type="submit">登録</button>
            </div>
        </form>
        <button class="back_registration" type="button" onclick="history.back()">戻る</button>
    </div>
</body>

</html>