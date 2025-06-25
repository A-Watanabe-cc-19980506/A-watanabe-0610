<html>
  <head>
    <title>お知らせ一覧</title>
    <link rel="stylesheet" href="{{ asset('css/notice_list.css') }}">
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
        <td>14</td>
        <td>1111111</td>
        <td>2025/06/18</td>
        <td>2025/06/30</td>
        <td><a href="">詳細</a></td>
        <td><a href="">削除</a></td>
      </tr>
        </table>
    <a href="{{ route('admin.index') }}">戻る</a>
  </body>
</html>