<html>
  <head>
    <title>新規会員登録</title>
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
  </head>
  <body>
    <div class="register_wrap">
      <h2>以下の内容で登録します。お間違いないですか？</h2>
      <div class="sign_up_kana_area">
        <div>
          <div class="sign_up_kana_last_name">セイ</div>
          <div class="sign_up_kana_last_name_confirm">{{ session('last_name_kana') }}</div>
        </div>  
        <div>
          <div class="sign_up_kana_first_name">メイ</div>
          <div class="sign_up_kana_first_name_confirm">{{ session('first_name_kana') }}</div>
        </div>
      </div>
      <div class="sign_up_kanji_area">
        <div>
          <div class="sign_up_kanji_last_name">姓</div>
          <div class="sign_up_kanji_last_name_confirm">{{ session('last_name_kanji') }}</div>
        </div>
        <div>
          <div class="sign_up_kanji_first_name">名</div>
          <div class="sign_up_kanji_first_name_confirm">{{ session('first_name_kanji') }}</div>
        </div>
      </div>
      <div class="sign_up_email">メールアドレス</div>
      <div class="sign_up_email_confirm">{{ session('email') }}</div>
      <form action="{{ route('register.complete') }}" method="POST">
        @csrf
        <button type="submit" class="register_btn">登録</button>
      </form>
        <!-- <a href="{{ route('register.sign_up') }}" class="back_btn">戻る</a> -->
      <form action="{{ route('register.back') }}" method="POST">
        @csrf
        <button type="submit" name='back' value="back" class="back_btn">戻る</button>
      </form>
    </div>
  </body>
</html>