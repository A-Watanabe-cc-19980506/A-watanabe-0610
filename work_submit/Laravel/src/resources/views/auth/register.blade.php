@php
//変数にセッション変数を代入
$last_name_kana = session('last_name_kana');
$first_name_kana = session('first_name_kana');
$last_name_kanji = session('last_name_kanji');
$first_name_kanji = session('first_name_kanji');
$email = session('email');

//エラー時に保持する値の用途としての変数に直前でリクエストした値（old session）を代入
$old_last_name_kana = old('last_name_kana');
$old_first_name_kana = old('first_name_kana');
$old_last_name_kanji = old('last_name_kanji');
$old_first_name_kanji = old('first_name_kanji');
$old_email = old('email');

//配列に変数を代入
$variables_session = [$last_name_kana, $first_name_kana, $last_name_kanji, $first_name_kanji, $email];
$variables_old_session = [$old_last_name_kana, $old_first_name_kana, $old_last_name_kanji, $old_first_name_kanji, $old_email];

//セッションの全てをリセットするとcsrfトークンも消えるので、それは避けるためにセッション変数を個別で全て消す
session()->forget(['last_name_kana', 'first_name_kana', 'last_name_kanji', 'first_name_kanji', 'email']);

@endphp

<html>

<head>
  <title>新規会員登録</title>
  <link rel="stylesheet" href="{{ asset('/css/authentication/register.css') }}">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
  <div id="container">
    <p class="title">会員登録</p>
    <form method="post" action="/auth/confirm">
      {{-- csrfトークン --}}
      @csrf
      <div class="input_row">
        <div class="input_part">
          <div class="div_w_95">
            <label class="input_label" for="last_name_kana">セイ</label>

            {{-- １：戻るボタンで登録画面に戻るとき --}}
            @if (!in_array(NULL, $variables_session))
            <input class="text_input" type="text" value="{{ $last_name_kana }}" name="last_name_kana"
              id="last_name_kana" required maxlength="30">

            {{-- ２：バリデーションエラー（空欄・条件に合わない値入力）発生時 ＋　通常時（更新時）　--}}
            @else
            <input class="text_input" type="text" value="{{ $old_last_name_kana }}" name="last_name_kana"
              id="last_name_kana" required maxlength="30">
            @endif

            {{-- エラーメッセージ --}}
            @if ($errors->has('last_name_kana'))
            <div class="error_msg">{{ $errors->first('last_name_kana') }}</div>
            @endif

          </div>
          <div class="div_w_5">
          </div>
        </div>
        <div class="input_part">
          <div class="div_w_5"></div>
          <div class="div_w_95">
            <label class="input_label" for="first_name_kana">メイ</label>

            {{-- １：戻るボタンで登録画面に戻るとき --}}
            @if (!in_array(NULL, $variables_session))
            <input class="text_input" type="text" value="{{ $first_name_kana }}" name="first_name_kana"
              id="first_name_kana" required maxlength="30">

            {{-- ２：バリデーションエラー（空欄・条件に合わない値入力）発生時 ＋　通常時（更新時）　--}}
            @else
            <input class="text_input" type="text" value="{{ $old_first_name_kana }}" name="first_name_kana"
              id="first_name_kana" required maxlength="30">
            @endif

            {{-- エラーメッセージ --}}
            @if ($errors->has('first_name_kana'))
            <div class="error_msg">{{ $errors->first('first_name_kana') }}</div>
            @endif
          </div>
        </div>
      </div>
      <div class="input_row">
        <div class="input_part">
          <div class="div_w_95">
            <label class="input_label" for="last_name_kanji">姓</label>

            {{-- １：戻るボタンで登録画面に戻るとき --}}
            @if (!in_array(NULL, $variables_session))
            <input class="text_input" type="text" value="{{ $last_name_kanji }}" name="last_name_kanji"
              id="last_name_kanji" required maxlength="30">

            {{-- ２：バリデーションエラー（空欄・条件に合わない値入力）発生時 ＋　通常時（更新時）　--}}
            @else
            <input class="text_input" type="text" value="{{ $old_last_name_kanji }}" name="last_name_kanji"
              id="last_name_kanji" required maxlength="30">
            @endif

            {{-- エラーメッセージ --}}
            @if ($errors->has('last_name_kanji'))
            <div class="error_msg">{{ $errors->first('last_name_kanji') }}</div>
            @endif
          </div>
          <div class="div_w_5">
          </div>
        </div>
        <div class="input_part">
          <div class="div_w_5">
          </div>
          <div class="div_w_95">
            <label class="input_label" for="first_name_kanji">名</label>

            {{-- １：戻るボタンで登録画面に戻るとき --}}
            @if (!in_array(NULL, $variables_session))
            <input class="text_input" type="text" value="{{ $first_name_kanji }}" name="first_name_kanji"
              id="first_name_kanji" required maxlength="30">

            {{-- ２：バリデーションエラー（空欄・条件に合わない値入力）発生時 ＋　通常時（更新時）　--}}
            @else
            <input class="text_input" type="text" value="{{ $old_first_name_kanji }}" name="first_name_kanji"
              id="first_name_kanji" required maxlength="30">
            @endif

            {{-- エラーメッセージ --}}
            @if ($errors->has('first_name_kanji'))
            <div class="error_msg">{{ $errors->first('first_name_kanji') }}</div>
            @endif
          </div>
        </div>
      </div>
      <label class="input_label" for="email">メールアドレス</label>

      {{-- １：戻るボタンで登録画面に戻るとき --}}
      @if (!in_array(NULL, $variables_session))
      <input class="text_input_w100" id="email" type="email" value="{{ $email }}" name="email" required>

      {{-- ２：バリデーションエラー（空欄・条件に合わない値入力）発生時 ＋　通常時（更新時）　--}}
      @else
      <input class="text_input_w100" id="email" type="email" value="{{ $old_email }}" name="email" required>
      @endif

      {{-- エラーメッセージ --}}
      @if ($errors->has('email'))
      <div class="error_msg">{{ $errors->first('email') }}</div>
      @endif

      <div></div>
      <label class="input_label" for="password">パスワード</label>
      <input class="text_input_w100" id="password" value="" type="password" name="password" required maxlength="50" minlength="7" >

      {{-- エラーメッセージ --}}
      @if ($errors->has('password'))
      <div class="error_msg">{{ $errors->first('password') }}</div>
      @endif

      <div></div>
      <input class="submit_btn" type="submit">
    </form>
  </div>
</body>

</html>
