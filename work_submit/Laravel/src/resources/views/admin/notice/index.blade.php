<html>

<head>
  <title>お知らせ一覧</title>
  <link rel="stylesheet" href="{{ asset('css/admin/notice_list.css') }}">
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
    @foreach ($notifications as $notice)
      <tr>
        <td>{{ $notice->id }}</td>
        <td>{{ Str::limit($notice->title, 20, '...') }}</td>
        <td>{{ $notice->start_at }}</td>
        <td>{{ $notice->end_at }}</td>
        <td><a href="{{ Route('admin.notice.edit', $notice->id) }}">詳細</a></td>
        <td><form action="{{ Route('admin.notice.destroy', $notice->id) }}" method="POST" onsubmit="return confirm('削除しますか?')" class="delete_line">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn_delete">削除</button>
        </form></td>
      </tr>
    @endforeach
  </table>
  <a href="{{ route('admin.index') }}">戻る</a>
</body>

</html>