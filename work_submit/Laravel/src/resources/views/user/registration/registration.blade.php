<html>
    <head>
        <title>新規会員登録</title>
        <link rel="stylesheet" href="{{ asset('css/user/registration.css') }}">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
        <div class="contents">
            <p class="title"><b>会員登録</b></p>
            <form method="POST" action="{{ route('confirm') }}">
                @csrf
                <div class="name_row">
                    <div class="name_contents">
                        <div class="div_w95">
                            <label class="input_label" for="last_name_kana"><b>セイ</b></label>
                            <input class="input_text" type="text" name="last_name_kana" required maxlength="30" value="{{ old('last_name_kana') }}">
                            @if($errors->has('last_name_kana'))
                                @foreach($errors->get('last_name_kana') as $message)
                                <div class="error_msg"><span>{{$message}}</span></div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                    <div class="name_contents">
                        <label class="input_label" for="first_name_kana"><b>メイ</b></label>
                        <input class="input_text" type="text" name="first_name_kana" required maxlength="30" value="{{ old('first_name_kana') }}">
                        @if($errors->has('first_name_kana'))
                                @foreach($errors->get('first_name_kana') as $message)
                                <div class="error_msg"><span>{{$message}}</span></div>
                                @endforeach
                        @endif
                    </div>
                </div>
                <div class="name_row">
                    <div class="name_contents">
                        <div class="div_w95">
                            <label class="input_label" for="last_name_kanji"><b>姓</b></label>
                            <input class="input_text" type="text" name="last_name_kanji" required maxlength="30" value="{{ old('last_name_kanji') }}">
                            @if($errors->has('last_name_kanji'))
                                @foreach($errors->get('last_name_kanji') as $message)
                                <div class="error_msg"><span>{{$message}}</span></div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                    <div class="name_contents">
                        <label class="input_label" for="first_name_kanji"><b>名</b></label>
                        <input class="input_text" type="text" name="first_name_kanji" required maxlength="30" value="{{ old('first_name_kanji') }}">
                        @if($errors->has('first_name_kanji'))
                                @foreach($errors->get('first_name_kanji') as $message)
                                <div class="error_msg"><span>{{$message}}</span></div>
                                @endforeach
                        @endif
                    </div>
                </div>
                <div class="div_label">
                    <label class="input_label" for="email"><b>メールアドレス</b></label>
                    <input class="input_w100" type="email" name="email" required value="{{ old('email') }}">
                    @if($errors->has('email'))
                                @foreach($errors->get('email') as $message)
                                <div class="error_msg"><span>{{$message}}</span></div>
                                @endforeach
                     @endif
                </div>
                <div class="div_label">
                    <label class="input_label" for="password"><b>パスワード</b></label>
                    <input class="input_w100" type="password" name="password" required maxlength="50" minlength="7">
                    @if($errors->has('password'))
                            @foreach($errors->get('password') as $message)
                            <div class="error_msg"><span>{{$message}}</span></div>
                            @endforeach
                    @endif
                </div>
                <input class="submit_btn" type="submit" value="送信">
            </from>
        </div>
    <body>
</html>