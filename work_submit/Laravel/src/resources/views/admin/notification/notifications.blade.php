<html>
  <head>
    <title>お知らせ一覧</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_notification.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
  <table>
      <tr>
          <th>お知らせid</th>
          <th>タイトル</th>
          <th>開始日</th>
          <th>終了日</th>
          <th>詳細</th>
          <th>削除</th>
      </tr>
      @foreach ($notifications as $notification)
      <tr>
          <td>{{ $notification -> id  }}</td>
          <td>{{ $notification -> title }}</td>
          <td>{{ $notification -> start_at }}</td>
          <td>{{ $notification -> end_at }}</td>
          <td><a href="notifications/{{ $notification -> id }}/edit">詳細</a></td>
          <form method="post" name="form{{ $notification -> id }}" action="notifications/{{ $notification -> id }}">
            @csrf
            @method('delete')
            <td>
              <a href="javascript:form{{ $notification -> id }}.submit()">削除</a>
            </td>
          </form>
      </tr>
      @endforeach
  </table>  
  <a href="/admin">戻る</a>
  <script src="{{ asset('/js/admin.js') }}"></script>
  </body>
</html>