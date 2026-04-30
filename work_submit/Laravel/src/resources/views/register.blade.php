<html>
  <head>
    <title>新規会員登録</title>
    <link rel="stylesheet" href="{{ asset('css/register.css')}}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
      <p class="title">会員登録</p>


  <form method="post" action="{{ route('form.confirm') }}">
    @csrf

    <!-- セイ・メイ -->
    <div class="input_row">
      <div class="input_part">
        <div class="div_w_95">
          <label class="input_label">セイ</label>
          <input class="text_input" type="text"
            name="last_name_kana" required value="{{ old('last_name_kana',$data['last_name_kana'] ?? '') }}" maxlength="30">
          @error('last_name_kana')
            <div class="error_msg">{{ $message }}</div>
          @enderror
        </div>
      </div>

      <div class="input_part">
        <div class="div_w_95">
          <label class="input_label">メイ</label>
          <input class="text_input" type="text" required name="first_name_kana" value="{{ old('first_name_kana', $data['first_name_kana'] ?? '') }}" maxlength="30">
          @error('first_name_kana')
            <div class="error_msg">{{ $message }}</div>
          @enderror
        </div>
      </div>
    </div>

    <!-- 姓・名 -->
    <div class="input_row">
      <div class="input_part">
        <div class="div_w_95">
          <label class="input_label">姓</label>
          <input class="text_input" type="text" name="last_name_kanji" required value="{{ old('last_name_kanji', $data['last_name_kanji'] ?? '') }}" maxlength="30">
          @error('last_name_kanji')
            <div class="error_msg">{{ $message }}</div>
          @enderror
        </div>
      </div>

      <div class="input_part">
        <div class="div_w_95">
          <label class="input_label">名</label>
          <input class="text_input" type="text" name="first_name_kanji" required value="{{ old('first_name_kanji', $data['first_name_kanji'] ?? '') }}" maxlength="30">
          @error('first_name_kanji')
            <div class="error_msg">{{ $message }}</div>
          @enderror
        </div>
      </div>
    </div>

    <!-- メール -->
    <label class="input_label">メールアドレス</label>
    <input class="text_input_w100" type="email" name="email" autocomplete="new-password" required value="{{ old('email', $data['email'] ?? '') }}">
    
    @error('email')
      <div class="error_msg">{{ $message }}</div>
    @enderror

    <!-- パスワード -->
    <label class="input_label">パスワード</label>
    <input class="text_input_w100" type="password" required name="password" autocomplete="new-password">
    @error('password')
      <div class="error_msg">{{ $message }}</div>
    @enderror

    <input class="submit_btn" type="submit" value="確認画面へ">
  </form>
</div>


  </body>
</html>
