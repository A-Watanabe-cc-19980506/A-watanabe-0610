<html>

<head>
    <title>新規会員登録</title>
    <link rel="stylesheet" href="{{ asset('css/registration.css') }}">

    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <div id="container">
        <p class="title">会員登録</p>
        @if ($errors->any())
            <p class="errors" style="text-align:center;color:red">
                入力された内容に誤りがあります
            </p>
        @endif
        <form method="post" action="{{ route('register.confirm') }}">
            @csrf
            <div class="input_row">


                <div class="input_part">
                    <div class="div_w_95">

                        <label class="input_label" for="last_name_kana">セイ</label>
                        <input class="text_input" type="text" value="{{ old('last_name_kana') }}"
                            name="last_name_kana" id="last_name_kana" required maxlength="30">

                        <div class="error_msg">
                        @error('last_name_kana')
                            <div class="error_text">{{ $message }}</div>
                        @enderror
                    </div>
                    </div>

                    
                    <div class="div_w_5">

                    </div>

                </div>


                <div class="input_part">



                    <div class="div_w_5">

                    </div>
                    <div class="div_w_95">
                        <label class="input_label" for="first_name_kana">メイ</label>
                        <input class="text_input" type="text" value="{{ old('first_name_kana') }}"
                            name="first_name_kana" id="first_name_kana" required maxlength="30">

                            <div class="error_msg">
                        @error('first_name_kana')
                            <div class="error_text">{{ $message }}</div>
                        @enderror
                    </div>
                    </div>
                    
                </div>
            </div>

            <div class="input_row">

                <div class="input_part">
                    <div class="div_w_95">
                        <label class="input_label" for="last_name_kanji">姓</label>
                        <input class="text_input" type="text" value="{{ old('last_name_kanji') }}"
                            name="last_name_kanji" id="last_name_kanji" required maxlength="30">

                            <div class="error_msg">
                        @error('last_name_kanji')
                            <div class="error_text">{{ $message }}</div>
                        @enderror
                    </div>

                    </div>
                    
                    <div class="div_w_5">

                    </div>
                </div>
                <div class="input_part">


                    <div class="div_w_5">

                    </div>
                    <div class="div_w_95">
                        <label class="input_label" for="first_name_kanji">名</label>
                        <input class="text_input" type="text" value="{{ old('first_name_kanji') }}"
                            name="first_name_kanji" id="first_name_kanji" required maxlength="30">

                             <div class="error_msg">
                        @error('first_name_kanji')
                            <div class="error_text">{{ $message }}</div>
                        @enderror
                    </div>
                    </div>
                   
                </div>
            </div>
            <label class="input_label" for="email">メールアドレス</label>
            <div>
            </div>
            <input class="text_input_w100" id="email" type="email" value="{{ old('email') }}" name="email"
                required maxlength="50" minlength="7">
            <div class="error_msg">
                @error('email')
                    <div class="error_text">{{ $message }}</div>
                @enderror
                
            </div>
            <div></div>
            <label class="input_label" for="password">パスワード</label>
            <div>
                
                <div class="error_msg">

            </div>

                <input class="text_input_w100" id="password" type="password" name="password" required>
                <div></div>

            <div class="error_msg">
                @error('password')
                    <div class="error_text">{{ $message }}</div>
                @enderror
            </div>
                <input class="submit_btn" type="submit" value="送信">

        </form>
    </div>
</body>

</html>
