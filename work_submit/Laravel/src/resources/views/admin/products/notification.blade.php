<html>
  <head>
    <title>お知らせ一覧</title>
    <link rel="stylesheet" href="{{ asset('notification.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <table class="notification_table">
      <tr>
        <th>お知らせid</th>
        <th>タイトル</th>
        <th>開始日</th>
        <th>終了日</th>
        <th>詳細</th>
        <th>削除</th>
      </tr>
          <tr>
        <td>1</td>
        <td></td>
        <td>2022/11/23</td>
        <td>2022/12/01</td>
        <td><a href="https://work.code-strategy.app/work/laravel/admin/notification/detail/1">詳細</a></td>
        <td><a href="https://work.code-strategy.app/work/laravel/admin/notification/delete/1">削除</a></td>
      </tr>
        </table>
    <a href="{{ route('admin.index') }}">戻る</a>
  </body>
</html>