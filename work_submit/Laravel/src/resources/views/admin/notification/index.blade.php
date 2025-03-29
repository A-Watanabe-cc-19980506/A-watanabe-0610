@php

use App\Models\Notification;

// $notification = Notification::all();
// $date = $notification[0]['start_at'];
// dump(gettype($date));
// dump($date);

@endphp

<html>

<head>
  <title>お知らせ一覧</title>
  <link rel="stylesheet" href="{{ asset('/css/admin_notification.css') }}">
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

    {{-- componentsを使用して表示 --}}
    @foreach (Notification::all() as $notification)
    {{-- <x-notification-list-item :id="$notification->id" :title="$notification->title" :startAt="$notification->start_at" :endAt="$notification->end_at"/> --}}
    {{-- アンダースコアは使えない。　そしてphpはハイフンも変数としては使えない。　<x-notification-list-item :id="$notification->id" :title="$notification->title" :start_at="{{ $notification->start_at }}" :end_at="{{ $notification->end_at }}"/> --}}
    <x-notification-list-item :id="$notification->id" :title="$notification->title" :startAt="$notification->start_at" :endAt="$notification->end_at"/>
    @endforeach

  </table>
  <a href="/admin">戻る</a>
</body>

</html>
