<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="{{ asset('css/notice.css') }}">
        <title>お知らせ一覧</title>
    </head>
    <body>

        <h1>お知らせ一覧</h1>

        <div>
            @foreach($notices as $notice)
                <div>
                   <p class="notice_row">
                        <span class="notice_date">
                            {{ \Carbon\Carbon::parse($notice->start_date)->format('Y/m/d') }}
                        </span>
                        <a href="/notification/detail/{{ $notice->id }}" class="notice_title">
                            {{ $notice->title }}
                        </a>
                    </p>
                </div>
            @endforeach
        </div>

        <a href="{{ route('user.index') }}">トップへ戻る</a>

    </body>
</html>