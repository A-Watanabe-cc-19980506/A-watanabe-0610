<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <title>お知らせ一覧</title>
    <link rel="stylesheet" href="{{ asset('css/notification_product.css') }}">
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
            <td class="notification_title">{{ $notification->title }}</td>
            <td>{{ \Carbon\Carbon::parse($notification->start_at)->format('Y/m/d') }}</td>
            <td>{{ \Carbon\Carbon::parse($notification->end_at)->format('Y/m/d') }}</td>
            <td>
                <a href="{{ route('admin.notifications.show', $notification->id) }}">詳細</a>
            </td>
            <td>
                <a href="#" onclick="event.preventDefault(); document.getElementById('delete-{{ $notification->id }}').submit();">
                    削除
                </a>
                <form id="delete-{{ $notification->id }}"
                    action="{{ route('admin.notifications.destroy', $notification->id) }}"
                    method="POST" style="display:none;">
                    @csrf
                    @method('DELETE')
                </form>
            </td>
        </tr>
        @endforeach
    </table>

    <div>
        {{ $notifications->links() }}
    </div>
    <a href="{{ route('admin.dashboard') }}">戻る</a>
</body>

</html>