@php
use Illuminate\Support\Facades\Auth;

$old_email = old('email'); //リダイレクト元から取得したoldを変数に代入

@endphp 

<html>

<head>
  <title>ログイン</title>
  <link rel="stylesheet" href="{{ asset('/css/authentication/login.css') }}">
  <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
  <div id="container">
    <p class="title">ログイン</p>
    <form method="post" action="/auth/login">
      {{-- csrfトークン --}}
      @csrf
      {{-- 認証用エラーメッセージ(メールアドレスとパスワードを一緒に確認) --}}
      @if ($errors->has('auth_error'))
      <div class="auth_error_msg">{{ $errors->first('auth_error') }}</div>
      @endif

      <label class="input_label" for="email">メールアドレス</label>
      <br>
      <input class="text_input" style="margin-bottom:20px;" id="email" type="email" name="email" value="{{ $old_email }}" required>
      <br>
      
      {{-- バリデーションエラーメッセージ（空欄）発生時 --}}
      @if ($errors->has('email'))
      <div class="error_msg">{{ $errors->first('email') }}</div>
      @endif

      <label class="input_label" for="password">パスワード</label>
      <br>
      <input class="text_input" id="password" type="password" name="password" required>
      <br>

      {{-- バリデーションエラーメッセージ（空欄）発生時 --}}
      @if ($errors->has('password'))
      <div class="error_msg">{{ $errors->first('password') }}</div>
      @endif

      <input class="submit_btn" type="submit" value="ログイン">
    </form>
    <a class="regist_link" href="/authenticate/register">会員登録がまだの方はコチラ</a>
  </div>
</body>

</html>
