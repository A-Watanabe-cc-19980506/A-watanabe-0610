<html lang="ja">
  <head>
    <title>お知らせ一覧</title>
    <link rel="stylesheet" href="{{ asset('/css/admin/admin_notification.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div>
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
          <td>{{ Str::limit($notification->title, 20,) }}</td>
          <td>{{ date('Y/m/d', strtotime($notification->start_at)) }}</td>
          <td>{{ date('Y/m/d', strtotime($notification->end_at)) }}</td>
          <td>
            <a href="{{ route('admin.notification.detail', ['id'=>$notification->id]) }}">詳細</a>
          </td>
          <td>
            <a href="{{ route('admin.notification.delete', $notification->id) }}"
              class="delete_btn"
              onclick="(event) => {
                  event.preventDefault();
                  if (confirm('削除しますか?')) {
                      document.getElementById('delete-form-{{ $notification->id }}').submit();
                  }
              }">
              削除
            </a>
            <form id="delete-form-{{ $notification->id }}" action="{{ route('admin.notification.delete', $notification->id) }}" method="POST" style="display: none;">
              @csrf
            </form>
          </td>
        </tr>
        @endforeach
      </table>
    </div>
    <a href="{{ route('admin.index') }}">戻る</a>
  </body>
</html>
