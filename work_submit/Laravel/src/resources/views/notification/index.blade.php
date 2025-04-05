<html>

<head>
    <title>お知らせ一覧</title>
</head>

<body>
    <h1>お知らせ一覧</h1>
    <div>
        {{-- componentsを使用してお知らせを表示 --}}
        @foreach ($notifications as $notification)
        <x-user-notification-list-item :postDay="$notification->created_at" :title="$notification->title" :id="$notification->id"/>
        @endforeach
    </div>
    <a href="/top">トップへ戻る</a>
</body>

</html>
