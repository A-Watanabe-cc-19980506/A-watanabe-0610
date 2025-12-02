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
      @foreach ($notifications as $notification)
      <tr>
        <td>{{ $notification->id }}</td>
        <td title="{{ $notification->title }}">
        {{ \Illuminate\Support\Str::limit($notification->title, 30, '...') }}
        </td>
        <td>{{ $notification->start_at ? $notification->start_at->format('Y/m/d') : '-' }}</td>
        <td>{{ $notification->end_at ? $notification->end_at->format('Y/m/d') : '-' }}</td>
        <td><a href="{{ route('admin.notifications.edit', $notification->id) }}">詳細</a></td>
        <td>
          <form id="delete-form-{{ $notification->id }}" action="{{ route('admin.notifications.destroy', $notification->id) }}" method="POST" style="display:none;">
            @csrf
            @method('DELETE')
          </form>
          <a href="#" onclick="event.preventDefault();
             if(confirm('削除しますか？')){
                 document.getElementById('delete-form-{{ $notification->id }}').submit();
             }">削除</a>
        </td>
      </tr>
      @endforeach
    </table>
    <a href="{{ route('admin.index') }}">戻る</a>
  </body>
</html>