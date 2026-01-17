<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>登録情報確認</title>
  <link rel="stylesheet" href="{{ asset('css/register.css') }}">
</head>

<body>
  <div id ="container">
    <p class="title">以下の内容で登録します。お間違いないですか？</p>

    <!-- シメイ -->
    <div class="input_row">
      <!-- セイ -->
      <div class ="input_part">
        <div class ="div_w_95">
          <label class = "input_label" for ="last_name_kana">セイ</label>
          <input class = "text_input" type="text" name ="last_name_kana" id ="last_name_kana"
          value ="{{session('register_data.last_name_kana')}}" maxlength="30" required>
        </div>
        <div class="div_w_5"></div>
      </div>

      <!-- メイ -->
      <div class="input_part">
        <div class="div_w_5"></div>
        <div class="div_w_95">
          <label class="input_label" for="first_name_kana">メイ</label>
          <input class = "text_input" type="text" name="first_name_kana" id="first_name_kana"
          value="{{session('register_data.first_name_kana')}}" maxlength="30" required>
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
          value="{{session('register_data.last_name_kanji')}}" maxlength="30" required>
        </div>
        <div class="div_w_5"></div>
      </div>

      <!-- 名 -->
      <div class ="input_part">
        <div class="div_w_5"></div>
        <div class="div_w_95">
          <label class ="input_label" for="first_name_kanji">名</label>
          <input class="text_input" type="text" name="first_name_kanji" id="first_name_kanji"
          value="{{session('register_data.first_name_kanji')}}" maxlength="30" required>
        </div>
      </div>
    </div>

    <!-- メールアドレス -->
    <label class="input_label" for="email">メールアドレス</label>
    <input class="text_input_w100" id="email" type="email" name="email"
    value="{{session ('register_data.email')}}" required>

    <!-- 登録 -->
    <form method="post" action="{{route('register.complete')}}">
      @csrf
      <input class="submit_btn btn_red" type="submit" value="登録">
    </form>

    <!-- 戻る -->
    <!-- <form method="post" action="{{route('register.back')}}">
      @csrf
      <input type="hidden" name="last_name_kana" value ="{{session('register_data.last_name_kana')}}">
      <input type="hidden" name="first_name_kana" value="{{session('register_data.first_name_kana')}}">
      <input type="hidden" name="last_name_kanji" value="{{session('register_data.last_name_kanji')}}">
      <input type="hidden" name="first_name_kanji" value="{{session('register_data.first_name_kanji')}}">
      <input type="hidden" name="email" value="{{session ('register_data.email')}}"> -->

      <form method='get' action="{{ route('register.form') }}">
        <button type="submit" class="submit_btn btn_blue">戻る</button>
      </form>
    <!-- </form> -->
  </div>
</body>
</html>
