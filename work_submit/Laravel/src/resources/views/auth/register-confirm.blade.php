<!DOCTYPE html> 
<html>
  <head>
    <title>登録情報確認</title>
    <link rel="stylesheet" href="{{ asset('css/register-confirm.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
      <p class="title">以下の内容で登録します。お間違いないですか？</p>
      <div class="input_row">
        <div class="input_part">
          <label class="input_label" for="last_name_kana">セイ</label>
          <input class="text_input" value="{{ $validatedData['last_name_kana'] }}" type="text" readonly>
        </div>
        <div class="input_part">
          <label class="input_label" for="first_name_kana">メイ</label>
          <input class="text_input" value="{{ $validatedData['first_name_kana'] }}" type="text" readonly>
        </div>
      </div>
      <div class="input_row">
        <div class="input_part">
          <label class="input_label" for="last_name_kanji">姓</label>
          <input class="text_input" value="{{ $validatedData['last_name_kanji'] }}" type="text" readonly>
        </div>
        <div class="input_part">
          <label class="input_label" for="first_name_kanji">名</label>
          <input class="text_input" value="{{ $validatedData['first_name_kanji'] }}" type="text" readonly>
        </div>
      </div>
      <label class="input_label" for="email">メールアドレス</label>
      <input class="text_input_w100" value="{{ $validatedData['email'] }}" type="email" readonly>
      <form method="post" action="{{ route('register.create') }}">
        @csrf
        <input type="hidden" name="last_name_kana" value="{{ $validatedData['last_name_kana'] }}">
        <input type="hidden" name="first_name_kana" value="{{ $validatedData['first_name_kana'] }}">
        <input type="hidden" name="last_name_kanji" value="{{ $validatedData['last_name_kanji'] }}">
        <input type="hidden" name="first_name_kanji" value="{{ $validatedData['first_name_kanji'] }}">
        <input type="hidden" name="email" value="{{ $validatedData['email'] }}">
        <input type="hidden" name="password" value="{{ $validatedData['password'] }}">
        <input class="submit_btn" type="submit" value="登録">
      </form>
      <div class="back_btn">
        <a href="{{ route('register.show') }}">戻る</a>
      </div>
    </div>
  </body>
</html>