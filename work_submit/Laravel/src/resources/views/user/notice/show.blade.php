<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <title>お知らせ詳細</title>
        <link rel="stylesheet" href="{{ asset('css/notice.css') }}">
    </head>
    <body>
        <h1  class="notice-title notice-title-show">{{ $notice->title }}</h1>

        <div>
            <p>{!! nl2br(e($notice->body)) !!}</p>
        </div>

        <a href="{{ route('user.notice.index') }}">お知らせ一覧へ戻る</a>

    </body>
</html>
