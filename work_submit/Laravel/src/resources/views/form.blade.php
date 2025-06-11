<html>
    <head>
        <title>新規会員登録</title>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="{{ asset('css/admin_product.css') }}">
    </head>
    <body>
        <!-- // エラーメッセージの表示
        @if ($errors->any())
            <div class="error-message">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif -->
        <div id="container">
            <p class="title">会員登録</p>
            <form action="{{ route('register.confirm') }}" method="POST">
                @csrf
                <div class="half_width">
                    <div class="width_50">
                        <div class="width_95">
                            <label class="label" for="last_name_kana">セイ</label><br>
                            <input id="last_name_kana" class="text_input" type="text" name="last_name_kana" value="{{ old('last_name_kana') }}" required maxlength="30">
                            @error('last_name_kana')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="width_5"></div>
                    </div>
                    <div class="width_50">
                        <div class="width_5"></div>
                        <div class="width_95">
                            <label class="label" for="first_name_kana">メイ</label><br>
                            <input class="text_input" type="text" id="first_name_kana" name="first_name_kana" value="{{ old('first_name_kana') }}" required maxlength="30">
                            @error('first_name_kana')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="half_width">
                    <div class="width_50">
                        <div class="width_95">
                            <label class="label" for="last_name">姓</label><br>
                            <input class="text_input" type="text" id="last_name" name="last_name" value="{{ old('last_name') }}"  required maxlength="30">
                            @error('last_name')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="width_5"></div>
                    </div>
                    <div class="width_50">
                        <div class="width_5"></div>
                        <div class="width_95">
                            <label class="label" for="first_name">名</label><br>
                            <input class="text_input" type="text" id="first_name" name="first_name" value="{{ old('first_name') }}" required maxlength="30">
                            @error('first_name')
                                <div class="error-message">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div>
                    <label class="label" for="email">メールアドレス</label><br>
                    <input class="text_input_w100" type="email" id="email" name="email" value="{{ old('email') }}" required>
                    @error('email')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label class="label" for="password">パスワード</label><br>
                    <input class="text_input_w100" type="password" id="password" name="password" required  minlength="7" maxlength="50">
                    @error('password')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
                <button class="submit_btn" type="submit">送信</button>
            </form>
        </div>
      <script src="{{ asset('script.js') }}"></script>  
    </body>
</html>
