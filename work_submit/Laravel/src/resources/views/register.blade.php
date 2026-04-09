<html>
  <head>
    <title>新規会員登録</title>
    <link rel="stylesheet" href="{{asset('css/registration.css')}}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
      <p class="title">新規会員登録</p>
        <form method="POST" action="{{ route('register.confirm') }}">
        @csrf

        @if ($errors->any())
        <div class="error_msg">
            {{ $errors->first() }}
        </div>
        @endif

            <div class="input_row">
                <div class="input_part">
                    <div class="div_w_95">   
                        <label class="input_label">セイ</label>
                        <input class="text_input" 
                            type="text"
                            name="last_name_kana" 
                            value="{{ old('last_name_kana' , $data['last_name_kana'] ?? '') }}"
                            required maxlength="30">
                        @error('last_name_kana')
                            <div class="error_msg">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="div_w_5"></div>
                </div>
                <div class="input_part">
                    <div class="div_w_5"></div>
                    <div class="div_w_95">
                        <label class="input_label">メイ</label>
                        <input class="text_input" 
                            type="text" 
                            name="first_name_kana" 
                            value="{{ old('first_name_kana' , $data['first_name_kana'] ?? '') }}"
                            required maxlength="30">
                        @error('first_name_kana')
                            <div class="error_msg">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="input_row">
                <div class="input_part">
                    <div class="div_w_95">
                        <label class="input_label">姓</label>
                        <input class="text_input" 
                            type="text" 
                            name="last_name_kanji" 
                            value="{{ old('last_name_kanji' , $data['last_name_kanji'] ?? '') }}"
                            required maxlength="30">
                        @error('last_name_kanji')
                            <div class="error_msg">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="div_w_5"></div>
                </div>
                <div class="input_part">
                    <div class="div_w_5"></div>
                    <div class="div_w_95">
                        <label class="input_label">名</label>
                        <input class="text_input" 
                            type="text" 
                            name="first_name_kanji" 
                            value="{{ old('first_name_kanji' , $data['first_name_kanji'] ?? '') }}"
                            required maxlength="30">
                        @error('first_name_kanji')
                            <div class="error_msg">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            <label class="input_label" for="email">メールアドレス</label>
            <div></div>
            <input class="text_input_w100" 
                type="email" 
                name="email" 
                autocomplete="off"
                value="{{ old('email' , $data['email'] ?? '') }}"
                required maxlength="255">
            @error('email')
                <div class="error_msg">{{ $message }}</div>
            @enderror
            <div></div>
            <label class="input_label" for="password">パスワード</label>
            <div></div>
            <input class="text_input_w100"
                type="password"
                name="password"
                required minlength="7" maxlength="50" id="password"
                aoutocomplete="new-password">
            @error('password')
                <div class="error_msg">{{ $message }}</div>
            @enderror
            <div></div>
            <input class="submit_btn" type="submit" value="送信">
        </form>
  </body>
</html>