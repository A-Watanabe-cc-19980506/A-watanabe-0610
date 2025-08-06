@extends('layouts.app')

@section('title', 'お知らせ詳細')

@section('head')
  <link rel="stylesheet" href="{{ asset('css/admin_notification.css') }}?v=1.6">
@endsection

@section('content')
    <div id="container">
        <form method="POST" action="{{ route('admin.notification.update', ['id' => $notification->id]) }}">
            @csrf
            @method('PUT')

            <label class="input_label" for="title">タイトル</label>
            <input type="text" class="text_input_w100" name="title" value="{{ old('title') !== null ? old('title') : $notification->title }}" required maxlength="255">
            <br>
            @error('title')
             <li class="error_msg_1">{{ $message }}</li>
            @enderror

            <label class="input_label" for="text">お知らせ内容</label>
            <br>
            <textarea class="notification_textarea_s" name="text" required maxlength="255">{{ old('text') !== null ? old('text') : $notification->text }}</textarea>
            <br>
            @error('text')
             <li class="error_msg_2">{{ $message }}</li>
            @enderror

            <label class="input_label" for="start_at">開始日</label>
            <input type="date" class="text_input_w100" name="start_at" value="{{ old('start_at') !== null ? old('start_at') : $notification->start_at?->format('Y-m-d') }}">
            <br>
            @error('start_at')
             <li class="error_msg_1">{{ $message }}</li>
            @enderror

            <label class="input_label" for="end_at">終了日</label>
            <input type="date" class="text_input_w100 last_margin" name="end_at" value="{{ old('end_at') !== null ? old('end_at') : $notification->end_at?->format('Y-m-d') }}">
            <br>
            @error('end_at')
             <li class="error_msg_2">{{ $message }}</li>
            @enderror

            <input class="submit_btn" type="submit" value="更新">
        </form>

        <div class="back_btn">
            <a href="{{ route('admin.notifications.index') }}">戻る</a>
        </div>
    </div>
@endsection
