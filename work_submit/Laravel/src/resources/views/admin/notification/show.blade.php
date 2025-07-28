@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/admin_notification.css') }}?v={{ time() }}">
@endsection

@section('content')
<div id="container">
    <form method="POST" action="{{ route('admin.notification.update', $notification->id) }}">
        @csrf
        @method('PUT')

        <label class="input_label" for="title">タイトル</label>
        <input type="text" class="text_input_w100" name="title" id="title" value="{{ $notification->title }}" required maxlength="255">
        @error('title')
        <p class="error_msg">・{{ $message }}</p>
        @enderror
        <br>

        <label class="input_label" for="text">お知らせ内容</label>
        <textarea class="notification_textarea" name="text" required maxlength="255">{{ $notification->text }}</textarea>
        @error('text')
        <p class="error_msg">・{{ $message }}</p>
        @enderror
        <br>

        <label class="input_label" for="start_at">開始日</label>
        <input type="date" class="text_input_w100" name="start_at" id="start_at" value="{{ $notification->start_at }}" required>
        @error('start_at')
        <p class="error_msg">・{{ $message }}</p>
        @enderror
        <br>

        <label class="input_label" for="end_at">終了日</label>
        <input type="date" class="text_input_w100" name="end_at" id="end_at" value="{{ $notification->end_at }}" required>
        @error('end_at')
        <p class="error_msg">・{{ $message }}</p>
        @enderror
        <br>

        <input class="submit_btn" type="submit" value="更新">
    </form>

    <div class="back_btn">
        <a href="{{ route('admin.notification.index') }}">戻る</a>
    </div>
</div>
@endsection