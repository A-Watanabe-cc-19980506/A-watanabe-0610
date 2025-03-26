<html>
  <head>
    <title>ログイン</title>
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
  </head>
  <body>
    <div class="register_wrap">
      <h2>ログイン</h2>
      @if ($errors->any())
        <div class="error_messages">
            @foreach ($errors->all() as $error)
                <p class="error-message">{{ $error }}</p>
            @endforeach
        </div>
      @endif
      <form action="{{ route('work.index') }}" method="POST">
        @csrf
        <label>
          <div class="sign_in_email">メールアドレス</div>
          <input type="text" name="email" required class="sign_in_email_form">
        </label>
        <label>
          <div class="sign_in_password">パスワード</div>
          <input type="password" name="password" required class="sign_in_password_form">
        </label>
        <button class="sign_in_btn">ログイン</button>
      </form>
      <a href="{{ route('register.sign_up') }}" class="jump_sign_up">会員登録がまだの方はコチラ</a>
    </div>
  </body>
</html>
