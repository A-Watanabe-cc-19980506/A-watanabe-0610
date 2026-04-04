<html>

<head>
  <title>会員登録確認</title>
  <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>

<body>
  <div id="container-wider">
    <div class="title">以下の内容で登録します。お間違いないですか？</div>
    <form action="{{ route('login.signup.finish') }}" method="POST">
      @csrf
      <div class="inputs">
        <div class="input-container-yoko">
          <div class="input-container">
            <div class="label">セイ</div>
            <input class="box" value="{{ $seikana }}">
          </div>
          <div class="input-container">
            <div class="label">メイ</div>
            <input class="box" value="{{ $meikana }}">
          </div>
        </div>
        <div class="input-container-yoko">
          <div class="input-container">
            <div class="label">姓</div>
            <input class="box" value="{{ $sei }}">
          </div>
          <div class="input-container">
            <div class="label">名</div>
            <input class="box" value="{{ $mei }}">
          </div>
        </div>
        <div class="input-container">
          <div class="label">メールアドレス</div>
          <input class="box" value="{{ $mail }}">
        </div>
      </div>
      <button class="btns btn-submit" type="submit">送信</button>
      <button class="btns btn-back" type="button">戻る</button>
    </form>
  </div>
</body>

</html>