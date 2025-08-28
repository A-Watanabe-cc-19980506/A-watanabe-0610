
<html>
  <head>
    <title>お知らせ一覧</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_notification.css') }}">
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

    @foreach($notifications as $notification)
    <tr>
        <td>{{ $notification->id }}</td>
        <td>{{ \Illuminate\Support\Str::limit($notification->title, 20, '...') }}</td>
        <td>{{ $notification->start_at ? \Carbon\Carbon::parse($notification->start_at)->format('Y/m/d') : '' }}</td>
        <td>{{ $notification->end_at ? \Carbon\Carbon::parse($notification->end_at)->format('Y/m/d') : '' }}</td>
        <td><a href="{{ route('admin.notification.show', $notification->id) }}">詳細</a></td>
        <td>
            <form action="{{ route('admin.notification.destroy', $notification->id) }}" method="post" style="display: inline;">
                @csrf
                @method('DELETE')
                <a href="#" onclick="event.preventDefault(); if(confirm('削除しますか？')){ this.closest('form').submit(); }">削除</a>
            </form>
        </td>
    </tr>
    @endforeach
</table>
    <a href="{{ route('admin.index') }}">戻る</a>
  </body>
</html>