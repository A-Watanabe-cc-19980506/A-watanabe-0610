<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="{{ asset('css/admin_notification_index.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>

    <table class="notification_table">

        <tr>
            <th class="th_id">お知らせid</th>
            <th>タイトル</th>
            <th>開始日</th>
            <th>終了日</th>
            <th>詳細</th>
            <th>削除</th>
        </tr>

        @foreach($notifications as $n)
        <tr>
            <td class="td_id">{{ $n->id }}</td>
            <td class="td_ellipsis">{{ $n->title }}</td>
            <td>{{ \Carbon\Carbon::parse($n->start_date)->format('Y/m/d') }}</td>
            <td>{{ \Carbon\Carbon::parse($n->end_date)->format('Y/m/d') }}</td>

            <td>
                <a href="{{ route('admin.notifications.show', $n->id) }}">詳細</a>
            </td>

            <td>
                <form method="POST" action="{{ route('admin.notifications.destroy', $n->id) }}" onsubmit="return confirm('削除しますか?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="delete-link">削除</button>
                </form>
            </td>
        </tr>
        @endforeach

    </table>

    <a href="{{ route('admin.index') }}">戻る</a>

</body>

</html>