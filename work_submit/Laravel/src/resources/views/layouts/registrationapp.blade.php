<html>

<head>
    <title>@yield('head_title')</title>
    <link rel="stylesheet" href="{{ asset('css/registration.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <div id="container">
        <p class="title">@yield('body_title')</p>
        <form method="post" action="@yield('action')">
            @csrf
            <div class="input_row">
                <div class="input_part">
                    <div class="div_w_95">
                        <label class="input_label" for="last_name_kana">セイ</label>
                        <input class="text_input" type="text" value="{{ old('last_name_kana') }}" name="last_name_kana"
                            id="last_name_kana" required maxlength="30" @yield('readonly')>
                        @error ('last_name_kana')
                            <div>
                                <li class="error_msg">{{ $errors->first('last_name_kana') }}</li>
                            </div>
                        @enderror
                    </div>
                    <div class="div_w_5">
                    </div>
                </div>
                <div class="input_part">
                    <div class="div_w_5"></div>
                    <div class="div_w_95">
                        <label class="input_label" for="first_name_kana">メイ</label>
                        <input class="text_input" type="text" value="{{ old('first_name_kana') }}" name="first_name_kana"
                            id="first_name_kana" required maxlength="30" @yield('readonly')>
                        @error ('first_name_kana')
                            <div>
                                <li class="error_msg">{{ $errors->first('first_name_kana') }}</li>
                            </div>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="input_row">
                <div class="input_part">
                    <div class="div_w_95">
                        <label class="input_label" for="last_name_kanji">姓</label>
                        <input class="text_input" type="text" value="{{ old('last_name_kanji') }}" name="last_name_kanji"
                            id="last_name_kanji" required maxlength="30" @yield('readonly')>
                        @error ('last_name_kanji')
                            <div>
                                <li class="error_msg">{{ $errors->first('last_name_kanji') }}</li>
                            </div>
                        @enderror
                    </div>
                    <div class="div_w_5">
                    </div>
                </div>
                <div class="input_part">
                    <div class="div_w_5">
                    </div>
                    <div class="div_w_95">
                        <label class="input_label" for="first_name_kanji">名</label>
                        <input class="text_input" type="text" value="{{ old('first_name_kanji') }}" name="first_name_kanji"
                            id="first_name_kanji" required maxlength="30" @yield('readonly')>
                        @error ('first_name_kanji')
                            <div>
                                <li class="error_msg">{{ $errors->first('first_name_kanji') }}</li>
                            </div>
                        @enderror
                    </div>
                </div>
            </div>
            <label class="input_label" for="email">メールアドレス</label>
            <div></div>
            <input class="text_input_w100" id="email" type="email" value="{{ old('email') }}" name="email" required @yield('readonly')>
            @error ('email')
                <div>
                    <li class="error_msg">{{ $errors->first('email') }}</li>
                </div>
            @enderror
            <div></div>
            
            @yield('password')
            <input class="submit_btn" type="submit">
        </form>
        @yield('back_btn')
    </div>
</body>

</html>
