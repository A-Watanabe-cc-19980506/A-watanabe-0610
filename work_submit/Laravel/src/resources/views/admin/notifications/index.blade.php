{{-- resources/views/admin/notifications/index.blade.php --}}
<html>

<head>
    <title>お知らせ一覧</title>
    <link rel="stylesheet" href="{{ asset('/css/notification.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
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
                <td>{{ \Illuminate\Support\Str::limit($notification->title, 20) }}</td>
                <td>{{ \Carbon\Carbon::parse($notification->start_at)->format('Y/m/d') }}</td>
                <td>{{ \Carbon\Carbon::parse($notification->end_at)->format('Y/m/d') }}</td>
                <td>
                    <a href="{{ route('admin.notifications.edit', $notification->id) }}">詳細</a>
                </td>
                <td>
                    <a href="#"
                        data-id="{{ $notification->id }}"
                        onclick="event.preventDefault(); if(confirm('本当に削除しますか？')){ document.querySelector('#delete-form-' + this.dataset.id).submit(); }">
                        削除
                    </a>
                    <form method="POST" id="delete-form-{{ $notification->id }}"
                        action="{{ route('admin.notifications.destroy', $notification->id) }}"
                        style="display:none;">
                        @csrf
                        @method('DELETE')
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div>
        <a href="{{ route('admin.index') }}">戻る</a>
    </div>
</body>

</html>