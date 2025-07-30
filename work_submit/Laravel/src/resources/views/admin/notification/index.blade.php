@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/admin_product.css') }}?v={{ time() }}">
@endsection

@section('content')
<table class="notification_table">
    <tr>
        <th>お知らせid</th>
        <th>タイトル</th>
        <th>開始日</th>
        <th>終了日</th>
        <th>詳細</th>
        <th>削除</th>
    </tr>
    @foreach($notifications as $notification)
    <tr>
        <td>{{ $notification->id }}</td>
        <td><span class="n_limit">{{ $notification->title }}</span></td>
        <td>{{ $notification->start_at }}</td>
        <td>{{ $notification->end_at }}</td>
        <td>
            <a href="{{ route('admin.notification.show', $notification->id) }}">詳細</a>
        </td>
        <td>
            <a href="#" onclick="event.preventDefault(); if(confirm('削除してもよろしいですか？')) { document.getElementById('delete-form-{{ $notification->id }}').submit(); }">削除</a>
            <form id="delete-form-{{ $notification->id }}" action="{{ route('admin.notification.destroy', $notification->id) }}" method="POST" style="display: none;">
                @csrf
                @method('DELETE')
            </form>
        </td>
    </tr>
    @endforeach
</table>

<div class="back_btn_n">
    <a href="{{ route('admin.index') }}">戻る</a>
</div>
</div>
@endsection