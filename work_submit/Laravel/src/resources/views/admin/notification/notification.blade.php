<html>
  <head>
    <title>お知らせ一覧</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('/css/admin_notification.css') }}">
  </head>
  <body>
  <table class="notification_table">
    <thead>
      <tr>
        <th class="head">お知らせid</th>
        <th class="head">タイトル</th>
        <th class="head">開始日</th>
        <th class="head">終了日</th>
        <th class="head">詳細</th>
        <th class="head">削除</th>
      </tr>
    </thead>
    <tbody>
    @foreach($notifications as $notification)
      <tr>
        <td>{{ $notification->id }}</td>
        <td class="notification_name">{{ $notification->title }}</td>
        <td>{{ $notification->start_at->format('Y/m/d') }}</td>
        <td>{{ $notification->end_at->format('Y/m/d') }}</td>
        <td>
        <a href="{{ route('admin.notification.edit', $notification->id) }}">詳細</a>
        </td>
        <td><button class="delete-button" data-id="{{ $notification->id }}">削除</button>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
  $('.notification_name').each(function () {
  const text = $(this).text();
  const maxLength = 19;
  if (text.length > maxLength) {
    $(this).text(text.slice(0, maxLength) + '…');
  }
});

  $.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });

  $('.delete-button').click(function(){
    let id = $(this).data('id');
    let button = $(this);

    $.ajax({
      url: '/admin/notification/' + id,
      type: 'POST',
      data: {
        _method: 'DELETE',
      },
      success: function(){
        button.closest('tr').remove();
      }
    });
  });
  </script>

  <a href="{{ route('admin.index') }}">戻る</a>