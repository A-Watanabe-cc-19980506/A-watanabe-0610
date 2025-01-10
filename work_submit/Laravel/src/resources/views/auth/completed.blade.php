<html>
  <head>
    <title>登録完了</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
  </head>
  <body>
    <div class="form-container">
      <div class="completed-form">
        <p class="form__title">
          ユーザー登録が完了しました。
        </p>
        <div class="form__body">
          <a class="form__button--primary" href="{{ route('top') }}">トップへ戻る</a>
          <a class="form__button--secondary" href="{{ route('auth.login') }}">ログイン</a>
        </div>
      </div>
    </div>
  </body>
</html>