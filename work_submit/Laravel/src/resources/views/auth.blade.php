<!DOCTYPE html>
<html>
<head>
    <title>ユーザー認証</title>
</head>
<body>

<h1>ログイン画面</h1>

@if(isset($message))
  <p>{{ $message }}</p>
@endif

<form action="/test" method="post">
    @csrf
    <input type="text" name="email" placeholder="メールアドレス">
    <input type="password" name="password" placeholder="パスワード">
    <button type="submit">ログイン</button>
</form>

</body>
</html>