<?php
session_start();


?>
<html>

<head>
    <title>新規会員登録</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <h2 class="title">会員登録</h2>
    <form class="registration_form" method="POST" action="{{ route('registration.confirm') }}">
        @csrf
        <div class="name">
            <div class="name_form">
                <label class="label" for="last_name_kana">セイ</label>
                <input class="input_name" type="text" id="last_name_kana" name="last_name_kana" value="{{old('last_name_kana')}}" maxlength="30" required>
                <div>
                    @if($errors->has('last_name_kana'))
                    <li class=error_msg>{{$errors->first('last_name_kana')}}</li>
                    @endif
                </div>
            </div>
            <div class="space_10"></div>
            <div class="name_form">
                <label class="label" for="first_name_kana">メイ</label>
                <input class="input_name" type="text" id="first_name_kana" name="first_name_kana" value="{{old('first_name_kana')}}" maxlength="30" required>
                <div>
                    @if($errors->has('first_name_kana'))
                    <li class=error_msg>{{$errors->first('first_name_kana')}}</li>
                    @endif
                </div>
            </div>
        </div>
        <div class="name">
            <div class="name_form">
                <label class="label" for="last_name_kanji">姓</label>
                <input class="input_name" type="text" id="last_name_kanji" name="last_name_kanji" value="{{old('last_name_kanji')}}" maxlength="30" required>
                <div>
                    @if($errors->has('last_name_kanji'))
                    <li class=error_msg>{{$errors->first('last_name_kanji')}}</li>
                    @endif
                </div>
            </div>
            <div class="space_10"></div>
            <div class="name_form">
                <label class="label" for="first_name_kanji">名</label>
                <input class="input_name" type="text" id="first_name_kanji" name="first_name_kanji" value="{{old('first_name_kanji')}}" maxlength="30" required>
                <div>
                    @if($errors->has('first_name_kanji'))
                    <li class=error_msg>{{$errors->first('first_name_kanji')}}</li>
                    @endif
                </div>
            </div>
        </div>
        <label class="label" for="email">メールアドレス</label>
        <br>
        <input class="input_100" type="email" id="email" name="email" value="{{old('email')}}" required>
        <div>
            @if($errors->has('email'))
            <li class=error_msg>{{$errors->first('email')}}</li>
            @endif
        </div>
        <br>
        <label class="label" for="password">パスワード</label>
        <br>
        <input class="input_100" type="password" id="password" name="password" minlength="7" maxlength="50" required>
        <div>
            @if($errors->has('password'))
            <li class=error_msg>{{$errors->first('password')}}</li>
            @endif
        </div>
        <br>
        <button class="submit_registration" type="submit">送信</button>
    </form>
</body>

</html>