@extends('layouts.app')
@section('title' , 'お知らせ一覧')
@section('css')
    <link rel="stylesheet" href="{{ asset('css/admin_product.css') }}">
@endsection

@section('content')
  <table class="product_table">
    <tr>
      <th><b>お知らせid</b></th>
      <th><b>タイトル</b></th>
      <th><b>開始日</b></th>
      <th><b>終了日</b></th>
      <th><b>詳細</b></th>
      <th><b>削除</b></th>
    </tr>    
    @foreach($notifications as $notification)
      <tr>
        <td>{{ $notification->id }}</td>
        <td>{{ Str::limit($notification->title, 30) }}</td>
        <td>{{ $notification->start_at->format('Y/m/d') }}</td>
        <td>{{ $notification->end_at->format('Y/m/d') }}</td>
        <td>
          <a href="{{ route('admin.notification.show', $notification->id) }}">詳細</a>
        </td>
        <td>
          <form method="POST" action="{{ route('admin.notification.destroy', $notification->id) }}" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="link-button">削除</button>
          </form>
        </td>
      </tr>
    @endforeach  
  </table>
  <a href="{{ route('admin.index') }}">戻る</a>
@endsection