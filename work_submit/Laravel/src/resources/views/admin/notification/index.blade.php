@extends('layouts.app')

@section('title', 'お知らせ一覧')

@section('head')
  <link rel="stylesheet" href="{{ asset('css/admin/notification.css') }}">
@endsection

@section('content')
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
      @foreach ($notifications as $notification)
        <tr>
          <td>{{ $notification->id }}</td>
          <td>{{ \Illuminate\Support\Str::limit($notification->title, 15, '...') }}</td>
          <td>{{ \Carbon\Carbon::parse($notification->start_at)->format('Y/m/d') }}</td>
          <td>{{ \Carbon\Carbon::parse($notification->end_at)->format('Y/m/d') }}</td>
          <td><a href="{{ route('admin.notifications.show', $notification->id) }}">詳細</a></td>
          <td>
            <form method="POST" action="{{ route('admin.notifications.destroy', $notification->id) }}" onsubmit="return confirm('本当に削除しますか？');">
              @csrf
              @method('DELETE')
              <button type="submit" class="delete_btn">削除</button>
            </form>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>

  <div>
    <a href="{{ route('admin.index') }}">戻る</a>
  </div>
</div>
@endsection
