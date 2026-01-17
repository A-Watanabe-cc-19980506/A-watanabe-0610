<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>新規会員登録</title>
  <link rel="stylesheet" href="{{ asset('css/register.css') }}">
</head>

<body>
  <div id ="container">
    <p class="title">会員登録</p>

    <form method="post" action="{{route('register.confirm')}}">
      @csrf

      <!-- シメイ -->
      <div class="input_row">
        <!-- セイ -->
        <div class ="input_part">
          <div class ="div_w_95">
            <label class = "input_label" for ="last_name_kana">セイ</label>
            <input class = "text_input" type="text" name ="last_name_kana" id ="last_name_kana"
            value ="{{old('last_name_kana')}}" maxlength="30" required>
            @error('last_name_kana')
              <div class="error_message">{{$message}}</div>
            @enderror
          </div>
          <div class="div_w_5"></div>
        </div>

        <!-- メイ -->
        <div class="input_part">
          <div class="div_w_5"></div>
          <div class="div_w_95">
            <label class="input_label" for="first_name_kana">メイ</label>
            <input class = "text_input" type="text" name="first_name_kana" id="first_name_kana"
            value="{{old('first_name_kana')}}" maxlength="30" required>
            @error('first_name_kana')
              <div class="error_message">{{$message}}</div>
            @enderror
          </div>
        </div>
      </div>

      <!-- 氏名 -->
      <div class = "input_row">
        <!-- 姓 -->
        <div class ="input_part">
          <div class ="div_w_95">
            <label class="input_label" for="last_name_kanji">姓</label>
            <input class="text_input" type="text" name="last_name_kanji" id="last_name_kanji"
            value="{{ old('last_name_kanji')}}" maxlength="30" required>
            @error('last_name_kanji')
              <div class ="error_message">{{$message}}</div>
            @enderror
          </div>
          <div class="div_w_5"></div>
        </div>

        <!-- 名 -->
        <div class ="input_part">
          <div class="div_w_5"></div>
          <div class="div_w_95">
            <label class ="input_label" for="first_name_kanji">名</label>
            <input class="text_input" type="text" name="first_name_kanji" id="first_name_kanji"
            value="{{old('first_name_kanji')}}" maxlength="30" required>
            @error('first_name_kanji')
              <div class ="error_message">{{$message}}</div>
            @enderror
          </div>
        </div>
      </div>

      <!-- メールアドレス -->
      <label class="input_label" for="email">メールアドレス</label>
      <input class="text_input_w100" id="email" type="email" name="email"
      value="{{old ('email')}}" required>
      @error('email')
        <div class ="error_message">{{$message}}</div>
      @enderror

      <!-- パスワード -->
      <label class="input_label" for="password">パスワード</label>
      <input class="text_input_w100" id="password" type="password" name="password" required>
      @error('password')
        <div class ="error_message">{{$message}}</div>
      @enderror

      <!-- 送信ボタン -->
      <input class="submit_btn btn_red" type="submit" value="送信">

    </form>
  </div>
</body>
</html>
