<html>
<head>
  <title>新規会員登録</title>
  <link rel="stylesheet" href="{{ asset('css/ragister.css') }}">
  <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>
<body>
  <div id="main">
    <p class="top_text">会員登録</p>

    <form method="post" action="{{ route('register.confirmation') }}">
      @csrf
      <!--カナ-->
      <div class="name_all">
        <div class="name_div">
          <div class="div_w_95">
            <label class="labels" for="last_name_kana">セイ</label>
            <input class="text" type="text" name="last_name_kana" id="last_name_kana"
              value="{{ old('last_name_kana') }}" maxlength="30" required>
            @error('last_name_kana')
              <div class="error_messages">{{ $message }}</div> 
            @enderror
          </div>
          <div class="div_w_5"></div>
        </div>

        <div class="name_div">
          <div class="div_w_5"></div>
          <div class="div_w_95">
            <label class="labels" for="first_name_kana">メイ</label>
            <input class="text" type="text" name="first_name_kana" id="first_name_kana"
              value="{{ old('first_name_kana') }}" maxlength="30" required>
            @error('first_name_kana')
              <div class="error_messages">{{ $message }}</div>
            @enderror
          </div>
        </div>
      </div>

      <!--漢字-->
      <div class="name_all">
        <div class="name_div">
          <div class="div_w_95">
            <label class="labels" for="last_name_kanji">姓</label>
            <input class="text" type="text" name="last_name_kanji" id="last_name_kanji"
              value="{{ old('last_name_kanji') }}" maxlength="30" required>
            @error('last_name_kanji')
              <div class="error_messages">{{ $message }}</div>
            @enderror
          </div>
          <div class="div_w_5"></div>
        </div>

        <div class="name_div">
          <div class="div_w_5"></div>
          <div class="div_w_95">
            <label class="labels" for="first_name_kanji">名</label>
            <input class="text" type="text" name="first_name_kanji" id="first_name_kanji"
              value="{{ old('first_name_kanji') }}" maxlength="30" required>
            @error('first_name_kanji')
              <div class="error_messages">{{ $message }}</div>
            @enderror
          </div>
        </div>
      </div>

      <!--メールアドレス-->
      <label class="labels" for="email">メールアドレス</label>
      <input class="text_w_100" type="email" name="email" id="email"
        value="{{ old('email') }}" required>
      @error('email')
        <div class="error_messages">{{ $message }}</div>
      @enderror

      <!--パスワード-->
      <label class="labels" for="password">パスワード</label>
      <input class="text_w_100" type="password" name="password" id="password" minlength="7" maxlength="50" required>
      @error('password')
        <div class="error_messages">{{ $message }}</div>
      @enderror

      <!--送信ボタン-->
      <input class="submit_button red_button" type="submit" value="送信">

    </form>
  </div>
</body>
</html>