<!DOCTYPE html>
<html lang="ja">

<head>
    <title>お知らせ一覧</title>
</head>

<body>
    <h1>お知らせ一覧</h1>
    <div>
        @foreach ($notices as $notice)
        <div>
            <p>{{ \Carbon\Carbon::parse($notice->start_at)->format('Y/m/d') }}
                <a href="{{ route('notices.show', $notice->id) }}">{{ $notice->title }}</a>
            </p>
        </div>
        @endforeach
    </div>
    <a href="{{ route('user.index') }}">トップへ戻る</a>

</body>

</html>