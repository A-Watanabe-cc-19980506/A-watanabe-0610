<!DOCTYPE html>
<html lang="ja">
  <head>
    <meta charset="utf-8">
    <title>{{ $notice->title }}</title>
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/top.css') }}">
  </head>
  <body>
    <h1>{{ $notice->title }}</h1>
    <div>{!! nl2br(e($notice->body)) !!}</div>
    <p><a href="{{ route('front.notices.index') }}">お知らせ一覧へ戻る</a></p>
  </body>
</html>
