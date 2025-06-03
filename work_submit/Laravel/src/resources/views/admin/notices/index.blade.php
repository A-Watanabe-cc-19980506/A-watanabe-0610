<html>

<head>
    <title>お知らせ一覧</title>
    <link rel="stylesheet" href="{{ asset('css/notice_list.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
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
            @foreach ($notifications as $notice)
                <tr>
                    <td>{{ $notice->id }}</td>
                    <td>
                        <div class="short">{{ $notice->title }}</div>
                    </td>
                    <td>{{ $notice->start_at }}</td>
                    <td>{{ $notice->end_at }}</td>
                    <td><a href="{{ Route('admin.notices.show', $notice->id) }}">詳細</a></td>
                    <td> <a href="#"
                            onclick="if (confirm('削除しますか?')) {document.getElementById('delete-form-{{ $notice->id }}').submit();} ">削除</a>
                    </td>
                </tr>
                <form method="POST" id="delete-form-{{ $notice->id }}"
                    action="{{ route('admin.notices.destroy', $notice->id) }}">
                    @csrf
                    @method('DELETE')
                </form>
            @endforeach
        </tbody>
    </table>
    <a href="{{ route('admin.index') }}">戻る</a>
</body>

</html>