<!DOCTYPE html>
<html>
  <head>
    <title>新規会員登録</title>
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
      <p class="title">会員登録</p>
      <form method="post" action="{{ route('register.confirm') }}">
        @csrf
        <div class="input_row">
          <div class="input_part">
            <label class="input_label" for="last_name_kana">セイ</label>
            <input class="text_input" type="text" id="last_name_kana" name="last_name_kana"
              value="{{ old('last_name_kana') }}" required maxlength="30"
              pattern="^[ァ-ヴー]+$" title="全角カタカナで入力してください">
            @error('last_name_kana')
              <p class="field_error">{{ $message }}</p>
            @enderror
          </div>
          <div class="input_part">
            <label class="input_label" for="first_name_kana">メイ</label>
            <input class="text_input" type="text" id="first_name_kana" name="first_name_kana"
              value="{{ old('first_name_kana') }}" required maxlength="30"
              pattern="^[ァ-ヴー]+$" title="全角カタカナで入力してください">
            @error('first_name_kana')
              <p class="field_error">{{ $message }}</p>
            @enderror
          </div>
        </div>
        <div class="input_row">
          <div class="input_part">
            <label class="input_label" for="last_name_kanji">姓（漢字）</label>
            <input class="text_input" type="text" id="last_name_kanji" name="last_name_kanji"
              value="{{ old('last_name_kanji') }}" required maxlength="30">
            @error('last_name_kanji')
              <p class="field_error">{{ $message }}</p>
            @enderror
          </div>
          <div class="input_part">
            <label class="input_label" for="first_name_kanji">名（漢字）</label>
            <input class="text_input" type="text" id="first_name_kanji" name="first_name_kanji"
              value="{{ old('first_name_kanji') }}" required maxlength="30">
            @error('first_name_kanji')
              <p class="field_error">{{ $message }}</p>
            @enderror
          </div>
        </div>
        <div>
          <label class="input_label" for="email">メールアドレス</label>
          <input class="text_input_w100" id="email" type="email" name="email"
            value="{{ old('email') }}" required>
          @error('email')
            <p class="field_error">{{ $message }}</p>
          @enderror
        </div>
        <div>
          <label class="input_label" for="password">パスワード</label>
          <input class="text_input_w100" id="password" type="password" name="password"
            required minlength="7" maxlength="50">
          @error('password')
            <p class="field_error">{{ $message }}</p>
          @enderror
        </div>
        <input class="submit_btn" type="submit" value="送信">
      </form>
    </div>
  </body>
</html>
