<html><head>
    <title>お知らせ一覧</title>
    <link rel="stylesheet" href="{{ asset('css/admin_notification.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
      <table class="notification_table">
        <tbody>
          <tr>
            <th>お知らせid</th>
            <th>タイトル</th>
            <th>開始日</th>
            <th>終了日</th>
            <th>詳細</th>
            <th>削除</th>
          </tr>

          @foreach ($notices as $notice)
          <tr>
            <td>{{ $notice->id }}</td>
            <td>{{ $notice->title }}</td>
            <td>{{ $notice->start_date }}</td>
            <td>{{ $notice->end_date }}</td>
            <td>
              <a href="{{ route('admin.notifications.edit',$notice->id) }}">詳細</a>
            </td>
            <td>
                <form method="POST" action="{{ route('admin.notifications.destroy', $notice->id) }}"
                      onsubmit="return confirm('削除しますか？');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-link">削除</button>
                </form>
            </td>
          </tr>  
          @endforeach
        </tbody>
      </table>
</div>
    <a href="{{ route('admin.index') }}">戻る</a>
  
</body></html>