<html>
  <head>
    <title>MVCのテスト</title>
  </head>
  <body>

    @auth
      <p>ログインしています</p>
    @endauth

    @guest
      <p>ログインしていません</p>
    @endguest

    <h2>新規登録</h2>

    <form method="POST" action="/test/store">
      @csrf

      <p>
        カラム名1：
        <input type="text" name="column1">
      </p>

      <p>
        カラム名2：
        <input type="text" name="column2">
      </p>

      <p>
        カラム名3：
        <input type="text" name="column3">
      </p>

      <button type="submit">登録</button>
    </form>

    <hr>

    @foreach($samples as $value)

      <form method="POST" action="/test/update/{{ $value->id }}">
        @csrf

        <p>
          カラム名1：
          <input type="text" name="column1" value="{{ $value->column1 }}">
        </p>

        <p>
          カラム名2：
          <input type="text" name="column2" value="{{ $value->column2 }}">
        </p>

        <p>
          カラム名3：
          <input type="text" name="column3" value="{{ $value->column3 }}">
        </p>

        <button type="submit">更新</button>
      </form>

      <form method="POST" action="/test/delete/{{ $value->id }}">
        @csrf
        <button type="submit">削除</button>
      </form>

      <hr>

    @endforeach

  </body>
</html>
