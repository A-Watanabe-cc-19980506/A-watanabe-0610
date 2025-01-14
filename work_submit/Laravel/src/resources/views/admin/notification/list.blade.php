<html>
  <head>
    <title>お知らせ一覧</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
  </head>
  <body>
    <table class="notification_table">
      <thead>
        <tr>
          <th>お知らせid</th>
          <th>タイトル</th>
          <th>開始日</th>
          <th>終了日</th>
          <th>詳細</th>
          <th>削除</th>
        </tr>
      </thead>
      <tbody>
        @foreach($notifications as $notification)
          <tr>
            <td>{{ $notification->id }}</td>
            <td>{{ Str::limit($notification->title, '20', '...') }}</td>
            <td>{{ $notification->formatted_start_at }}</td>
            <td>{{ $notification->formatted_end_at }}</td>
            <td>
              <a href="{{ route('admin.notification.show', $notification->id) }}">詳細</a>
            </td>
            <td class="product-list__action-delete">
              <form class="product-list__delete-form" method="post" action="{{ route('admin.notification.delete', $notification->id) }}">
                @csrf
                @method('DELETE')
                <button class="product-list__delete-button" type="submit" onclick="return confirm('削除しますか？')">削除</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
    <a href="{{ route('admin.index') }}">戻る</a>
  </body>
</html>