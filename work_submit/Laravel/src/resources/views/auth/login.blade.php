<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ログイン</title>
    <link rel="stylesheet" href="{{ asset('/css/login.css')}}">
</head>

<body>
  <div id="container">
    <p class="title">ログイン</p>
    <form method="post" action="{{route('login')}}">
      @if ($errors->has('password'))
        <p class="error">{{ $errors->first('password') }}</p>
      @endif

      @if ($errors->has('email'))
        <p class="error">{{ $errors->first('email') }}</p>
      @endif

      @csrf
      <div class="input_row">
        <label class="input_label" for="email">メールアドレス</label>
        <input class="text_input" id="email" type="email" name="email" value="{{ old('email') }}" required>
      </div>

      <div class="input_row">
        <label class="input_label" for="password">パスワード</label>
        <input class="text_input" id="password" type="password" name="password" required>
      </div>

      <input class="submit_btn" type="submit" value="ログイン">
    </form>

        <a class="regist_link" href="{{ route('register.form')}}">会員登録がまだの方はこちら</a>
     
  </div>
</body>
</html>