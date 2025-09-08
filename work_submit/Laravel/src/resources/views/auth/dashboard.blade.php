<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>ダッシュボード</title>
  </head>
  <body>
    <h1>ようこそ！ここはあなたのダッシュボードです。</h1>
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit">ログアウト</button>
    </form>
  </body>
</html> 